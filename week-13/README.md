# Week 13 — Cookies and Sessions

## Overview
This week introduces stateful web authentication with PHP sessions and cookies: `password_hash()` / `password_verify()`, `session_regenerate_id(true)`, secure Remember-Me cookies with SHA-256 hashed tokens and rotation, protected routes, and role-based access control (RBAC).

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 13 — Auth App, Remember Me & RBAC | [exercise/auth_app/](exercise/auth_app/) | <Add YouTube link> |
| Homework 13 — Product App with Authentication | [homework/product_app/](homework/product_app/) | <Add YouTube link> |

## Key Takeaways
1. Always store `password_hash(..., PASSWORD_DEFAULT)` in the database and regenerate the session ID on login to prevent session fixation.
2. Remember-Me tokens must be randomly generated (`random_bytes(32)`), stored as a SHA-256 hash in the database, delivered in `HttpOnly` + `SameSite=Lax` cookies, and rotated upon auto-login.
3. Role checks like `requireRole('admin')` should enforce authorization on the server before rendering admin pages.
