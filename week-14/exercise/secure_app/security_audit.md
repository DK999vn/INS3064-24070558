# Security Audit Report — `vulnerable.php`

Author: Dam Trung Kien (`24070558`)  
Course: INS3064 — Week 14 Exercise C

All 17 vulnerabilities identified in the starter `vulnerable.php` file have been documented below and fixed in `secure_version.php`.

| # | Vulnerability Type | Affected Lines | Impact / Exploit | Remediation in `secure_version.php` |
|---|---|---|---|---|
| 1 | CSRF / Missing Session Setup | Lines 1–6 | No `session_start()`, no CSRF token check on POST forms; attackers can forge requests. | Started secure session cookies in `config.php` and added `verifyCSRF()` with `hash_equals()`. |
| 2 | Information Disclosure (DB error) | Lines 6–9 | Prints raw database connection details to visitors. | Logged technical error with `error_log()` and returned a generic message. |
| 3 | SQL Injection (Search `SELECT`) | Lines 12–14 | Concatenated `$_GET['q']` directly into SQL; allows dumping tables via `UNION SELECT`. | Replaced with PDO prepared statement (`LIKE :q`). |
| 4 | XSS (Search output) | Lines 15–17 | Echoes `$query`, `username`, and `email` unescaped; allows reflected/stored JS execution. | Wrapped every dynamic value with `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`). |
| 5 | SQL Injection (Login query) | Lines 22–25 | Concatenated `$username` and `$password` into SQL; `' OR '1'='1` bypasses login. | Parameterized PDO lookup by `:username` only. |
| 6 | Insecure Password Handling | Lines 25–26 | Compares passwords as plaintext strings. | Used `password_verify()` against bcrypt/Argon2 hashes from `password_hash()`. |
| 7 | Session Fixation | Lines 27–28 | Reuses existing session ID after authentication. | Called `session_regenerate_id(true)` immediately on successful login. |
| 8 | Information Disclosure (User enum) | Lines 30–31 | Outputs `"Wrong password for user: X"`, confirming valid usernames. | Returned a generic `"Invalid username or password."` message. |
| 9 | SQL Injection (`UPDATE bio`) | Lines 36–39 | Directly concatenates `$bio` and `$userId` into SQL. | Used prepared `UPDATE` statement with authenticated `$_SESSION['user_id']`. |
| 10 | CSRF (Profile update) | Lines 36–40 | Any external site can silently rewrite the user's bio via POST. | Verified per-session CSRF token before updating. |
| 11 | XSS (Bio confirmation) | Line 40 | Echoes raw `$bio` back to the page. | Escaped output with `e($bio)`. |
| 12 | Unrestricted File Upload (MIME/Name) | Lines 44–46 | Trusts original filename and performs no MIME validation; allows `.php` web shells. | Validated extension + `finfo_file()` MIME type and replaced filename with `bin2hex(random_bytes(16))`. |
| 13 | File Upload (No size limit) | Lines 44–46 | Allows huge uploads that can exhaust disk space (DoS). | Enforced strict 2 MB limit (`2 * 1024 * 1024`). |
| 14 | File Upload (Public directory) | Line 46 | Stores files inside publicly executable `uploads/` folder. | Saved inside `.htaccess`-protected `secure_uploads/` and served via authenticated `view_file.php`. |
| 15 | XSS (Uploaded filename) | Line 47 | Prints unescaped `$_FILES['avatar']['name']`. | Escaped filename using `e(basename(...))`. |
| 16 | Unsafe DB Layer (`mysqli` raw queries) | Throughout | Uses raw string queries via `mysqli::query()`. | Migrated entirely to PDO with `ATTR_EMULATE_PREPARES => false` and prepared statements. |
| 17 | Missing Security Headers | Throughout | No clickjacking, MIME-sniffing, referrer, or CSP headers sent. | Sent all 5 HTTP security headers via `sendSecurityHeaders()` on every response. |
