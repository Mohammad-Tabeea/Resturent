# Restaurant Management System — Architecture Baseline

## 1. Product scope

This repository is being evolved into a complete management system for **one restaurant**.

Confirmed order types:
- `delivery`
- `dinein`

Confirmed payment method for the current scope:
- `cash` only

There is no takeaway flow or online payment integration in the current scope. Do not introduce multi-tenancy.

## 2. Approved product capabilities

The system is planned to include these five capability groups:

1. **Online ordering** — customer cart and checkout, item sizes/customizations, notes, admin-managed time-limited product offers/discounts (show the original price, discounted price, and discount percentage in both the menu listing and the food details page while an offer is active), delivery address and delivery fee.
2. **Kitchen Display System (KDS)** — kitchen queue and preparation states, with real-time updates when justified.
3. **Table management** — table capacity and availability, reservations, table status and QR menu support.
4. **Delivery management** — delivery assignment, delivery lifecycle and delivery performance/history.
6. **Advanced analytics** — revenue, best-selling items, average order value, cancellations and period-based reports.

These five capabilities will be delivered incrementally. The first engineering priority is stabilizing the existing order workflow and its data model.

## 3. Architectural direction

Adopt a **Modular Monolith** with pragmatic **Layered Architecture**. Keep the existing Laravel application and deployment model; do not introduce microservices or a frontend rewrite as an architectural exercise.

Conceptual layers:

- **Presentation:** Controllers, Form Requests, Blade views and API Resources. Translate transport input and output; do not own business workflows.
- **Application:** use-case/application services, command/query orchestration and DTOs. Coordinate domain behavior and persistence.
- **Domain:** business rules, lifecycle policies, invariants, value objects and domain events where they provide real value.
- **Infrastructure:** Eloquent persistence, repository implementations, cache, notifications and framework integrations.

Dependencies should point toward business policy. Framework-specific concerns should not leak into domain rules unnecessarily.

Organize code by business capability where practical. Avoid creating empty interfaces, pass-through services or one-class-per-pattern structures without a concrete reason.

## 4. Pattern and quality policy

Use patterns to solve demonstrated problems, not to decorate the codebase:

- Repository abstraction where it provides a meaningful persistence boundary or test seam.
- Strategy for genuinely interchangeable policies (for example, delivery-fee calculation).
- Explicit order state-transition policy/state machine to prevent invalid lifecycle changes.
- Domain events/observers for side effects that should follow committed business actions.
- Factories only where object creation has meaningful branching or invariants.
- DTOs for explicit boundaries; Form Requests for transport validation.
- Dependency Injection and SOLID principles throughout.

Required engineering qualities:
- Controllers remain thin.
- Business operations that must succeed or fail together use database transactions.
- Authorization is enforced at the relevant use-case/resource boundary.
- Historical order data is preserved through snapshots rather than depending on mutable catalog records.
- Important state changes are auditable.
- Unit, feature and integration tests cover business rules and failure paths.
- Database constraints and indexes reinforce, rather than replace, application rules.

## 5. Initial order domain direction

Order type and payment method are separate concepts:
- `type`: `delivery` or `dinein`
- `payment_method`: `cash`
- `payment_status`: initially `unpaid` / `paid` (refund handling to be designed with payment workflows)
- `status`: operational lifecycle, not payment state

The exact status vocabulary and allowed transitions must be finalized before implementation. Candidate operational milestones include pending/confirmed, preparing, ready, served (dine-in), out-for-delivery and delivered (delivery), completed and cancelled.

A successful checkout should atomically validate the cart and availability, create the order and immutable item snapshots, calculate totals, and clear the cart. Empty carts, unavailable items, stale prices and concurrent submissions must be handled deliberately.

Order items should retain the purchased item name and unit price (and relevant selected options) as historical snapshots. Deleting or editing a catalog item must not rewrite past receipts or erase order history.

Dine-in order creation must be a real persisted order linked to a valid table; session-only table selection is not an order. Table occupancy and order creation need concurrency-safe rules.

## 6. Findings to address from the current implementation

The initial source review identified these concrete issues for the stabilization phase:

- Duplicate route declarations for menu, category, order and tables.
- The order route is declared both outside and inside the authentication group.
- The current order service creates the order before checking whether a delivery cart exists or has items.
- Order creation, item creation, total calculation and cart clearing are not protected by one transaction.
- The current service only creates order items for delivery; dine-in is not completed as a persisted order workflow.
- The controller accepts a generic Request and builds a DTO from all request input despite an existing OrderRequest.
- The order success action has no visible ownership check.
- The current order type vocabulary is `delivery/table`, which must be migrated carefully to the agreed `delivery/dinein` vocabulary.
- The order and order-item migration rollback names do not match the tables created.
- Order items currently reference mutable food records with cascade deletion and do not preserve a product-name snapshot.

These findings are an initial review, not a claim that every related edge case has already been audited.

## 7. Delivery sequence

1. Backend stabilization and architecture boundaries.
2. Order management and lifecycle.
3. Food customization and admin-managed product offers.
4. Table and reservation management.
5. Kitchen Display System.
6. Delivery management.
8. Analytics and financial reporting.
9. Frontend improvements aligned with the finalized backend contracts.
10. Integration, security and regression testing.

## 8. Confirmed table occupancy policy

- Each table may have only one active dine-in order at a time.
- The database must enforce this invariant, not merely the UI or an application-level pre-check.
- Creation and release of the active table assignment must be transaction-safe, as detailed in ADR 0001.

## 9. Working agreement

All implementation work happens on a feature branch, in small reviewable commits. Inspect current code before editing, explain the design trade-offs, run the available checks, and keep changes unmerged until they have been reviewed and explicitly approved.
