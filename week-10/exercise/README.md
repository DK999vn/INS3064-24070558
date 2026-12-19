# Week 10 — Exercise 10: PHP with MySQL

## Task
Connect to `store_db` using PDO with exception mode and prepared statements (Exercise A), implement full CRUD routed by `?action=` (Exercise B), and add prepared-statement search plus 10-per-page pagination (Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Creates `store_db` and seeds 15 sample products |
| `connect_read.php` | Exercise A: PDO connection inside `try-catch` displaying sorted products |
| `session10_exercise.php` | Exercises B & C: full CRUD, search by name, and pagination (`PDO::PARAM_INT`) |

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Open:
   - `http://localhost/INS3064-24070558/week-10/exercise/connect_read.php`
   - `http://localhost/INS3064-24070558/week-10/exercise/session10_exercise.php`
   *(Both scripts automatically create and seed `store_db` if it does not exist yet; you may also import `setup.sql` manually.)*

## What I built
- `connect_read.php` with friendly database error handling, `number_format($price, 2)`, and `htmlspecialchars()` escaping.
- `session10_exercise.php` implementing `?action=list|add|edit|delete` (POST-only delete), server-side validation (`name` required, `price > 0`), prepared `LIKE` search, and 10-per-page pagination with `"Showing X–Y of Z products"`.

## What I learned
- Passing `PDO::PARAM_INT` to `bindValue()` is necessary for `LIMIT` and `OFFSET` when native prepared statements are enabled.
- Preserving the `q` query parameter inside pagination links keeps search filters active across pages.

## Problems and how I solved them
- **Auto-initialization for zero-friction demos:** Added a safe `CREATE DATABASE IF NOT EXISTS` bootstrap helper so the exercise runs cleanly right after XAMPP starts.

## Demo video
<Add YouTube link — `INS3064 | W10 | Exercise | PHP with MySQL | 24070558`>
