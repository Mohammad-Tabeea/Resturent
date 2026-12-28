# ADR 0001: One active order per restaurant table

- Status: Accepted
- Scope: Single-restaurant system
- Decision date: 2026-12-28

## Context

A restaurant table must never have more than one active dine-in order at a time. A pre-check in the UI or application alone is insufficient: two concurrent requests can both observe an available table before either commits.

The current implementation is incomplete: table selection is stored in the session, `TableController` loads all tables without filtering, `RestaurantTable` has only basic attributes, and the order workflow currently uses the legacy type value `table`.

## Decision

The invariant is:

> For any restaurant table, at most one active dine-in order may be associated with it at any moment.

A table is considered occupied only while its active dine-in order exists. A table becomes available only when the active order is explicitly closed/cancelled under the order lifecycle rules. A failed order-creation transaction must not leave a table reserved.

The order lifecycle is the business source of truth. A table's displayed status is an operational projection and must never be independently trusted as the only concurrency guard.

## Concurrency strategy

The implementation must combine:

1. A database-enforced uniqueness guard for active table assignments. Because MySQL does not provide PostgreSQL-style partial unique indexes, prefer a dedicated active-assignment table with:
   - `restaurant_table_id` as a primary/unique key,
   - `order_id` as a unique foreign key,
   - foreign keys to the table and order.
   This makes it structurally impossible to hold two active assignments for one table.
2. A database transaction that creates the dine-in order, its item snapshots, and the active table assignment atomically.
3. `SELECT ... FOR UPDATE` / Laravel `lockForUpdate()` on the restaurant table row before checking and claiming it. This serializes competing booking attempts.
4. A domain/application-level guard that returns a clear conflict when the table is already occupied.
5. Atomic release of the active assignment when the order reaches the explicitly defined terminal state. The order status and assignment release must commit or roll back together.

Do not rely solely on a pre-flight availability query, a Blade disabled button, or the `restaurant_tables.status` string.

## Required behavior

- Only `dinein` orders may claim a restaurant table.
- `delivery` orders must not claim a table.
- The selected table must exist and be eligible for service.
- Concurrent attempts for the same table: exactly one may succeed; all others receive a controlled conflict response and no partial order, item, or reservation records.
- Failure at any point rolls back the order, order items, assignment, and table projection update.
- Closing/cancelling an active dine-in order releases its assignment exactly once.
- A table must not be shown as available while an active assignment exists.
- A stale or inconsistent table status must be reconciled from active assignments; it must not permit double booking.
- Authorization must ensure a customer can only view their own order, while staff permissions govern operational state changes.

## Lifecycle implications

Operational order status and payment status are separate dimensions. Cash is the only supported payment method in the current scope. A dine-in order may be served while payment remains unpaid; table release must occur only at the agreed terminal business event, not merely when food becomes ready.

Exact status names, staff roles allowed to transition them, and whether a cancelled order releases the table immediately will be specified in the order lifecycle design before implementation.

## Tests required

- Two simultaneous requests attempting to claim the same table: one success, one conflict.
- Two different tables can be claimed concurrently.
- Empty cart / invalid items do not reserve a table.
- A failure after order creation but before assignment commit leaves no partial data.
- Completing/cancelling an order releases the assignment.
- A second order can claim the table after the previous assignment has been released.
- Delivery orders never create active table assignments.
- Customers cannot access another customer's success/details page.

## Consequences

The extra assignment table is intentional: it provides a portable, explicit database uniqueness guarantee and cleanly represents the active occupancy relation without relying on database-specific partial-index behavior. It must be maintained only through the order application/domain workflow, not through arbitrary controller writes.
