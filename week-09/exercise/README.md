# Week 09 — Exercise 09: Error Handling and Debugging

## Task
Practice `try-catch-finally` error handling (Exercise A), custom exception classes (`ValidationException` and `DatabaseException`, Exercise B), and a reusable file-based `ErrorLogger` class (Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `safe_form.php` | Exercise A: registration form wrapped in `try-catch-finally` |
| `custom_exceptions.php` | Exercise B: `ValidationException`, `DatabaseException`, and `UserRegistrationController` |
| `error_logger.php` | Exercise C (bonus): `ErrorLogger` class logging to `logs/app.log` with color-coded display |
| `logs/.htaccess` | Denies direct web access to log files |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open:
   - `http://localhost/INS3064-24070558/week-09/exercise/safe_form.php`
   - `http://localhost/INS3064-24070558/week-09/exercise/custom_exceptions.php`
   - `http://localhost/INS3064-24070558/week-09/exercise/error_logger.php`

## What I built
- `safe_form.php` testing empty fields, invalid email, short password, mismatched passwords, duplicate `"admin"`, and simulated DB failure for `"error_*"`, always appending `"Processing attempt completed"` in `finally`.
- `custom_exceptions.php` defining `ValidationException::getErrors()` and `DatabaseException::getQuery()` caught in separate blocks by `UserRegistrationController`.
- `error_logger.php` implementing `ErrorLogger` (`info()`, `warning()`, `error()`, `getRecentLogs()`) and rendering the last 5 color-coded entries.

## What I learned
- Catching specific exception subclasses before the generic `Exception` fallback ensures each failure gets tailored feedback.
- Checking `is_dir()` and calling `mkdir(..., 0755, true)` prevents logger crashes on fresh deployments.

## Problems and how I solved them
- **Protecting log files under Apache:** Placed a `.htaccess` rule inside `logs/` denying direct HTTP access to `app.log`.

## Demo video
<Add YouTube link — `INS3064 | W09 | Exercise | Error Handling and Debugging | 24070558`>
