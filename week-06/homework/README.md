# Week 06 — Homework 06: Online Bookstore ERD & Schema

## Task
Design a 3NF relational database for an Online Bookstore system, document the complete Entity-Relationship Diagram in `bookstore_erd.md`, and implement the idempotent SQL schema with realistic sample data in `bookstore_db.sql`.

## Files
| File | Purpose |
|---|---|
| `bookstore_erd.md` | Text-based Crow's Foot ERD, table/attribute specification, cardinalities, and 3NF justification |
| `bookstore_db.sql` | Complete idempotent 10-table SQL schema with constraints and sample data |

## How to run
1. Start **MySQL** in the XAMPP Control Panel.
2. Import or run `bookstore_db.sql` in phpMyAdmin (`http://localhost/phpmyadmin`).
3. Verify that all 10 tables exist and contain populated sample rows.

## What I built
- Full 3NF schema with 10 InnoDB tables: `publishers`, `authors`, `categories` (self-referencing `parent_id`), `books`, `book_authors`, `book_categories`, `customers`, `orders`, `order_items`, and `reviews`.
- Constraints covering PK, FK (`CASCADE` / `RESTRICT` / `SET NULL`), `UNIQUE` (`isbn`, `email`), `CHECK` (`price > 0`, `stock >= 0`, `quantity > 0`, `rating BETWEEN 1 AND 5`), and `DEFAULT` timestamps/statuses.
- Rich sample dataset designed for Homework 07 queries: 4 publishers, 7 authors, 6 categories, 10 books (multi-author & multi-category examples, plus an unsold book), 6 customers (1 with zero orders), 8 orders spread across 2026 (leaving zero-revenue months), 15 order items, and 14 reviews.

## What I learned
- Resolving both M:N relationships (`books ↔ authors` and `books ↔ categories`) cleanly with composite-key junction tables prevents duplicate entries and simplifies JOIN queries.
- Separating `publishers` and `customers` from `books` and `orders` eliminates transitive dependencies and update anomalies.

## Problems and how I solved them
- **Calculating order totals accurately:** Ensured every `orders.total_amount` matches the exact sum of `order_items.quantity * order_items.unit_price` for that order.

## Demo video
<Add YouTube link — `INS3064 | W06 | Homework 06 | Bookstore ERD and Schema | 24070558`>
