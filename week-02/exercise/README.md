# Week 02 — Exercise 02: Programming with PHP

## Task
Practice variables, arithmetic operators, conditional branching, nested `for` loops, and custom functions through three standalone PHP scripts: BMI Calculator, Multiplication Table (2–9), and Prime Numbers (1–100).

## Files
| File | Purpose |
|---|---|
| `bmi.php` | Exercise A: calculates BMI, classifies WHO categories, includes 4 test cases (bonus) |
| `multiplication.php` | Exercise B: generates a 2–9 multiplication table with bonus cell highlighting |
| `primes.php` | Exercise C (bonus): reusable `isPrime()` function, 5-column grid of primes 1–100, twin primes highlighted |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open:
   - `http://localhost/INS3064-24070558/week-02/exercise/bmi.php`
   - `http://localhost/INS3064-24070558/week-02/exercise/multiplication.php`
   - `http://localhost/INS3064-24070558/week-02/exercise/primes.php`

## What I built
- `bmi.php` with `calculateBmi()` and `classifyBmi()`, primary example plus a bonus comparison table covering Underweight, Normal weight, Overweight, and Obese.
- `multiplication.php` using nested `for` loops (`$row = 1..10`, `$col = 2..$max`), alternating row colors, and bonus badges highlighting multiples of 10 and perfect squares.
- `primes.php` implementing `isPrime(int $n)` checking divisors up to `sqrt($n)`, listing all 25 primes from 1 to 100 in a 5-column CSS Grid, and highlighting twin primes in red.

## What I learned
- Checking divisors only up to `sqrt($n)` keeps primality checks fast and avoids redundant iterations.
- Combining CSS Grid with PHP loops cleanly arranges tabular output without fragile manual `<tr>` counters.
- Careful ordering of `if/elseif/else` boundary comparisons guarantees every numeric range falls into exactly one category.

## Problems and how I solved them
- **Boundary gap between 24.9 and 25.0 BMI values:** Using `< 18.5`, `< 25.0`, `< 30.0`, and `else` instead of `<= 24.9` ensures rounded decimals like `24.95` are classified properly without falling through.

## Demo video
<Add YouTube link — `INS3064 | W02 | Exercise | Programming with PHP | 24070558`>
