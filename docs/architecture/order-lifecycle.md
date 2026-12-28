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

### Cancellation policy

- Before kitchen preparation starts (before `preparing`), the customer may cancel their own order.
- Once the order enters `preparing` and until it reaches `ready`, cancellation is restricted to an authorized staff member and a reason is mandatory.
- From `ready` onward, including after dine-in service handoff or courier handoff, cancellation requires manager-level authorization and a mandatory recorded reason. It is an exceptional administrative action, not a normal customer/staff cancellation.
- A completed order cannot be cancelled through the ordinary cancellation workflow. Any post-completion correction must be handled as a separately audited administrative/financial adjustment, not by rewriting the order as cancelled.
- A cancelled order remains permanently recorded for audit and analytics; it is never deleted.
- Valid cancellation of a dine-in order releases its active table assignment atomically with the cancellation. Delivery cancellation has no table-release action.
- Cancellation records the actor, timestamp, reason, and lifecycle stage at cancellation.
- There is no inventory subsystem. Cancellation must not trigger stock deductions, stock restoration, ingredient accounting, or waste accounting.
- If a cash collection has already been recorded, cancellation must not silently erase or reverse it. Such a case requires a separately authorized and auditable cash adjustment/refund workflow; this exceptional workflow remains to be designed before implementation.

### Roles and authorization policy

Use role-based access control with least privilege. A user's role grants only the operational permissions listed below; ownership checks and order-type checks still apply to every action.

- **Customer**: create orders; view only their own orders; cancel only their own order before it enters `preparing`. A customer cannot edit kitchen, handoff, payment, or completion state.
- **Kitchen staff**: view the kitchen queue and move an eligible order through kitchen preparation states (`preparing`, then `ready`). They cannot mark a dine-in order served, dispatch a courier, collect payment, complete an order, or perform manager-only cancellation.
- **Waiter / service staff**: view relevant dine-in orders and confirm the guest handoff (`served`) after `ready`. They may request or perform an authorized cancellation before `ready` only if explicitly granted the cancellation permission; the reason is mandatory. They do not change kitchen states or delivery states.
- **Delivery staff / courier**: view delivery assignments; acknowledge taking an order for delivery; confirm delivery and record the full cash collected for that delivery. The system records the authenticated actor and timestamp. They cannot alter kitchen preparation, dine-in service, or manager-only cancellation.
- **Cashier**: record full cash collection for dine-in orders and perform the payment-related closeout action when the dine-in order has been served and fully paid. A cashier cannot mark food ready/served, confirm courier delivery, or cancel orders after the normal staff cancellation window.
- **Manager**: oversee all orders and staff workflows; authorize cancellation from `ready` onward (including after handoff) with a mandatory reason; authorize exceptional operational corrections through dedicated audited actions. A manager cannot silently erase payment records or rewrite a completed order as cancelled. Financial corrections/refunds require a separate audited adjustment workflow.
- **System administrator**: manage accounts, roles, permissions, and technical configuration. This role has no automatic operational authority over orders or payments; operational permissions must be explicitly granted if the same person also performs a restaurant role.

### Authorization invariants

- Every customer read or mutation is scoped to orders owned by that customer.
- Every staff action is checked server-side against role/permission, order type, current state, and any required assignment; hiding a button in the UI is not authorization.
- State transitions are performed through application use cases/policies, never by accepting a client-supplied status value directly.
- Manager overrides require a reason and create an immutable audit record containing actor, action, order, previous/new state (where applicable), reason, and timestamp.
- Payment records are append-only business records. Corrections are represented by separate adjustment entries, not destructive edits.
- Permissions should be granular (for example `orders.kitchen.update`, `orders.dinein.serve`, `orders.delivery.dispatch`, `payments.cash.record`, `orders.cancel.standard`, `orders.cancel.manager`) rather than relying only on broad role-name checks.

### Order types

- Supported types are `delivery` and `dinein` only.
- Delivery orders do not reserve restaurant tables.
- Dine-in orders must claim exactly one available table through the concurrency-safe active table assignment mechanism described in ADR 0001.

## Approved operational lifecycle

Operational order status and payment status are separate dimensions. Never encode payment collection as an order status, and never infer that an order is complete merely because kitchen preparation or handoff has finished.

### Operational statuses

The approved operational statuses are:

- `received`: order has been validated, persisted, and dispatched to the kitchen queue.
- `preparing`: kitchen staff have started preparation.
- `ready`: kitchen preparation is complete; the order awaits its type-specific handoff.
- `served`: a dine-in order has been handed to the guest by authorized service staff.
- `out_for_delivery`: a delivery order has been handed to the courier by authorized staff.
- `delivered`: the courier has confirmed delivery to the customer. This transition is committed together with recording full cash collection.
- `completed`: terminal successful state reached automatically when all type-specific operational and payment conditions are satisfied.
- `cancelled`: terminal cancellation state reached only through the cancellation policy.

### Allowed transitions

- All orders: `received` → `preparing` → `ready`.
- Dine-in only: `ready` → `served` → `completed`. The final transition occurs automatically when full cash payment is recorded after service.
- Delivery only: `ready` → `out_for_delivery` → `delivered` → `completed`. Confirmation of delivery and recording full cash collection are one atomic business operation; completion follows automatically once both facts are committed.
- Any eligible non-terminal order may transition to `cancelled` only through the role-, stage-, and reason-controlled cancellation use case.
- No other transitions are allowed. In particular, no backward transitions, direct client-supplied status updates, or transitions out of `completed` or `cancelled` are permitted.

### Payment lifecycle

- Payment status remains separate: `unpaid` or `paid` only.
- Dine-in payment is recorded only after the order reaches `served`; recording the exact full amount atomically marks payment as `paid` and order status as `completed`.
- For delivery, the courier collects the exact full amount at customer handoff. The authenticated courier/staff action confirms delivery and records payment atomically, resulting in `delivered`, `paid`, and then `completed` within the same transaction.
- A payment operation must be idempotent and protected against duplicate submissions. The system records actor, amount, and timestamp.
- Amounts below or above the full order total are rejected. There are no partial payments, split collections, or overpayments.

### Terminal-state rules

- `completed` and `cancelled` are terminal and mutually exclusive.
- A completed order cannot be cancelled or reopened through ordinary order workflows. Any correction requires a separate audited administrative/financial adjustment.
- A cancelled order is retained permanently for history, audit, and analytics; it is never deleted.
- Dine-in table assignment is released atomically when the order becomes `completed` or is validly `cancelled`.
- Delivery orders never claim or release a restaurant table.

The status vocabulary and transition graph above are the approved domain contract for implementation. Database representation and migration details must still be designed against the existing schema before coding.

## Design constraints

- Order creation, order-item snapshots, and (for dine-in) table assignment must be atomic.
- A successfully committed order must be visible to the kitchen queue without requiring a separate staff acceptance action.
- Kitchen updates must be authorized and validated against allowed state transitions.
- Service and courier handoffs must be separate, authorized, timestamped actions.
- Payment recording must be auditable and idempotent; duplicate cash-payment submissions must not double-record payment.
- Payment recording must reject amounts below or above the full order total; partial or split collection is not allowed.
- Completing a dine-in order while unpaid must be rejected and must not release its table.
- A delivery order cannot be completed until delivery and full cash collection are both confirmed.
- Cancellation must follow the confirmed role-and-stage policy above, preserve the order and audit trail, and release an active table assignment atomically when valid.
- Delivery and dine-in must share the core order creation and kitchen workflow while retaining their type-specific post-kitchen steps.

## Open design questions

- Required audit events and notification behavior for each transition.

No application code or database schema should be changed until the lifecycle and its transition rules are finalized.
