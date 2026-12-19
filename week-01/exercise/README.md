# Week 01 — Exercise 01: Introduction to PHP

## Task
Practice basic PHP syntax (`echo`, `print`, comments), embed PHP variables and a `foreach` loop inside an HTML5 page, and display a time-based greeting using `date("G")` and `if/elseif/else`.

## Files
| File | Purpose |
|---|---|
| `hello.php` | Exercise A: demonstrates `echo`, `print`, single-line and multi-line comments |
| `personal.php` | Exercise B: HTML5 page displaying name, age, hobbies list, and current date/time |
| `greeting.php` | Exercise C (bonus): time-based greeting with dynamic background color by hour |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open:
   - `http://localhost/INS3064-24070558/week-01/exercise/hello.php`
   - `http://localhost/INS3064-24070558/week-01/exercise/personal.php`
   - `http://localhost/INS3064-24070558/week-01/exercise/greeting.php`

## What I built
- `hello.php` with a multi-line file header comment and single-line comments above `echo` and `print`.
- `personal.php` using embedded CSS, PHP variables (`$name`, `$age`, `$hobbies`), a `foreach` loop rendering `<ul>/<li>`, and `date()`.
- `greeting.php` reading the 24-hour clock via `date("G")`, matching all four time periods, and switching the background palette automatically.

## What I learned
- The difference between `echo` and `print` statements in PHP.
- How to embed PHP blocks inside HTML5 markup while escaping dynamic values with `htmlspecialchars()`.
- How `date("G")` returns hours `0` through `23` without leading zeros for numeric comparisons.

## Problems and how I solved them
- **Server timezone mismatch:** I explicitly set `date_default_timezone_set('Asia/Ho_Chi_Minh')` in `personal.php` and `greeting.php` so displayed times match local Vietnam time.

## Demo video
<Add YouTube link — `INS3064 | W01 | Exercise | Introduction to PHP | 24070558`>
