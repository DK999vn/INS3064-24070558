# Week 12 — Web Application Development

## Overview
This week builds complete PHP + MySQL CRUD applications featuring foreign-key category relationships, MIME-validated image uploads, POST-Redirect-GET flash messaging, inventory dashboard analytics, search, filtering, and pagination.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 12 — Product Manager CRUD, Upload & Dashboard | [exercise/product_manager/](exercise/product_manager/) | <Add YouTube link> |
| Homework 12 — Product Management System (MVC) | [homework/product_app/](homework/product_app/) | <Add YouTube link> |

## Key Takeaways
1. Always inspect uploaded files with `finfo_file()` and generate random filenames using `bin2hex(random_bytes(16))` instead of trusting client-supplied extensions or filenames.
2. `ON DELETE SET NULL` lets categories be deleted without accidentally wiping out historical products.
3. Combining pagination with search and category filters requires running the `COUNT(*)` query with the exact same `WHERE` clause.
