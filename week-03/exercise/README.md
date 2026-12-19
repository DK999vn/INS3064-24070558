# Week 03 — Exercise 03: Dynamic Websites and Forms

## Task
Build three interactive POST forms demonstrating server-side input validation, sticky fields, XSS escaping, arithmetic handling, and session-based login attempt limiting.

## Files
| File | Purpose |
|---|---|
| `contact.php` | Exercise A: validated contact form (name, email, 10–11 digit phone, message) |
| `calculator.php` | Exercise B: arithmetic calculator form with operation dropdown and zero-division guard |
| `login.php` | Exercise C (bonus): session-backed login form locking out after 3 failed attempts |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open:
   - `http://localhost/INS3064-24070558/week-03/exercise/contact.php`
   - `http://localhost/INS3064-24070558/week-03/exercise/calculator.php`
   - `http://localhost/INS3064-24070558/week-03/exercise/login.php`

## What I built
- `contact.php` using `filter_var(..., FILTER_VALIDATE_EMAIL)`, `preg_match('/^\d{10,11}$/')`, green success summary, red error list, and sticky escaped values.
- `calculator.php` validating `is_numeric()` for both operands, guarding against division by zero, keeping the selected operation after submit, and formatting output as an equation.
- `login.php` tracking `$_SESSION['attempts']`, disabling form fields once locked at 3 failed attempts, resetting on valid login (`admin` / `123456`), and providing a "Reset Attempts" link.

## What I learned
- How `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` prevents reflected XSS inside form inputs and summary boxes.
- How PHP sessions persist counters like failed login attempts across page reloads.
- Why using `POST-Redirect-GET` or explicit reset links keeps form states predictable.

## Problems and how I solved them
- **Float zero comparison in calculator:** Cast the second operand to `(float)` and compared `abs($num2) == 0.0` so inputs like `"0.00"` are also blocked on division.

## Demo video
<Add YouTube link — `INS3064 | W03 | Exercise | Dynamic Websites and Forms | 24070558`>
