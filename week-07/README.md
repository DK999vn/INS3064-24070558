# Week 07 — Advanced SQL

## Overview
This week covers advanced relational querying: multi-table `INNER JOIN` and `LEFT JOIN` patterns, anti-joins (`IS NULL`), subqueries, relational division (`DOUBLE NOT EXISTS`), window functions (`LAG()`), `GROUP BY` / `HAVING`, database views (`CREATE VIEW`), and generating complete monthly reporting series.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 07 — JOINs, Reporting & Complex Queries | [exercise/](exercise/) | <Add YouTube link> |
| Homework 07 — 10 Advanced Bookstore Queries | [homework/](homework/) | <Add YouTube link> |

## Key Takeaways
1. Always aggregate separate one-to-many child tables (such as sales and reviews) inside derived tables before joining them together to avoid fan-out row duplication.
2. `LEFT JOIN ... IS NULL` and `NOT EXISTS` accurately detect missing relationships (unsold books, empty categories, inactive customers).
3. Using a 12-month calendar subquery with `LEFT JOIN` guarantees zero-revenue months still appear in annual reports.
