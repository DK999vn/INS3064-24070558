# Week 09 — Homework 09: Robust PHP Calculator

## Task
Build a single-file Robust Calculator (`calculator.php`) that supports `+`, `-`, `*`, `/`, `%`, and `**`, handles every invalid case with custom exception classes (`InvalidInputException`, `InvalidOperatorException`, `DivisionByZeroException`, plus `OverflowException`), logs all caught errors to `calculator_errors.log`, and keeps session-based calculation history.

## Files
| File | Purpose |
|---|---|
| `calculator.php` | Complete single-file calculator with custom exceptions, logging, sticky form, and session history |
| `.htaccess` | Blocks direct web access to `*.log` files |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open `http://localhost/INS3064-24070558/week-09/homework/calculator.php`

## What I built
- Three custom exception classes: `InvalidInputException`, `InvalidOperatorException`, `DivisionByZeroException` plus overflow checking (`is_infinite()` / `is_nan()`).
- Append-only file logging to `calculator_errors.log` matching the exact format `[YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: user_ip`.
- Division results formatted to 4 decimal places; integer operations displayed cleanly.
- Session-based calculation history (`$_SESSION['calc_history']`) ordered newest first with a "Clear History" button.

## What I learned
- Separating math validation into ordered checks prevents PHP warnings such as `DivisionByZeroError` or `INF` outputs from reaching the browser.
- Using `__DIR__ . '/calculator_errors.log'` guarantees log writes land beside the script regardless of working directory.

## Problems and how I solved them
- **Testing invalid operators cleanly in the browser:** Added an explicit server-side allowlist check so tampered POST requests (e.g., `operator=&`) throw `InvalidOperatorException` and get logged properly.

## Demo video
<Add YouTube link — `INS3064 | W09 | Homework 09 | Robust Calculator | 24070558`>
