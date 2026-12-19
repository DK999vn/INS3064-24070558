# Week 10 — Homework 10: Contact Manager (PDO CRUD)

## Task
Build a Contact Manager web application using PHP and MySQL (PDO) with full Create, Read, Update, and Delete functionality, search by name or email, sortable table columns, unique email validation, sticky forms, flash messages, and POST-confirmed deletion.

## Files
| File | Purpose |
|---|---|
| `contact_manager/setup.sql` | Creates `contact_manager` database, `contacts` table, and 8 sample contacts |
| `contact_manager/config.php` | PDO connection constants, `$pdo` instance, session, flash, and escaping helpers |
| `contact_manager/includes/header.php` | Shared HTML header, navigation, and flash message banner |
| `contact_manager/includes/footer.php` | Shared HTML footer |
| `contact_manager/index.php` | Contact list with total count, search bar, and allowlisted column sorting |
| `contact_manager/add.php` | Add contact form with server-side validation and unique email check |
| `contact_manager/edit.php` | Edit existing contact with pre-filled sticky form and not-found guard |
| `contact_manager/delete.php` | GET confirmation page and POST deletion handler |
| `contact_manager/style.css` | Clean responsive stylesheet |

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `contact_manager/setup.sql` in phpMyAdmin (or let the app load once after importing).
3. Open `http://localhost/INS3064-24070558/week-10/homework/contact_manager/`

## What I built
- Full CRUD powered exclusively by PDO prepared statements with `PDO::ATTR_EMULATE_PREPARES => false`.
- Search bar filtering by `name` or `email` using bound `LIKE` parameters.
- Sortable headers (`Name`, `Email`, `Phone`, `Group`, `Created At`) validated strictly against an allowlist to prevent SQL injection.
- Responsive layout with shared `includes/header.php` and `includes/footer.php`.

## What I learned
- Validating dynamic `ORDER BY` column names and directions with an explicit allowlist is mandatory because SQL placeholders cannot bind identifiers.
- Checking email uniqueness while excluding `id <> :id` lets users update their own contact record without triggering a false duplicate error.

## Problems and how I solved them
- **Preventing accidental deletions:** `delete.php` displays a confirmation screen on `GET` and only deletes on `POST`.

## Demo video
<Add YouTube link — `INS3064 | W10 | Homework 10 | Contact Manager PDO | 24070558`>
