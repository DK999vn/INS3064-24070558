# Week 07 — Exercise 07: Advanced SQL

## Task
Practice `INNER JOIN`, `LEFT JOIN`, anti-joins, aggregate reporting with `GROUP BY`/`HAVING`, derived tables, month-over-month growth with `LAG()`, and relational division on the `shop_db` schema provided in the handbook.

## Files
| File | Purpose |
|---|---|
| `session07_exercise.sql` | Recreates the Week 07 `shop_db` dataset and solves Exercises A (6 queries), B (5 queries), and C (2 bonus queries) |

## How to run
1. Start **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin → **SQL** tab → run `session07_exercise.sql`.

## What I built
- Exact Week 07 `shop_db` setup and seed data (6 customers, 5 categories, 10 products, 10 orders, 16 order items).
- Exercise A: all 6 JOIN queries including `Toys` (empty category), `Giang Vo` (0 orders), and products never ordered.
- Exercise B: revenue by category, top 5 customers by spending, average order value per customer (derived table), monthly revenue (`DATE_FORMAT`), and `HAVING AVG(price) > 50`.
- Exercise C (bonus): month-over-month revenue growth via CTE + `LAG()` and customers who bought from all categories via double `NOT EXISTS` (explicitly documenting the cancelled-order policy).

## What I learned
- How derived tables let you compute per-order totals before averaging them per customer.
- How `LAG()` simplifies period-over-period comparisons cleanly across ordered months.
- Why relational division with double `NOT EXISTS` works even when categories have zero products.

## Problems and how I solved them
- **MariaDB compatibility for CTE + window function:** Verified `WITH monthly AS (...)` and `LAG(...) OVER (ORDER BY month)` are both supported in MariaDB 10.4 and MySQL 8.0+.

## Demo video
<Add YouTube link — `INS3064 | W07 | Exercise | Advanced SQL | 24070558`>
