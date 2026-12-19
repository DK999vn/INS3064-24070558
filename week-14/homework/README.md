# Week 14 — Homework 14: Hardened Product Management System

Security-hardened standalone copy of the Week 13 Product Management System with centralized CSRF validation, all 5 required HTTP security headers, login IP rate limiting (5 failed attempts per 15 min), hardened image uploads (`finfo_file()` + `getimagesize()` + `.htaccess`), audited views/models, and `SECURITY_CHECKLIST.md`.

## Files
- [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md) — completed security audit checklist
- [product_app/](product_app/) — hardened MVC application

## Demo video
<Add YouTube link — `INS3064 | W14 | Homework 14 | Product App Security Hardening | 24070558`>
