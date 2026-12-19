# Week 05 — Homework 05: 10 University SQL Queries

## Task
Write 10 commented SQL queries (`university_queries.sql`) against the `university_db` schema created in Homework 04, covering `SELECT`, `WHERE`, `AND`/`OR`, `ORDER BY`, `LIMIT`, `LIKE`, aggregates, `GROUP BY`/`HAVING`, two-table `JOIN`, and multi-table `JOIN`, each with a verified expected-output block.

## Files
| File | Purpose |
|---|---|
| `university_queries.sql` | 10 SQL queries with description headers and verified expected-output tables |

## How to run
1. Import `week-04/homework/university_db.sql` first so `university_db` exists with sample data.
2. Open phpMyAdmin → select `university_db` → **SQL** tab → run `university_queries.sql`.

## What I built
- Queries 1–6: basic `SELECT`, `WHERE gpa > 3.00`, `WHERE` with `AND`/`OR`, `ORDER BY`, `LIMIT 3`, and `LIKE` pattern matching (`%Introduction%`, `Ng%`).
- Queries 7–8: aggregate `COUNT`/`SUM` per department and `GROUP BY` + `HAVING COUNT(*) > 2`.
- Queries 9–10: two-table `JOIN` (courses + instructors) and four-table `JOIN` (enrollments + students + courses + semesters).
- Meaningful column aliases and uppercase SQL keywords throughout.

## What I learned
- Formatting expected output directly from live query runs ensures documentation never drifts from seed data.
- `CONCAT()` and table aliases keep multi-table join results concise and easy to read.

## Problems and how I solved them
- **Ordering by student last name vs Vietnamese full name:** Stored `first_name` and `last_name` separately in Homework 04 so sorting by `last_name ASC, first_name ASC` works naturally.

## Demo video
<Add YouTube link — `INS3064 | W05 | Homework 05 | University Queries | 24070558`>
