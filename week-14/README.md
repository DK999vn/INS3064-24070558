# Week 14 — Security Methods

## Overview
This week focuses on defending PHP web applications against common attacks: SQL Injection (prepared statements with `ATTR_EMULATE_PREPARES => false`), Cross-Site Scripting (output escaping with `htmlspecialchars()`), Cross-Site Request Forgery (per-session CSRF tokens verified with `hash_equals()`), insecure file uploads (`finfo_file()`, `getimagesize()`, random names, `.htaccess`), brute-force login attempts (IP rate limiting), and HTTP security headers.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 14 — Secure Login, File Upload & Security Audit | [exercise/secure_app/](exercise/secure_app/) | <Add YouTube link> |
| Homework 14 — Hardened Product App & Security Checklist | [homework/](homework/) | <Add YouTube link> |

## Key Takeaways
1. Always validate CSRF tokens with `hash_equals()` before executing any state-changing `POST` or `DELETE` handler.
2. Layer file upload defenses: extension allowlist, `finfo_file()` MIME check, `getimagesize()` image check, size limit, random filename, and script-execution blocking via `.htaccess`.
3. Centralizing HTTP security headers and CSRF checks inside the front controller/router ensures no route is accidentally left unprotected.
