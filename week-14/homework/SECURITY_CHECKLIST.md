# Security Checklist — Product Management System (Week 14)

Author: Dam Trung Kien (`24070558`)

See the identical checklist inside [product_app/SECURITY_CHECKLIST.md](product_app/SECURITY_CHECKLIST.md).

## 1. CSRF Protection
- [x] Token generated per session (`bin2hex(random_bytes(32))`) — `product_app/app/core/Csrf.php`
- [x] Token embedded in all POST forms — `product_app/app/views/**/*.php`
- [x] Token validated centrally on all POST requests using `hash_equals()` — `product_app/app/core/Router.php`
- [x] Token regenerated on login and logout — `product_app/app/controllers/AuthController.php`

## 2. XSS Prevention
- [x] All dynamic output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` via `e()`
- [x] All views under `product_app/app/views/` audited

## 3. SQL Injection Prevention
- [x] All queries use PDO prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`)
- [x] Models audited: `UserModel.php`, `CategoryModel.php`, `ProductModel.php`

## 4. Security Headers
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy`

## 5. Rate Limiting
- [x] Max 5 failed login attempts per IP per 15 minutes (`RateLimiter.php`)
- [x] Lockout message with remaining minutes (HTTP `429`)
- [x] Counter cleared on successful login

## 6. File Upload Security
- [x] Extension allowlist + `finfo_file()` MIME check + `getimagesize()` check + 2 MB cap
- [x] Randomized hex filenames + `public/uploads/.htaccess` blocking script execution

## 7. Authentication Security
- [x] `password_hash()` / `password_verify()`, `session_regenerate_id(true)`, hashed Remember-Me tokens rotated on use

## 8. Additional Measures
- [x] Generic error messages, credentials isolated in `config/database.php`, `.htaccess` protecting `app/`, `config/`, `sql/`, and `storage/`
