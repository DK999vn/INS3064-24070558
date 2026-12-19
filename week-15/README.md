# Week 15 — jQuery and AJAX

## Overview
This week introduces client-side DOM manipulation and asynchronous server communication using jQuery 3.7: interactive UI components (accordion, tabs, modal), JSON API endpoints in PHP, `$.ajax()` CRUD without page reloads, debounced live search (300 ms), CSRF token headers (`X-CSRF-Token`), loading indicators, and graceful error handling.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 15 — jQuery UI, AJAX Product List & Live Search | [exercise/](exercise/) | <Add YouTube link> |
| Homework 15 — Product App with jQuery & AJAX | [homework/product_app/](homework/product_app/) | <Add YouTube link> |

## Key Takeaways
1. Debouncing `keyup`/`input` events by 300 ms prevents flooding the PHP API during fast typing.
2. Always escape untrusted strings before injecting JSON fields into the DOM with jQuery.
3. Sending `X-CSRF-Token` via `$.ajaxSetup()` preserves full CSRF protection on asynchronous `POST` and `DELETE` requests.
