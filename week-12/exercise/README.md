# Week 12 — Exercise 12: Product Manager (CRUD, Upload & Dashboard)

## Task
Build a complete Product Manager application (`product_manager/`) implementing category-linked CRUD with PRG flash messages (Exercise A), secure MIME-validated image uploads (Exercise B), and an aggregate inventory dashboard (Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `product_manager/config.php` | PDO bootstrap (auto-creates `product_manager_db`, tables, seed data) and image upload helper |
| `product_manager/index.php` | Product listing (`JOIN` with categories), thumbnails, and flash messages |
| `product_manager/create.php` | Create product form with `multipart/form-data` image upload and PRG |
| `product_manager/edit.php` | Edit product form with current preview and old-image replacement cleanup |
| `product_manager/delete.php` | GET confirmation and POST deletion removing old uploaded images |
| `product_manager/dashboard.php` | Inventory statistics (`COUNT`, `SUM`, `AVG`, `GROUP BY`, low-stock alert, max price) |
| `product_manager/style.css` | Shared responsive stylesheet |

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Open `http://localhost/INS3064-24070558/week-12/exercise/product_manager/`

## Demo video
<Add YouTube link — `INS3064 | W12 | Exercise | Product Manager CRUD and Upload | 24070558`>
