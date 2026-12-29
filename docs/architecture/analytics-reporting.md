# Analytics reporting definitions

The administrator analytics report uses persisted order and payment records. It does not derive business metrics from current menu prices or sample data.

## Date boundaries

- The default report covers the most recent 30 calendar days, including today.
- Custom reports use inclusive start and end dates.
- The comparison window is the immediately preceding period with the same number of calendar days.

## Metric definitions

- **Orders placed:** orders whose `created_at` falls inside the selected period.
- **Completed orders:** orders from that placed-order cohort whose current operational status is `completed`.
- **Cancelled orders / cancellation rate:** cancelled orders from that same placed-order cohort divided by all orders placed in the period.
- **Cash revenue collected:** payment amounts whose `collected_at` falls inside the selected period. Payment is the source of truth because an order is only completed after full cash collection.
- **Average paid order value:** cash revenue collected divided by the number of payment records collected in the period.
- **Daily revenue:** cash payment amounts grouped by collection calendar date, including zero-value days.
- **Orders by type/status:** orders placed during the selected period, grouped by their current type/status.
- **Best-selling dishes:** quantities and line totals from item snapshots belonging to completed orders with a payment collected in the selected period. Snapshot fields are used so later catalog edits cannot rewrite historical sales.

## Interpretation

Order activity is grouped by order creation date, while revenue is grouped by cash collection date. These are intentionally different business dates and are labelled in the dashboard. The report does not count unpaid orders as revenue and does not infer revenue from order totals.
