# Product Management System — Authentication Edition (Week 13)

## New Features
- User registration (`username`, `email`, `password` ≥ 8 chars, confirm) with `password_hash(..., PASSWORD_DEFAULT)`.
- Login using either **username or email**, verified via `password_verify()`.
- `session_regenerate_id(true)` on every login to prevent session fixation.
- **Remember Me** cookie (`httponly`, `samesite=Lax`, `secure` over HTTPS) with SHA-256 token stored in `users.remember_token` and rotated on auto-login.
- Protected product, category, and user routes redirect guests to `/login`; authenticated users visiting `/login` or `/register` redirect to `/products`.
- User profile page (update email) and change password page (verifies current password).

## Demo Account
- Username: `demo` (or email `demo@example.com`)
- Password: `Demo@12345`

## Setup
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin (drops/recreates `product_app` with `users`, `categories`, and `products`).
3. Open `http://localhost/INS3064-24070558/week-13/homework/product_app/public/`

## Demo video
<Add YouTube link — `INS3064 | W13 | Homework 13 | Product App Authentication | 24070558`>
