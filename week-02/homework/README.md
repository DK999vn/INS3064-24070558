# Week 02 — Homework 02: Student Grade Calculator

## Task
Build a single-file PHP Student Grade Calculator (`grade_calculator.php`) that processes an array of students and their numeric scores, computes average, highest, lowest, and letter grades using custom functions and control structures, sorts descending by average, and displays a color-coded HTML table handling key edge cases.

## Files
| File | Purpose |
|---|---|
| `grade_calculator.php` | Complete student grade calculator with custom functions, edge cases, sorting, and styled HTML table |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open `http://localhost/INS3064-24070558/week-02/homework/grade_calculator.php`

## What I built
- Associative array of 7 students, each with an indexed `scores` array covering:
  - Perfect `100` on all tests (`A`)
  - All `0`s (`F`)
  - A single `0` mixed with passing scores
  - Identical scores (`[75, 75, 75, 75]`)
  - Exact grade boundary (`90.0` → `A`, `80.0` → `B`, `60.0` → `D`)
- Custom functions: `calculateAverage()` (using a `for` loop and `round(..., 1)`), `findHighest()`, `findLowest()`, `assignGrade()` (using `if/elseif/else`), and `gradeBadgeClass()` (using `match`).
- Results sorted descending by average via `usort()` with tie-breaking by name.
- Clean HTML table with columns `Rank`, `Name`, `Scores`, `Average`, `Highest`, `Lowest`, `Grade` plus a class statistics summary bar.

## What I learned
- Separating data computation from HTML rendering makes tables easy to sort and inspect.
- Using `round($average, 1)` before `assignGrade()` ensures consistent behavior at exact boundaries like `90.0`.
- PHP's `match` expression produces concise, strict value-to-CSS-class mappings.

## Problems and how I solved them
- **Floating-point rounding at boundary values:** Rounded the average to 1 decimal place first and used `>= 90.0`, `>= 80.0`, `>= 70.0`, `>= 60.0` comparisons inside `assignGrade()`.

## Demo video
<Add YouTube link — `INS3064 | W02 | Homework 02 | Grade Calculator | 24070558`>
