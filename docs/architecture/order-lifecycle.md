# Order Lifecycle Design

- Status: In progress
- Scope: Single-restaurant system
- Decision date: 2026-12-28

This document records confirmed business decisions separately from lifecycle details that still require design.

## Confirmed decisions

### Order submission and kitchen dispatch

- A customer-submitted order is created and dispatched to the kitchen immediately after successful validation and persistence.
- There is no staff approval/acceptance gate between submission and kitchen dispatch.
- This applies equally to `delivery` and `dinein` orders.
- The kitchen is the first operational destination for both order types.
- The system must not leave a successfully submitted order waiting in a customer-facing `pending approval` state.
- Kitchen staff work from the kitchen queue and update preparation progress through the defined operational workflow.

### Kitchen completion and handoff

- When the chef marks an order `ready`, that means preparation is complete; it does not mean the order has been served or dispatched.
- For `dinein`, a waiter (or an authorized staff member responsible for service) explicitly confirms handoff to the guest. The order then transitions to `served`.
- For `delivery`, the delivery handoff is a separate action. An authorized staff member confirms that the courier has taken the order, and it then transitions to `out_for_delivery`.
- The chef is not responsible for confirming table service or courier dispatch.
- The system must record who performed each handoff and when, for auditability.

### Payment and order completion

- Cash is the only supported payment method in the current scope.
- Partial payments are not supported. Each order is either fully unpaid or fully paid; there is no partial-payment state or split collection.
- Payment state is separate from operational order state.
- A dine-in order may be served while payment remains unpaid.
- For delivery, the courier collects the full cash amount from the customer at the delivery handoff and records the collection in the system.
- A delivery order is not considered fully completed until delivery is confirmed and the full cash collection is recorded successfully.
- Payment recording must identify the staff/courier account that recorded the collection and include the amount and timestamp.
- A dine-in table is released only after full cash collection and explicit order completion, or after a valid cancellation under the cancellation policy.
- A delivery order has no table assignment to release.

### Order types

- Supported types are `delivery` and `dinein` only.
- Delivery orders do not reserve restaurant tables.
- Dine-in orders must claim exactly one available table through the concurrency-safe active table assignment mechanism described in ADR 0001.

## Proposed lifecycle outline — not yet finalized

The following labels are working candidates, not accepted schema values:

- Shared kitchen progression: `received` → `preparing` → `ready`
- Dine-in after kitchen readiness: `served` → full cash collection → `completed`
- Delivery after kitchen readiness: `out_for_delivery` → `delivered` + full cash collection → `completed`
- Cancellation: a controlled terminal path subject to role, timing, reason, and payment rules.

The final state names and allowed transitions must be agreed before implementation. In particular, do not conflate kitchen readiness, service/delivery handoff, delivery completion, cash collection, and order closure into one status.

## Design constraints

- Order creation, order-item snapshots, and (for dine-in) table assignment must be atomic.
- A successfully committed order must be visible to the kitchen queue without requiring a separate staff acceptance action.
- Kitchen updates must be authorized and validated against allowed state transitions.
- Service and courier handoffs must be separate, authorized, timestamped actions.
- Payment recording must be auditable and idempotent; duplicate cash-payment submissions must not double-record payment.
- Payment recording must reject amounts below or above the outstanding full order total; partial or split collection is not allowed.
- Completing a dine-in order while unpaid must be rejected and must not release its table.
- A delivery order cannot be completed until delivery and full cash collection are both confirmed.
- Cancellation must be an explicit policy-controlled transition and must release an active table assignment atomically when cancellation is valid.
- Delivery and dine-in must share the core order creation and kitchen workflow while retaining their type-specific post-kitchen steps.

## Open design questions

- Exact operational status names and transition graph.
- Whether the kitchen queue displays newly submitted orders as `received` or another label.
- Which staff roles may update kitchen, service, delivery, payment, completion, and cancellation states.
- Cancellation eligibility by lifecycle stage, required reason, and authorization.
- Required audit events and notification behavior for each transition.

No application code or database schema should be changed until the lifecycle and its transition rules are finalized.
