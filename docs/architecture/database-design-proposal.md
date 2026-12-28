# Database Design Proposal — Restaurant Management System

- Status: Proposed design for review
- Branch: `feature/restaurant-architecture-foundation`
- Date: 2026-12-28
- Scope: One restaurant; delivery and dine-in; cash only
- Explicit exclusion: No inventory, ingredients, recipes, stock movements, or waste tracking.

This document proposes the persistence model based on the approved order lifecycle. It does not change application code or database migrations.

## ERD reference

The approved logical entity relationships, cardinalities, domain constraints, indexes, and transaction boundaries are documented in [database-erd.md](./database-erd.md).

## 1. Database design principles

- Preserve historical orders, purchased item details, payments, and audit records.
- Enforce critical invariants in the database as well as in application use cases.
- Use transactions for multi-record business operations.
- Keep operational order status separate from payment status.
- Keep current table occupancy separate from historical order/table association.
- Use decimal monetary columns; never floating-point values for money.
- Prefer restrictive or nullable foreign-key behavior over cascading deletion for business history.
- Use Laravel migrations to evolve the existing schema; do not rewrite old migrations that may already have run in deployed environments.

## 2. Existing schema review — confirmed findings

### Orders and order items

- The current orders migration defines order types as `delivery/table`; the approved domain vocabulary is `delivery/dinein`.
- The current order status is a free-form string with default `pending`; it does not enforce the approved state vocabulary.
- There are no separate payment method/payment status columns or payment records.
- The current order total is `decimal(8,2)`; money columns should be reviewed and standardized to a sufficient precision such as `decimal(12,2)`.
- The current order-items migration stores only `food_id`, quantity, and price. It does not preserve the purchased food name, selected size, customization, or line total as an immutable snapshot.
- Deleting a food row currently cascades into deletion of historical order items. This must be removed.
- The order and order-item migration rollback table names are incorrect (`orders_table` and `order_items_table`).

### Restaurant tables

- The original table migration creates `number/seats`, then a later migration replaces them with `name/capacity`. The current model and later migration align with `name/capacity`.
- The initial table migration rollback uses `tables` instead of `restaurant_tables`.
- A stored `status` field such as available/occupied can drift from real active orders. Active occupancy should be derived from an explicit active assignment record; a status column, if retained for UI performance, is only a projection.

### Users, roles, carts, and catalog

- Users already use soft deletes. However, the orders foreign key currently has `cascadeOnDelete`; a hard deletion would still erase order history. Historical orders must survive user deletion.
- The permission package tables already exist through Spatie Laravel Permission.
- The current role seeder creates only broad legacy roles (`user`, `admin`, `chef`, `delivery`, `accountant`). It does not yet seed the approved granular permissions/roles (waiter, cashier, manager, system administrator).
- The main DatabaseSeeder currently comments out RoleSeeder but invokes UserRoleSeeder. This can cause role assignment seeding to run before roles exist.
- Cart items currently reference food with cascade deletion. This is acceptable only for transient cart data; checkout must snapshot validated catalog values into order items.
- The database has offers, but no dedicated coupon-code or order-discount redemption schema was identified in the migrations reviewed.
- No reservation or delivery-assignment migration was found in the current migrations directory, despite reservation relationships/features in the application model/domain.

## 3. Proposed core tables

### `orders`

Keep one canonical order record with at least:

- `id`, unique human-readable `order_number`
- `user_id` nullable FK with `nullOnDelete` (or equivalent preservation strategy)
- customer snapshots: `customer_name`, `customer_phone`
- `type`: `delivery` or `dinein`
- `status`: `received`, `preparing`, `ready`, `served`, `out_for_delivery`, `delivered`, `completed`, `cancelled`
- `payment_status`: `unpaid` or `paid`
- `payment_method`: `cash` (nullable only if needed before payment)
- `restaurant_table_id` nullable FK, retained as historical association and protected from accidental table deletion
- monetary snapshots: `subtotal`, `discount_total`, `delivery_fee`, `total`
- delivery destination snapshot fields for delivery orders (address and any delivery instructions)
- `cancelled_at`, `cancelled_by` nullable FK, `cancellation_reason` nullable
- timestamps

Use check constraints where supported and application validation everywhere. Type-specific fields must be consistent: dine-in requires a table; delivery must not have a table. Because cross-column check support varies by database/version, enforce this invariant in the use case and add a DB constraint where safely supported.

### `order_items`

Each row is a purchase-time snapshot, not a live view of the catalog:

- `id`, `order_id`
- nullable `food_id` FK with `nullOnDelete` (historical snapshot remains if catalog item is removed)
- `food_name` snapshot
- optional `food_size_id` nullable FK with `nullOnDelete`, plus `size_name` snapshot
- `customizations` JSON snapshot where supported, otherwise normalized child rows
- `quantity`
- `unit_price`, `line_total`
- timestamps

The order receipt and analytics must read snapshot fields, never recalculate old orders from current food/size prices.

### `active_table_assignments`

Use a dedicated table to enforce one active dine-in order per table in a portable way:

- `restaurant_table_id` as primary key / unique FK
- `order_id` unique FK
- `assigned_at`
- optional `assigned_by` FK for staff-created dine-in orders

Only active assignments live in this table. Releasing a table removes the active assignment inside the same transaction that completes or validly cancels the dine-in order. The order retains its historical `restaurant_table_id`; order history/audit records the release. A unique key on `restaurant_table_id` prevents two concurrent orders from claiming the same table; unique `order_id` prevents one order from claiming multiple tables.

Creation flow: lock the target restaurant-table row with `SELECT ... FOR UPDATE`, validate availability, create order and item snapshots, then insert the active assignment in one transaction. The unique constraint is the final concurrency guard. If any step fails, the transaction rolls back.

### `payments`

For the current cash-only, one-full-payment model:

- `id`, `order_id` unique FK
- `method` = `cash`
- `amount` exact full order total
- `status` = `collected` (avoid duplicating order payment state unnecessarily if the payment row itself is the source of truth)
- `collected_by` FK to user
- `collected_at`
- unique `idempotency_key` to prevent duplicate submissions
- timestamps

A successful payment write and the corresponding order payment/status transition occur in one transaction. Amount must equal the order total exactly. No partial, split, or overpayment is accepted.

If a correction/refund is ever required, do not edit or delete the original payment. Add a separate append-only `payment_adjustments` ledger with actor, amount, reason, type, and timestamp. This is a separate capability and must be designed before enabling refunds.

### `order_status_history`

Append-only history for every successful status transition:

- `id`, `order_id`
- `from_status` nullable for initial creation
- `to_status`
- `changed_by` nullable for trusted system action
- `reason` nullable (required for cancellation and manager overrides)
- `metadata` JSON for relevant structured context
- `created_at`

Write the history record in the same transaction as the state change. Do not rely on the current status column alone for audit or analytics.

### `delivery_assignments`

A separate delivery workflow record:

- `id`, `order_id` unique FK
- `courier_user_id` FK
- `assigned_by` FK
- `assigned_at`, `accepted_at`, `picked_up_at`, `delivered_at`
- timestamps

This supports assignment and delivery performance without placing courier-specific columns on every order. The handoff to courier changes order status to `out_for_delivery`; customer handoff confirms `delivered` and records full cash collection atomically.

## 4. Reservations and product offers

### Reservations

- Add a dedicated `reservations` table only after its business rules are designed (guest identity/contact, party size, start/end time, status, table assignment, cancellation/no-show). A reservation is not an active order and must not occupy the active-order assignment table.

### Admin-managed product offers

Offers are real, time-limited product discounts managed by an administrator through the control panel; they are not display-only promotions and are not coupon codes.

- An offer targets a specific food/product and defines a percentage discount only (no fixed-amount discount), constrained to the inclusive range 1–99%, an end timestamp/duration, and an administrative activation/cancellation state. A 100% discount is not permitted.
- The offer applies uniformly to every available size of the targeted food. At checkout, calculate the percentage against the selected size's current server-side price; do not require a separate offer per size.
- Offers are activated manually by the administrator. Activation starts the offer immediately; future scheduled activation is not supported in the current scope.
- At most one offer may be active for a product at a time. Offers for different products may run concurrently.
- The administrator may cancel an active offer before its planned end. Cancellation takes effect immediately for subsequent checkouts; it does not delete the offer record.
- Checkout must determine offer eligibility and calculate the discount on the server. Client-submitted prices or discount amounts are never authoritative.
- The order must preserve immutable purchase-time snapshots: original unit price, applied offer/discount details, discounted unit price, and resulting line/order totals. Cancelling or editing an offer later must never change an existing order or receipt.
- Enforce the one-active-offer-per-product rule in the application/domain layer within a transaction, with appropriate locking to prevent concurrent administrators from activating competing offers for the same product. Add a database constraint only if it can express the interval rule correctly on the selected database engine; a simple unique product key is insufficient because non-overlapping historical offers must be allowed.
- Keep cancelled and expired offers for audit/reporting. Do not physically delete offer history through ordinary admin workflows.
- Whether an offer applies to an already-open cart is resolved at checkout: the current valid offer and current server-side catalog price are re-evaluated when the order is created.

Coupon codes are a separate feature and are not implied by this offer model. Do not implement coupon redemption unless explicitly approved as a distinct requirement.

### QR menu

QR menu is a presentation/access mechanism and does not require a separate order table.

## 5. Table status and occupancy

The source of truth for occupied tables is `active_table_assignments`. The UI may show available/occupied by querying that table. If the existing `restaurant_tables.status` column is kept for compatibility, update it only as a derived projection in the same transaction and reconcile it from active assignments; never trust it as the sole occupancy guard.

## 6. Deletion and retention rules

- Never cascade-delete orders when a user is deleted; null the customer FK and preserve customer snapshots.
- Never cascade-delete order items when a food or food-size catalog record is deleted; null the catalog FK and retain snapshots.
- Never hard-delete completed/cancelled orders, payments, or status history through ordinary application flows.
- Catalog deletion should normally be soft-delete or deactivate when referenced by historical orders.
- Active table assignments may be deleted on release because they represent current occupancy, while historical order/table association and status history remain.

## 7. Migration strategy

1. Confirm production/development DB engine and whether existing migrations have been run against persistent data. The config defaults to MySQL but can be overridden by environment.
2. Do not edit historical migrations that may already have run. Add forward-only migrations to rename/alter columns, correct foreign-key behavior, and add new tables.
3. Before changing enums or foreign keys, inspect existing row values and handle legacy `table` → `dinein` conversion.
4. Backfill order snapshots and payment fields only where trustworthy source data exists; do not fabricate historical values.
5. Repair incorrect rollback behavior in new corrective migrations or document irreversible historical migration concerns; do not silently rewrite old migration history.
6. Add constraints/indexes after data cleanup and backfill.
7. Test migrations on a copy of existing data and from an empty database.
8. Add concurrency, rollback, payment idempotency, cancellation, and historical-retention tests.

## 8. Confirmed rebuild strategy

The project owner confirmed that the current database contains no important data that must be preserved. Therefore, the schema may be rebuilt cleanly for the new design.

- During the architecture implementation, existing migration files may be corrected or consolidated where appropriate, rather than adding unnecessary compatibility migrations for disposable development data.
- The implementation must clearly warn that `php artisan migrate:fresh` drops all existing tables and data. It must not be run against any environment containing data the owner wants to keep.
- The final migration set must build the complete schema from an empty database in a deterministic order, and its rollback behavior must be checked.
- The configured default connection in `config/database.php` is MySQL, but environment variables can override it. The implementation should be tested against the actual deployment DB engine before relying on engine-specific constraints.

## 9. Remaining design choices and recommended defaults

To keep implementation moving, use these defaults unless a later product decision changes them:

- **Checkout identity:** support guest checkout as well as authenticated customers. Store nullable `user_id` plus customer name/phone snapshots. Guest order lookup must use a high-entropy opaque tracking token (store only its hash), not a guessable order ID or phone number alone.
- **Coupons:** keep the existing `offers` concept for display/promotional campaigns; implement coupon codes only if the product explicitly requires them in checkout. If required, use a dedicated coupon/redemption model and immutable discount snapshots.
- **Reservations:** reservation is separate from active order occupancy. A reservation records a time interval and party size; table allocation must prevent overlapping confirmed reservations for the same table, using a transaction/locking strategy appropriate to the selected DB engine. Reservations do not count as active orders.
- **Delivery assignment:** staff/manager assignment is manual initially; automatic assignment is deferred.
- **Dine-in payment:** retain the approved lifecycle rule: service handoff first, then full cash collection, then automatic completion.
- **Database engine:** MySQL is the repository default; verify the deployed engine and version before finalizing check constraints and concurrency tests.

No PHP code or schema migration has been changed as part of this proposal.
