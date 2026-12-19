# Week 04 — Exercise 04: Introduction to MySQL

## Task
Write SQL DDL and sample `INSERT` statements for three databases: `student_management` (Exercise A), `shop_db` (Exercise B), and `library_db` (Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `session04_exercise.sql` | Idempotent SQL script covering Exercises A, B, and C with bonus sample data |

## How to run
1. Start **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`), go to the **Import** or **SQL** tab, and run `session04_exercise.sql`.
3. Alternatively run `mysql -u root < session04_exercise.sql` in a terminal.

## What I built
- **Exercise A (`student_management`):** `classes` and `students` tables with `AUTO_INCREMENT` primary keys, `UNIQUE` email, `ENUM('Male', 'Female', 'Other')` gender, `ON DELETE SET NULL` foreign key, `DESCRIBE` checks, and bonus seed data (2 classes, 5 students).
- **Exercise B (`shop_db`):** `categories` and `products` tables using `DECIMAL(10,2)`, `stock_qty DEFAULT 0`, `is_active TINYINT(1)`, `CHECK` constraints, `ON UPDATE CURRENT_TIMESTAMP`, and bonus seed data (4 categories, 8 products).
- **Exercise C (`library_db`):** `books`, `members`, and `borrowings` junction table using `ON DELETE RESTRICT` foreign keys, `status ENUM('borrowed', 'returned', 'overdue')`, nullable `return_date`, and bonus seed data (5 books, 3 members, 5 borrowings).

## What I learned
- How foreign key constraints enforce referential integrity between related tables.
- Choosing `DECIMAL(10,2)` for prices instead of `FLOAT` avoids binary rounding errors.
- Using `TINYINT(1)` for boolean flags and `ENUM` for fixed sets of statuses.

## Problems and how I solved them
- **Cross-version collation compatibility:** Used `utf8mb4_unicode_ci` instead of `utf8mb4_0900_ai_ci` so the script executes cleanly on both XAMPP MariaDB 10.4 and MySQL 8.0.

## Demo video
<Add YouTube link — `INS3064 | W04 | Exercise | Introduction to MySQL | 24070558`>
