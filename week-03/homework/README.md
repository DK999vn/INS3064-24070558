# Week 03 — Homework 03: Multi-page Registration & Survey Form

## Task
Build a three-page PHP application (`register.php`, `survey.php`, `summary.php`) that uses `$_POST`, server-side validation, sticky fields, session-based state, route guards, `htmlspecialchars()` escaping, and a "Start Over" reset flow.

## Files
| File | Purpose |
|---|---|
| `register.php` | Page 1: registration form with full server-side validation and inline errors |
| `survey.php` | Page 2: developer survey guarded by registration session data |
| `summary.php` | Page 3: summary page displaying collected data and "Start Over" button |
| `helpers.php` | Shared HTML escaping helper and form option lists |
| `style.css` | Shared responsive styling across all three pages |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open `http://localhost/INS3064-24070558/week-03/homework/register.php`
3. Complete the registration form, fill out the survey, view the summary, and test "Start Over".

## What I built
- Full server-side validation on `register.php` (name, email, password ≥ 6 chars, matching confirm password, age 10–100, gender radio), inline error messages next to each field, and sticky preservation for every non-password field.
- Guarded `survey.php` redirecting visitors back to `register.php` when registration session data is missing, validating favorite language, experience level, and at least one selected interest.
- Guarded `summary.php` showing a personalized `"Thank you, <name>!"` greeting, all escaped registration and survey answers (without displaying the raw password), and a "Start Over" button that destroys the session.

## What I learned
- Keeping all PHP validation and `header('Location: ...')` redirects before `<!DOCTYPE html>` prevents "headers already sent" errors.
- Guarding later steps in a multi-page flow ensures users cannot skip required forms by typing URLs directly.
- Never storing or rendering plaintext passwords in session summaries is an important baseline security habit.

## Problems and how I solved them
- **Preserving checkbox selections after validation errors:** Checked `in_array($option, $selectedInterests, true)` to re-check selected boxes whenever `survey.php` re-renders after an error.

## Demo video
<Add YouTube link — `INS3064 | W03 | Homework 03 | Registration and Survey | 24070558`>
