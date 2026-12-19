# Product Management System — jQuery & AJAX Edition (Week 15)

## New Features Over Week 14
- **JSON API (`app/controllers/ApiController.php`):**
  - `GET /api/products` — supports `?search=`, `?category_id=`, and `?page=`
  - `POST /api/products` — creates a product (supports `FormData` image upload, returns HTTP `201`)
  - `DELETE /api/products/{id}` (or `POST` with `_method=DELETE`) — deletes a product and removes its image
  - `GET /api/categories` — returns all categories
  - Consistent response envelope: `{ "success": true, "data": ..., "message": ... }` or `{ "success": false, "errors": ..., "message": ... }`
- **jQuery AJAX Frontend (`public/js/app.js`):**
  - Uses `$.ajax()` (no `fetch()` API) with `$.ajaxSetup()` sending `X-CSRF-Token` and `X-Requested-With: XMLHttpRequest`.
  - Dynamic product list loading, 300 ms debounced live search combined with category filter.
  - Modal Add Product form using `FormData` (`processData: false, contentType: false`) with inline validation errors.
  - Delete button with confirmation and smooth `.fadeOut()` row removal.
  - Global loading spinner overlay and toast notifications with a Retry button on network/server failure.
  - Server-rendered product table remains as progressive enhancement when JavaScript is disabled.

## Setup
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin (demo account: `demo` / `Demo@12345`).
3. Open `http://localhost/INS3064-24070558/week-15/homework/product_app/public/`

## Demo video
<Add YouTube link — `INS3064 | W15 | Homework 15 | Product App AJAX | 24070558`>
