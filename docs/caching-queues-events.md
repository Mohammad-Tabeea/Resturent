# Caching, queues, and order events

## Storefront cache

The public menu and category pages cache their paginated product data for five minutes and category navigation for ten minutes. Cache keys include a catalog version. Food, category, and offer changes increment that version, so the next storefront request reads fresh data without scanning cache keys.

The default cache store remains Laravel's file store. A Redis store can be selected later through environment configuration without changing application code.

## Queue worker

The application uses Laravel's database queue by default. The `jobs` table is created by the migration in this change, and failed jobs use the existing `failed_jobs` table.

After pulling the changes, run the normal non-destructive migration command:

```bash
php artisan migrate
```

Set the following in the local `.env` file:

```dotenv
QUEUE_CONNECTION=database
CACHE_DRIVER=file
```

Run a worker in a separate terminal while developing:

```bash
php artisan queue:work --tries=3 --backoff=10
```

In production, run the worker under a process manager such as Supervisor and restart it after deployments with `php artisan queue:restart`.

## Events and listeners

- `OrderPlaced` is dispatched only after the order transaction commits.
- `OrderStatusChanged` is dispatched after a committed status transition, cash completion, or cancellation.
- Queued listeners send customer email updates for order placement and meaningful progress milestones.
- Listeners retry transient failures up to three attempts with backoff.

Payment collection, order state changes, reservation handling, and table assignment remain synchronous and transactional. Only customer notifications are queued, so background processing cannot delay or partially apply a financial or operational state change.
