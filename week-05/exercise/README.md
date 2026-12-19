# Week 05 — Exercise 05: Introduction to SQL

## Task
Practice basic CRUD operations (Exercise A), advanced filtering/sorting/aggregation queries (Exercise B), and analytical reporting queries with `CASE`, session variables, and calculated columns (Exercise C bonus) on `shop_db`.

## Files
| File | Purpose |
|---|---|
| `session05_exercise.sql` | Self-contained SQL script recreating `shop_db` and running Exercises A, B, and C |

## How to run
1. Start **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) → **SQL** tab → run `session05_exercise.sql`.

## What I built
- Self-contained `shop_db` setup (`categories` + `products`).
- Exercise A: inserted 10 products, filtered with `>`, `BETWEEN`, `LIKE '%Pro%'`, and `IN (1, 4)`, updated `iPhone 15`, deleted inactive products, and selected the final list.
- Exercise B: `ORDER BY ... DESC`, `LIMIT 5`, `LIMIT 3 OFFSET 3`, partial `LIKE` search, `COUNT()` with `GROUP BY`, `AVG/MIN/MAX`, `SUM(price * stock_qty)`, and `HAVING`.
- Exercise C (bonus): 6 business reports including inventory value, `CASE` stock status labels, category ranking with session variables, price-range distribution, admin dashboard summary, and top 3 products by inventory value.

## What I learned
- How `ORDER BY` combined with `LIMIT` and `OFFSET` implements clean page-by-page retrieval.
- How `CASE` expressions turn raw numeric values into readable dashboard labels right inside SQL.
- Why `HAVING` is required when filtering on aggregate results like `COUNT(*)` or `AVG(price)`.

## Problems and how I solved them
- **Making Exercise 05 runnable standalone:** Recreated `shop_db` with `DROP DATABASE IF EXISTS` at the top so the script works even if Week 04 was not imported beforehand.

## Demo video
<Add YouTube link — `INS3064 | W05 | Exercise | Introduction to SQL | 24070558`>
