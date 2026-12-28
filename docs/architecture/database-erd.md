# Database ERD and Relational Contract

- Status: Approved logical design baseline
- Scope: Single restaurant; `delivery` and `dinein`; cash-only; no inventory.
- This is a logical ERD. Physical column types and engine-specific constraints are finalized during migration implementation after confirming the deployed MySQL version.

## 1. Entity relationship diagram

```mermaid
erDiagram
    USERS o|--o{ ORDERS : places
    USERS ||--o| CARTS : owns
    CARTS ||--o{ CART_ITEMS : contains
    FOODS ||--o{ CART_ITEMS : selected_in
    CATEGORIES ||--o{ FOODS : classifies
    FOODS ||--o{ FOOD_IMAGES : has_images
    FOODS ||--o{ FOOD_SIZES : has_sizes
    FOODS ||--o{ FOOD_OFFER : promotion_link
    OFFERS ||--o{ FOOD_OFFER : includes_food
    RESTAURANT_TABLES o|--o{ ORDERS : historical_table_for
    ORDERS ||--|{ ORDER_ITEMS : contains
    FOODS o|--o{ ORDER_ITEMS : catalog_reference
    FOOD_SIZES o|--o{ ORDER_ITEMS : selected_size_reference
    RESTAURANT_TABLES ||--o| ACTIVE_TABLE_ASSIGNMENTS : currently_claimed_by
    ORDERS ||--o| ACTIVE_TABLE_ASSIGNMENTS : claims
    ORDERS ||--o| PAYMENTS : paid_by
    USERS ||--o{ PAYMENTS : collects
    ORDERS ||--o{ ORDER_STATUS_HISTORY : records
    USERS o|--o{ ORDER_STATUS_HISTORY : performs
    ORDERS ||--o| DELIVERY_ASSIGNMENTS : delivery_workflow
    USERS ||--o{ DELIVERY_ASSIGNMENTS : courier
    USERS ||--o{ DELIVERY_ASSIGNMENTS : assigns
    RESTAURANT_TABLES ||--o{ RESERVATIONS : reserved_table
    USERS o|--o{ RESERVATIONS : books
    USERS o|--o{ RESERVATIONS : creates

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        string image
        boolean is_active
    }
    FOOD_IMAGES {
        bigint id PK
        bigint food_id FK
        string image
    }
    OFFERS {
        bigint id PK
        string title
        decimal discount_percentage
        boolean is_active
        timestamp start_date
        timestamp end_date
    }
    FOOD_OFFER {
        bigint id PK
        bigint food_id FK
        bigint offer_id FK
    }
    CARTS {
        bigint id PK
        bigint user_id FK
        string session_token_hash UK
    }
    CART_ITEMS {
        bigint id PK
        bigint cart_id FK
        bigint food_id FK
        bigint food_size_id FK
        json customizations
        string special_instructions
        int quantity
    }
    USERS {
        bigint id PK
        string name
        string last_name
        string email
        string phone
        timestamp deleted_at
    }
    RESTAURANT_TABLES {
        bigint id PK
        string name
        int capacity
        boolean is_active
    }
    FOODS {
        bigint id PK
        bigint category_id FK
        string name
        decimal price
        boolean is_available
        timestamp deleted_at
    }
    FOOD_SIZES {
        bigint id PK
        bigint food_id FK
        string name
        decimal price
    }
    ORDERS {
        bigint id PK
        string order_number UK
        bigint user_id FK
        string customer_name
        string customer_phone
        string type
        string status
        string payment_status
        string payment_method
        bigint restaurant_table_id FK
        decimal subtotal
        decimal discount_total
        decimal delivery_fee
        decimal total
        string delivery_address
        string guest_tracking_token_hash
        timestamp cancelled_at
        bigint cancelled_by FK
        string cancellation_reason
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint food_id FK
        bigint food_size_id FK
        string food_name_snapshot
        string size_name_snapshot
        json customizations_snapshot
        int quantity
        decimal unit_price
        decimal line_total
    }
    ACTIVE_TABLE_ASSIGNMENTS {
        bigint restaurant_table_id PK,FK
        bigint order_id UK,FK
        timestamp assigned_at
        bigint assigned_by FK
    }
    PAYMENTS {
        bigint id PK
        bigint order_id UK,FK
        string method
        decimal amount
        string status
        bigint collected_by FK
        string idempotency_key UK
        timestamp collected_at
    }
    ORDER_STATUS_HISTORY {
        bigint id PK
        bigint order_id FK
        string from_status
        string to_status
        bigint changed_by FK
        string reason
        json metadata
        timestamp created_at
    }
    DELIVERY_ASSIGNMENTS {
        bigint id PK
        bigint order_id UK,FK
        bigint courier_user_id FK
        bigint assigned_by FK
        timestamp assigned_at
        timestamp accepted_at
        timestamp picked_up_at
        timestamp delivered_at
    }
    RESERVATIONS {
        bigint id PK
        bigint restaurant_table_id FK
        bigint user_id FK
        string guest_name
        string guest_phone
        int party_size
        timestamp starts_at
        timestamp ends_at
        string status
        bigint created_by FK
    }
```

## 2. Relationship cardinality and meaning

- The existing catalog consists of categories, foods, food images, sizes, and promotional offers. Offers currently attach to foods through a many-to-many pivot; they are promotional discounts, not coupon codes.
- A cart belongs either to one authenticated user or to one guest session. `user_id` and `session_token_hash` are nullable unique keys; application validation must enforce exactly one owner type. A cart contains items with optional size, customization selections, and special instructions. Cart rows are temporary checkout state, not purchase history.
- When a guest signs in, merge their session cart into the user's cart in a transaction. Merge only equivalent selections (food, size, normalized customizations, and instructions), add quantities, and then retire the guest cart. Never trust a client-supplied session identifier as authorization; use a high-entropy server-generated session secret and store its hash.
- This diagram includes the existing catalog/cart entities alongside the planned order, payment, reservation, and audit entities. Authentication support tables (OTP, password resets, Sanctum tokens, and Spatie permissions) are infrastructure tables and are intentionally not expanded here.

- A user may place many orders; an order may have no user when placed as a guest. Customer identity and contact details are snapshotted on the order.
- A restaurant table may be associated with many historical dine-in orders over time. An order may reference one table; delivery orders must have no table.
- An order has one or more immutable order-item snapshots. Catalog references are nullable so catalog deletion cannot erase the purchase record.
- A restaurant table may have at most one active assignment; an order may have at most one active table assignment. Both are enforced with unique/primary keys.
- An order has at most one successful full-cash payment in the initial model. A payment records the collecting employee and timestamp.
- An order has many status-history entries. Each successful state transition writes its history entry in the same transaction.
- A delivery order has at most one active/current delivery assignment in the initial workflow. Reassignment policy must preserve assignment history if it is later introduced; do not overwrite courier history silently.
- A table may have many reservations over time. Confirmed reservation intervals for the same table must not overlap. Reservations do not create active order assignments.
- User foreign keys for historical actor fields should use restrictive deletion or nullable references with snapshots; never cascade-delete orders, payments, or audit history.

## 3. Domain constraints

### Orders

- `type IN ('delivery', 'dinein')`.
- `status IN ('received', 'preparing', 'ready', 'served', 'out_for_delivery', 'delivered', 'completed', 'cancelled')`.
- `payment_status IN ('unpaid', 'paid')`.
- `payment_method` is cash only; it may be null before collection if the chosen physical design needs that.
- Dine-in requires `restaurant_table_id`; delivery requires it to be null.
- Delivery requires a destination address snapshot and customer contact information.
- Guest orders require a cryptographically random tracking token; store only a secure hash. Do not expose sequential order IDs as guest access credentials.
- `completed` and `cancelled` are terminal and mutually exclusive.
- Use decimal monetary values with consistent precision and currency rules. Do not use float/double for money.

### Order items

- Store food name, selected size name, customization, quantity, unit price, and line total at checkout.
- `food_id` and `food_size_id` are nullable historical references with `ON DELETE SET NULL`; snapshots remain authoritative.
- Quantity must be a positive integer; unit price and line total must be non-negative.
- The order total is calculated server-side from validated item snapshots, discount, and delivery fee; never trust client-submitted prices or totals.

### Active table assignments

- `restaurant_table_id` is the primary key or unique key.
- `order_id` is unique.
- Insert assignment in the same transaction as creating a dine-in order.
- Delete assignment in the same transaction as valid cancellation or successful completion.
- Lock the restaurant table row before attempting assignment; unique constraints remain the final race-condition guard.
- Keep the order's historical table reference after assignment release.

### Payments

- Exactly one full payment for the order in this initial cash-only workflow.
- Payment amount must equal the final order total exactly.
- Payment insert, order `payment_status` update, and lifecycle transition to `completed` must be atomic when the relevant order handoff condition is already met.
- Delivery confirmation and full cash payment recording must be one atomic application operation.
- Use an idempotency key and unique constraint to prevent duplicate collection.
- Do not edit/delete a collected payment. Any refund/correction is a separately designed audited adjustment ledger, not part of this initial schema.

### Reservations

- `party_size > 0`, `ends_at > starts_at`, and party size must not exceed table capacity.
- Only confirmed reservations participate in overlap checks.
- Two confirmed reservations for the same table must not overlap.
- Implement reservation creation/update with transaction and row locking. A plain pre-check without a lock is insufficient under concurrent requests.
- Reservation time zone policy must be explicit in application configuration; store timestamps consistently (UTC recommended).

## 4. Indexes

At minimum:

- `orders(order_number)` unique.
- `orders(user_id, created_at)`.
- `orders(status, created_at)`.
- `orders(type, status, created_at)`.
- `orders(restaurant_table_id, created_at)`.
- `order_items(order_id)`.
- `active_table_assignments(restaurant_table_id)` primary/unique and `active_table_assignments(order_id)` unique.
- `payments(order_id)` unique and `payments(idempotency_key)` unique.
- `order_status_history(order_id, created_at)`.
- `delivery_assignments(order_id)` unique and `delivery_assignments(courier_user_id, assigned_at)`.
- `reservations(restaurant_table_id, starts_at, ends_at, status)`.

## 5. Transaction boundaries

1. **Place dine-in order:** validate menu and customer/order data; lock table row; verify no active assignment; calculate totals server-side; create order and item snapshots; insert active assignment; insert initial status-history record; commit.
2. **Place delivery order:** validate menu and destination; calculate totals; create order and snapshots; insert initial status-history record; commit. No table assignment is created.
3. **Kitchen transition:** lock order; authorize kitchen role; validate transition; update status and append history; commit.
4. **Dine-in service and payment:** authorized waiter records `served`; cashier records exact full cash payment; atomically set payment paid, order completed, append history, and release active table assignment.
5. **Delivery handoff and payment:** authorized courier confirms customer handoff and exact full cash collection; atomically record delivery timestamp/payment, update delivery/order states, append history, and commit.
6. **Cancellation:** lock order; authorize actor based on current stage; validate reason; set cancelled fields/status; append history; release active table assignment for dine-in; commit. Existing payment must never be silently erased.
7. **Reservation:** lock table; validate capacity and interval; enforce no overlap among confirmed reservations; persist reservation.

## 6. Deliberate exclusions

- No inventory, ingredients, recipes, stock, stock movements, or waste tables.
- No partial/split payments, electronic payments, or non-cash tenders.
- No takeaway order type.
- No multi-restaurant/tenant columns.
- No automatic courier dispatch in the first version.
- No refund workflow until its separate audited ledger and policy are designed.

## 7. Implementation gate

Before writing migrations, inspect the existing full application references and settle any remaining mismatch between UI/business requirements and this logical model. Then implement migrations and models, followed by migration-from-empty, rollback, uniqueness, concurrency, payment-idempotency, cancellation, and historical-retention tests.
