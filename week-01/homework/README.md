# Week 01 — Homework 01: Personal Portfolio

## Task
Create a single, self-contained PHP portfolio page (`portfolio.php`) styled with embedded CSS that stores all personal data in PHP variables, demonstrates string concatenation and variable interpolation, and outputs a dynamic `date('d M Y, H:i')` timestamp.

## Files
| File | Purpose |
|---|---|
| `portfolio.php` | Self-contained HTML5 personal portfolio with embedded PHP and CSS |

## How to run
1. Start **Apache** in the XAMPP Control Panel.
2. Open `http://localhost/INS3064-24070558/week-01/homework/portfolio.php`
   (or run `php -S localhost:8000` inside `week-01/homework/`).

## What I built
- Semantic HTML5 layout (`<header>`, `<main>`, `<section>`, `<footer>`) with card-style sections and no external CSS frameworks.
- Header displaying profile photo placeholder (inline SVG monogram), full name, student ID (`24070558`), and a concise bio.
- Education history (2 entries), 6 technical skills with proficiency labels and visual progress bars, and 4 hobbies/interests.
- Both string concatenation (`.`) and variable interpolation (`"{$var}"`) used to assemble headings, greetings, and footer metadata.
- Dynamic footer timestamp generated on every request with `date('d M Y, H:i')`.

## What I learned
- Organizing page data in associative and indexed arrays at the top of a script keeps HTML templates clean.
- Combining CSS custom properties and semantic HTML produces a responsive, readable page without external frameworks.
- Escaping values with `htmlspecialchars()` protects HTML output even for static variables.

## Problems and how I solved them
- **Keeping layout clean on mobile screens:** Added a responsive CSS Grid for the skills section and flexible header alignment using a `@media (max-width: 640px)` rule.

## Demo video
<Add YouTube link — `INS3064 | W01 | Homework 01 | Portfolio | 24070558`>
