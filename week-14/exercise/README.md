# Week 14 — Exercise 14: Security Methods

## Task
Build a CSRF-, XSS-, and SQLi-resistant login/register flow (Exercise A), add a secure authenticated file uploader storing files inside a `.htaccess`-protected directory (Exercise B), and audit/remediate all 17 vulnerabilities in `vulnerable.php` (Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `secure_app/config.php` | Secure session setup, PDO (`ATTR_EMULATE_PREPARES => false`), CSRF helpers, `e()`, security headers |
| `secure_app/login.php`, `register.php`, `dashboard.php`, `logout.php` | Exercise A: CSRF-protected auth flow |
| `secure_app/uploads_form.php`, `uploads_handler.php`, `view_file.php` | Exercise B: authenticated secure file upload & serving |
| `secure_app/secure_uploads/.htaccess` | Blocks direct HTTP access to uploaded files (`Deny from all`) |
| `secure_app/vulnerable.php` | Exercise C: reference vulnerable starter code |
| `secure_app/security_audit.md` | Exercise C: full report of all 17 vulnerabilities and fixes |
| `secure_app/secure_version.php` | Exercise C: remediated secure implementation |

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Open `http://localhost/INS3064-24070558/week-14/exercise/secure_app/login.php`
   *(Auto-creates `secure_app_db` with `users` and `uploaded_files` tables.)*

## Demo video
<Add YouTube link — `INS3064 | W14 | Exercise | Security Methods | 24070558`>
