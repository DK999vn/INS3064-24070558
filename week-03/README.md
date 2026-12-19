# Week 03 — Dynamic Websites and Forms

## Overview
This week introduces HTML forms with `GET` and `POST`, accessing form input via `$_POST`, server-side validation, sticky form fields, escaping output with `htmlspecialchars()` to prevent XSS, and carrying state across pages using PHP sessions (`session_start()` and `$_SESSION`).

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 03 — Contact, Calculator & Login Forms | [exercise/](exercise/) | <Add YouTube link> |
| Homework 03 — Multi-page Registration & Survey | [homework/](homework/) | <Add YouTube link> |

## Key Takeaways
1. Server-side validation is mandatory because HTML5 attributes can always be bypassed by a client.
2. Sticky forms preserve valid user input on validation failure, while passwords should never be re-populated.
3. Calls to `session_start()` and `header('Location: ...')` must execute before any HTML output is sent.
