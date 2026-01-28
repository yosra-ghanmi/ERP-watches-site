## Access Admin Panel
- Visit `http://127.0.0.1:8000/admin` and log in with `admin@example.com` / `password123`.
- If assets look broken, run Filament assets setup and clear caches.

## Product Management
- Keep ProductResource form with `name`, `sku`, `price`, `stock_quantity`.
- Add validation: unique `sku`, numeric `price`/`stock_quantity`, `stock_quantity >= 0`.
- Show columns `name`, `sku`, `price`, `stock_quantity`; enable search/sort.

## Sale Creation (Repeater)
- Use a Repeater bound to `saleItems` with fields: `product_id`, `quantity`, `unit_price`.
- Populate `unit_price` automatically from selected product; show current stock in the item row.
- Compute line total (`quantity × unit_price`) and display a grand total summary.

## Automatic Total & Stock Updates
- On create:
  - Calculate `total_amount` as the sum of line totals.
  - Wrap in a DB transaction.
  - Validate stock availability (`quantity <= product.stock_quantity`).
  - Reduce each product’s `stock_quantity` accordingly.
- On edit:
  - Recalculate differences between previous and new sale items and adjust stock deltas.
- On delete:
  - Restore stock by adding back the sale items’ quantities.

## UX Improvements
- Replace manual `options(Product::all…)` with a relationship select that preloads and searches products.
- Add a table view for Sales with columns: `id`, `sale_date`, `total_amount`.
- Add view page to list sale items with product name, quantity, unit price.

## Data Integrity & Testing
- Add form validations (min 1 item, quantities positive, prevent overselling).
- Create feature tests for sales creation/edit/delete and stock adjustments.

## Optional Enhancements
- Add simple reports: total sales by day/month, low-stock product filter.
- Add export (CSV) for products and sales.

If you approve, I will implement:
1) Total calculation + transactional stock adjustments on create/edit/delete.
2) Stock availability validation and user-friendly error messages.
3) Relationship selects and UI totals in the Sale form.
4) Minor Product/Sale tables polish and seed sample data.