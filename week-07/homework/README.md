# Week 07 — Homework 07: 10 Advanced Bookstore Queries

## Task
Write 10 advanced SQL queries (`bookstore_queries.sql`) against the `bookstore_db` schema from Homework 06, covering multi-table JOINs, aggregates, scalar and tie-safe subqueries, `HAVING`, a summary `VIEW`, and a full 12-month revenue report including zero-revenue months.

## Files
| File | Purpose |
|---|---|
| `bookstore_queries.sql` | 10 numbered queries with plain-English comments and verified expected-output tables |

## How to run
1. Import `week-06/homework/bookstore_db.sql` first so `bookstore_db` exists with sample data.
2. Open phpMyAdmin → select `bookstore_db` → **SQL** tab → run `bookstore_queries.sql`.

## What I built
- Queries 1–3: M:N books with authors, detailed order lines (`order_date DESC`), and books with publisher + categories (4-table JOIN).
- Queries 4–5: sales by book (`total_revenue DESC`) and customer order summary (`LEFT JOIN` showing zero-order customer with `COALESCE`).
- Queries 6–7: books priced above average (scalar subquery) and best-selling author using a tie-safe subquery (no `LIMIT`).
- Query 8: prolific reviewers (`rating >= 3`, `HAVING COUNT(*) > 2`).
- Query 9: `v_book_sales_summary` view joining pre-aggregated sales and review subqueries to eliminate fan-out duplication.
- Query 10: monthly revenue report for `YEAR(CURDATE())` using a 12-month `UNION ALL` calendar `LEFT JOIN`ed to orders.

## What I learned
- Joining `order_items` and `reviews` directly onto `books` multiplies rows; aggregating each side in a derived table inside `v_book_sales_summary` produces exact counts and revenues.
- Replacing `LIMIT 1` with `HAVING total_qty = (SELECT MAX(...))` handles tied leaders fairly.

## Problems and how I solved them
- **Zero-revenue months in Query 10:** Built an inline 12-row `months` table using `UNION ALL` and `LEFT JOIN`ed orders filtered by `YEAR(order_date) = YEAR(CURDATE())`.

## Demo video
<Add YouTube link — `INS3064 | W07 | Homework 07 | Bookstore Queries | 24070558`>
