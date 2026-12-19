# Week 06 — Exercise 06: Database Design

## Task
Design and implement three normalized InnoDB schemas: a Blog platform (`blog_db`, Exercise A), an E-commerce store (`ecommerce_db`, Exercise B), and a 3NF normalization refactoring of `raw_student_courses` (`normalization_db`, Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `session06_exercise.sql` | Creates `blog_db`, `ecommerce_db`, and `normalization_db` with sample data and 3NF reconstruction JOIN |

## How to run
1. Start **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin → **SQL** or **Import** tab → run `session06_exercise.sql`.

## What I built
- **Exercise A (`blog_db`):** `blog_users`, `categories`, `posts`, `comments`, `tags`, and `post_tags` with composite PK `(post_id, tag_id)` and explicit `ON DELETE` rules.
- **Exercise B (`ecommerce_db`):** `customers` (unique indexed email), `categories` (self-referencing nullable `parent_id`), `products` (`DECIMAL(10,2)`), `orders` (indexed `customer_id`, `status`), and `order_items` (historical `unit_price`, composite index `(order_id, product_id)`).
- **Exercise C (`normalization_db`):** Documented 1NF/2NF/3NF analysis, split into `students`, `instructors`, `courses`, and `enrollments`, populated the exact 5 original rows, and verified with a JOIN query.

## What I learned
- How self-referencing foreign keys support hierarchical sub-categories without fixed depth limits.
- Why storing historical `unit_price` on `order_items` is essential for accurate invoicing.
- How composite primary keys prevent duplicate pairs in M:N junction tables.

## Problems and how I solved them
- **Preserving original row fidelity during normalization:** Wrote a final multi-table JOIN at the bottom of Exercise C that reproduces all 5 denormalized rows exactly.

## Demo video
<Add YouTube link — `INS3064 | W06 | Exercise | Database Design | 24070558`>
