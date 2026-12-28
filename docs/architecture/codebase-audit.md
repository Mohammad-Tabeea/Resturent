# Codebase Audit — Database and Order Workflow

- Branch reviewed: `feature/restaurant-architecture-foundation`
- Review basis: current tracked source files and migrations on the branch at the time of this audit.
- Scope: existing routes, order/cart/table workflow, Eloquent models, migrations, seeders, authorization setup, analytics view, and test inventory.
- This began as a source review. Following the user's approval of guest-session carts and independent reservations, the core schema migrations were then updated on this branch. The application has not been executed and migrations have not been run against a database.

## Executive summary

The repository has a usable Laravel 10 foundation and existing catalog, cart, offer, authentication, and role-related code. However, the current ordering path is not yet a reliable transaction boundary, route authorization is incomplete, and several migrations/models/views disagree about the same schema. The approved target design should be implemented as a deliberate replacement of the current order/table persistence model rather than incremental additions around the existing `pending/table` implementation.

## Findings by severity

### Critical — management routes are not protected

- `routes/web.php` registers `Route::resource('foods', ...)`, `Route::resource('categories', ...)`, and `Route::resource('offers', ...)` outside an authentication/authorization group. These resources expose write endpoints unless separately protected elsewhere; no such protection is present in the inspected controllers.
- The routes file contains duplicate definitions for `/menu`, `/menu/category/{slug}`, `/order`, and `/tables`, including conflicting middleware placement and duplicate route names.
- `app/Providers/AuthServiceProvider.php` has no policies. `app/Http/Kernel.php` does not register Spatie's role/permission middleware aliases. Dashboard role checks are performed in `DashboardController`, but that does not protect the CRUD resource routes.
- Action: consolidate routes, separate public read-only menu routes from staff/admin write routes, and apply server-side policies/permissions to every management and order action before enabling the new workflows.

### Critical — current order creation is not atomic or complete

- `app/Services/OrderService.php` creates the order before checking that a cart exists and contains items. It does not use a database transaction.
- It creates order items only for `delivery`; the dine-in/table path does not create item rows or calculate a total.
- It reads current food prices directly, stores no product/size/customization snapshots, and deletes cart items after the writes without a transaction protecting the complete operation.
- `app/Http/Controllers/OrderController.php` accepts generic `Request`, reads raw request data, and constructs the DTO from `$request->all()`. The existing `OrderRequest` is not used by the action.
- The controller treats `type=table` as temporary session state and redirects to table selection; the subsequent POST still follows the incomplete order path. The current workflow therefore does not meet the approved `dinein` lifecycle.
- Action: replace this with explicit place-delivery and place-dine-in use cases, server-side price calculation, snapshots, transaction boundaries, and a database-enforced active table assignment.

### High — schema and application vocabulary are inconsistent

- The orders migration defines type values `delivery` and `table`; the approved domain uses `delivery` and `dinein`.
- The orders migration defaults status to `pending`; the approved lifecycle starts at `received`.
- `OrderRequest` validates `delivery,table`, while the DTO accepts an unconstrained string.
- The table migration initially creates `number/seats`, then a later migration drops those columns and adds `name/capacity`. The current `RestaurantTable` model uses `name/capacity/status`, but `resources/views/food/tables.blade.php` still renders `$table->number`.
- `User::$fillable` includes `last_name`, but the inspected users migration does not create a `last_name` column.
- `User` defines `reservations()` and `reviews()` relationships, but no corresponding Reservation or Review model/migration appears in the repository tree. Reservations are planned; Reviews are not part of the currently approved five-feature scope.
- Action: reconcile vocabulary and model contracts before replacing migrations. Keep Review outside the current build unless separately approved.

### High — deletion rules can destroy purchase history

- The orders migration uses `cascadeOnDelete()` for `orders.user_id`.
- The order-items migration uses `cascadeOnDelete()` for `order_items.food_id`.
- Those rules can remove historical order or item records when a user or catalog food is deleted, contrary to the approved immutable purchase-history design.
- Action: use nullable historical references with snapshots and `SET NULL` where appropriate; do not cascade-delete orders, payments, or audit history.

### High — migration rollback defects

Verified incorrect or incomplete `down()` methods:
- `2026_06_12_141322_create_food_table.php` drops `food`, but `up()` creates `foods`.
- `2026_06_18_094911_create_restaurant_tables_table.php` drops `tables`, but `up()` creates `restaurant_tables`.
- `2026_06_18_094951_create_orders_table_table.php` drops `orders_table`, but `up()` creates `orders`.
- `2026_06_18_095012_create_order_items_table_table.php` drops `order_items_table`, but `up()` creates `order_items`.
- `2026_06_14_001204_add_slug_to_categories_table.php` has an empty rollback callback and does not drop `slug`.
- Action: because existing data was confirmed disposable, consolidate/rebuild the migration set cleanly rather than preserving the historical sequence of corrective migrations. Verify fresh migration and rollback from an empty database.

### High — cart uniqueness and checkout input gaps

- `Cart` is modelled as a user has-one relation, but the carts migration has no unique constraint on `user_id`.
- `cart_items` has no unique composite constraint for `(cart_id, food_id)`; the add action performs a read-then-increment sequence that can race.
- Cart items do not store size or customization choices, and the current cart view calculates display totals from the current food price.
- The current cart routes require authentication, while the approved design includes guest checkout.
- Action: decide whether the cart itself is guest/session-backed or whether guest cart data is migrated at sign-in; preserve selected size/customizations and merge/checkout behavior consistently. Enforce cart uniqueness at the database layer.

### High — tests do not cover the business domain

- The tracked test tree contains only `tests/Feature/ExampleTest.php` and `tests/Unit/ExampleTest.php`; no order, cart, table concurrency, authorization, payment, cancellation, or reservation tests were found.
- Action: build tests alongside each use case, including race-condition tests for a single active order per table and idempotent cash collection.

### Medium — seeders are not reproducible or correctly orchestrated

- `DatabaseSeeder` comments out `RoleSeeder` but calls `UserRoleSeeder`. The latter assigns roles by fixed user IDs and can fail if the roles do not exist.
- `RestaurantTableSeeder` and `FoodSystemSeeder` are not called by the inspected `DatabaseSeeder`.
- `FoodSystemSeeder` chooses categories, names, prices, and values randomly, making a seeded environment non-deterministic.
- Action: make seeders idempotent, order dependencies explicitly, avoid fixed user IDs, and separate demo data from required system bootstrap data.

### Medium — analytics are presentation-only mock data

- `resources/views/admin/analytics/index.blade.php` contains hard-coded monthly order and revenue arrays. It is not querying actual order records.
- Action: build analytics queries only after the new order/payment lifecycle and definitions of revenue, cancellations, and reporting dates are stable.

### Medium — current catalog/offer implementation needs explicit semantics

- Offers currently use a percentage discount and a many-to-many `food_offer` pivot. No coupon-code or redemption model exists.
- The pivot has no unique constraint on `(food_id, offer_id)`.
- The offer accessor computes a combined price from related food prices; this is not yet a complete checkout pricing policy for bundle offers, overlapping promotions, or eligibility.
- Action: retain offers as promotional catalog entities for now. Do not invent coupon-code behavior or persist coupon tables unless that requirement is separately approved. Define how active offers affect the checkout price before implementing discount calculation.

## Confirmed existing application data areas

- Catalog: categories, foods, food images, food sizes.
- Promotions: offers and the food-offer pivot.
- Cart: carts and cart items.
- Identity/access: users, OTP codes, password reset support, Sanctum tokens, Spatie permissions/roles.
- Contact: contact-us records.
- Ordering: orders, order items, restaurant tables (current implementation is incomplete).
- Planned but not implemented in the inspected tree: reservations, active table assignments, payments, order status history, delivery assignments.

The ERD has been expanded to show the existing catalog and cart relationships alongside the planned transactional entities. Authentication infrastructure tables remain intentionally outside the business ERD.

## Recommended implementation sequence

1. Finalize the full ERD and exact cart/guest-checkout behavior.
2. Consolidate route definitions and establish the authorization matrix/policies.
3. Rebuild migrations from an empty database with correct FK retention rules, unique constraints, indexes, and reservation/table concurrency strategy.
4. Implement models and relationships matching the schema.
5. Implement order placement use cases with immutable snapshots and transactions.
6. Implement lifecycle transitions, table assignment/release, delivery assignment, and cash collection with append-only history.
7. Add guest order access using a high-entropy tracking token whose hash is stored in the database.
8. Add automated feature/integration tests before analytics and UI polish.

## Schema implementation completed after the audit

The following migration work has since been committed to this feature branch:

- Added `last_name` to the users schema to match the current User model's fillable contract.
- Consolidated category slug into the categories creation migration and removed the separate add-slug migration.
- Corrected the OTP rollback table name.
- Corrected the foods rollback table name and aligned numeric precision/indexes.
- Added a unique food-size name per food and unique food-offer pivot pair.
- Reworked carts to support one authenticated owner or one guest session hash; expanded cart items with optional size, customizations, and special instructions.
- Rebuilt restaurant tables directly with `name`, `capacity`, and `is_active`; removed the obsolete follow-up table rename migration.
- Rebuilt orders and order items around `delivery/dinein` vocabulary, guest identity snapshots, order-number and guest-token uniqueness, full monetary totals, immutable item snapshots, and non-cascading historical references.
- Added migrations for active table assignments, cash payments, order status history, delivery assignments, and reservations.
- Removed the redundant malformed `password_resets` migration because `config/auth.php` already points to Laravel's correctly structured `password_reset_tokens` table.

## Current implementation status

- Schema migrations and core persistence models are in place on the feature branch.
- Guest cart ownership is represented by a hashed session token; the application must still implement secure token lifecycle, session-cart merge, and authorization.
- Reservation persistence is in place; overlap prevention still requires a transactional application service that locks the target table row.
- Active table assignment uniqueness is enforced by the schema; order creation/completion/cancellation use cases still need to create and release assignments atomically.
- Payment idempotency and one-payment-per-order uniqueness are represented in the schema; the cash collection use case and its tests are not implemented yet.

## Remaining verification and non-actions

- The migrations have not yet been executed against MySQL or SQLite; fresh migration and rollback verification is still required.
- Core Eloquent models for carts, cart items, orders, order items, restaurant tables, users, active table assignments, payments, order status history, delivery assignments, and reservations have now been aligned/added. The order/cart controllers and services, route authorization, and Blade views still need to be updated before the application can be considered runnable on this branch.
- System role/table seeders have been made idempotent and aligned with the revised table schema; fixed-user-ID role assignment is no longer invoked by the default DatabaseSeeder.
- No database reset or runtime data operation was executed.
- No changes were made to `main`.
