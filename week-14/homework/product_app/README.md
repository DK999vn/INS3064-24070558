# Product Management System — Security Hardened Edition (Week 14)

## Security Additions Over Week 13
- **CSRF Protection (`app/core/Csrf.php`):** 64-hex random token per session embedded in every POST form and validated centrally inside `Router::dispatch()` via `hash_equals()` (returns HTTP `403` on missing/invalid token).
- **Security Headers (`app/core/Security.php`):** Sends `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, and `Content-Security-Policy` on every response.
- **Login Rate Limiting (`app/core/RateLimiter.php`):** File-based IP tracking in `storage/ratelimit/` blocking after 5 failed attempts per 15-minute window and clearing on successful login.
- **Hardened Uploads (`app/core/ImageUploader.php`):** Extension allowlist, `finfo_file()` MIME verification, 2 MB limit, `getimagesize()` check, random hex filenames, and `public/uploads/.htaccess` disabling script execution.
- **Checklist:** Full implementation mapping in [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md).

## Setup
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin (demo user: `demo` / `Demo@12345`).
3. Open `http://localhost/INS3064-24070558/week-14/homework/product_app/public/`

## Demo video
<Add YouTube link — `INS3064 | W14 | Homework 14 | Product App Security Hardening | 24070558`>
