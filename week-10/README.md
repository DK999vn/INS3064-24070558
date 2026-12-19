# Week 10 — PHP with MySQL

## Overview
This week connects PHP to MySQL/MariaDB using PDO, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, and prepared statements with bound parameters to build safe CRUD applications with search and pagination.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 10 — PDO Connect, Full CRUD, Search & Pagination | [exercise/](exercise/) | <Add YouTube link> |
| Homework 10 — Contact Manager (PDO CRUD) | [homework/contact_manager/](homework/contact_manager/) | <Add YouTube link> |

## Key Takeaways
1. Always disable emulated prepares (`PDO::ATTR_EMULATE_PREPARES => false`) and bind every dynamic value—including `LIMIT` and `OFFSET` integers with `PDO::PARAM_INT`.
2. Destructive actions like delete should require `POST` confirmation instead of a plain `GET` link.
3. POST-Redirect-GET paired with session flash messages prevents duplicate form submissions when refreshing the browser.
