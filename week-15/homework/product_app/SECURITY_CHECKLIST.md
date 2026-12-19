# Security Checklist — Product Management System (Week 14)

Author: Dam Trung Kien (`24070558`)

## 1. CSRF Protection
- [x] Token generated per session (`bin2hex(random_bytes(32))`) — `app/core/Csrf.php`
- [x] Token embedded in all POST forms (login, register, logout, profile, change-password, category create/edit/delete, product create/edit/delete) — `app/views/**/*.php`
- [x] Token validated centrally on all POST requests using `hash_equals()` — `app/core/Router.php` (returns HTTP `403 Forbidden` on failure)
- [x] Token regenerated after login and logout — `app/controllers/AuthController.php`

## 2. XSS Prevention
- [x] All dynamic output escaped with `htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8')` via `e()` — `app/core/helpers.php`
- [x] Audited view files:
  - `app/views/layout.php`
  - `app/views/errors/404.php`
  - `app/views/auth/login.php`, `register.php`
  - `app/views/user/profile.php`, `change-password.php`
  - `app/views/categories/index.php`, `create.php`, `edit.php`, `delete.php`
  - `app/views/products/index.php`, `create.php`, `edit.php`, `show.php`, `delete.php`

## 3. SQL Injection Prevention
- [x] All database queries use PDO prepared statements with bound parameters
- [x] `PDO::ATTR_EMULATE_PREPARES` disabled (`false`) — `app/core/Database.php`
- [x] Audited models: `app/models/UserModel.php`, `app/models/CategoryModel.php`, `app/models/ProductModel.php`

## 4. Security Headers (`app/core/Security.php`, sent via `Router::dispatch()`)
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net; img-src 'self' data:`

## 5. Rate Limiting (`app/core/RateLimiter.php` + `AuthController::login()`)
- [x] Maximum 5 failed login attempts per IP address within a 15-minute window
- [x] Lockout message displayed with remaining wait minutes (HTTP `429`)
- [x] Attempt counter cleared automatically on successful login
- [x] Storage directory protected with `storage/.htaccess` (`Deny from all`)

## 6. File Upload Security (`app/core/ImageUploader.php`)
- [x] Extension allowlist (`.jpg`, `.jpeg`, `.png`, `.gif`)
- [x] Real MIME type validation via `finfo_file()`
- [x] Image integrity check via `getimagesize()`
- [x] File size limit (max 2 MB)
- [x] Randomized filenames (`bin2hex(random_bytes(16))`) preventing path traversal
- [x] Upload directory protected against script execution (`public/uploads/.htaccess`)

## 7. Authentication Security (`app/core/Auth.php`, `app/models/UserModel.php`)
- [x] `password_hash($password, PASSWORD_DEFAULT)` and `password_verify()`
- [x] `session_regenerate_id(true)` on login
- [x] Remember-Me tokens stored hashed (SHA-256) in `users.remember_token`, compared with `hash_equals()`, rotated on auto-login
- [x] Cookie flags: `httponly => true`, `samesite => 'Lax'`, `secure` when served over HTTPS

## 8. Additional Measures
- [x] Generic error messages avoid leaking database credentials or stack traces (errors logged via `error_log()`)
- [x] Database credentials isolated in `config/database.php` (overridable via environment variables)
- [x] `app/`, `config/`, `sql/`, and `storage/` protected with `.htaccess` (`Deny from all`)
