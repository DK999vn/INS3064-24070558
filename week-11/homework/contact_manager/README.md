# Contact Manager — OOP & MVC Edition (Week 11)

## Architecture

```text
HTTP Request (?route=/...)
        │
        ▼
  public/index.php   (front controller + spl_autoload_register)
        │
        ▼
  App\Core\Router    (dispatches GET / POST routes)
        │
        ▼
  App\Controllers\ContactController
   ├── calls ──▶ App\Models\ContactModel (extends abstract Model)
   │                   │
   │                   ▼
   │            App\Core\Database (Singleton PDO)
   │                   │
   │                   ▼
   │            MySQL / MariaDB (contact_manager.contacts)
   └── renders ─▶ app/views/layout.php + app/views/contacts/*.php
```

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `setup.sql` in phpMyAdmin (if not already imported in Week 10).
3. Open `http://localhost/INS3064-24070558/week-11/homework/contact_manager/public/`
   (or `.../contact_manager/` which forwards cleanly to `public/`).

## Routes
| Method | Route | Action |
|---|---|---|
| GET | `/` | List contacts with search and allowlisted sorting |
| GET | `/create` | Display create form |
| POST | `/store` | Validate and insert a new contact |
| GET | `/edit?id=X` | Display edit form |
| POST | `/update` | Validate and update an existing contact |
| GET | `/delete?id=X` | Display delete confirmation page |
| POST | `/delete` | Delete contact and redirect with flash message |

## Demo video
<Add YouTube link — `INS3064 | W11 | Homework 11 | Contact Manager MVC | 24070558`>
