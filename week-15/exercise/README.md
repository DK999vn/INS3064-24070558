# Week 15 — Exercise 15: jQuery and AJAX

## Task
Build interactive jQuery UI widgets (accordion, tabs, modal — Exercise A), an AJAX-powered product list backed by a JSON PHP API (Exercise B), and a 300 ms debounced live search with `<mark>` match highlighting (Exercise C bonus).

## Files
| Folder / File | Purpose |
|---|---|
| `jquery_ui/index.html`, `style.css` | Exercise A: Accordion (4 sections), Tabs (3 tabs), and Modal popup |
| `ajax_app/config.php` | Auto-creates `ajax_app_db` and seeds 6 sample products |
| `ajax_app/api.php` | JSON endpoint handling `list` (GET), `add` (POST), and `delete` (POST) |
| `ajax_app/search.php` | JSON live search endpoint (`?q=`) using prepared `LIKE` |
| `ajax_app/index.html`, `style.css` | Exercises B & C: dynamic AJAX CRUD, event delegation, loading state, debounced live search |

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Open:
   - `http://localhost/INS3064-24070558/week-15/exercise/jquery_ui/index.html`
   - `http://localhost/INS3064-24070558/week-15/exercise/ajax_app/index.html`

## Demo video
<Add YouTube link — `INS3064 | W15 | Exercise | jQuery and AJAX | 24070558`>
