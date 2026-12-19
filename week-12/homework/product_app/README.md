# Product Management System (Week 12 — MVC)

## Features
- **Categories CRUD:** list (with product count), create, edit, delete (`ON DELETE SET NULL` preserves products safely).
- **Products CRUD:** list (responsive table/cards), view detail, create, edit, delete (POST-confirmed).
- **Image Upload:** JPEG, PNG, GIF up to 2 MB, validated by both file extension and `finfo_file()` MIME type, stored under random hex filenames in `public/uploads/`.
- **Search, Filter & Pagination:** 10 products per page, partial name `LIKE` search combined with category filter, preserved across pagination links.
- **UX:** POST-Redirect-GET with session flash messages and responsive layout.

## Setup
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin (creates `product_app` with 5 categories and 24 products).
3. Open `http://localhost/INS3064-24070558/week-12/homework/product_app/public/`

## Demo video
<Add YouTube link — `INS3064 | W12 | Homework 12 | Product Management System | 24070558`>
