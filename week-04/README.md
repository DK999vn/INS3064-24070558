# Week 04 — Introduction to MySQL

## Overview
This week introduces relational database fundamentals in MySQL/MariaDB: designing tables, picking appropriate data types (`INT`, `VARCHAR`, `TEXT`, `DECIMAL`, `DATE`, `ENUM`, `TIMESTAMP`), applying constraints (`PRIMARY KEY`, `FOREIGN KEY`, `UNIQUE`, `NOT NULL`, `DEFAULT`, `CHECK`), and populating realistic sample data.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 04 — Student, Product & Library Databases | [exercise/](exercise/) | <Add YouTube link> |
| Homework 04 — University Course Registration DB | [homework/](homework/) | <Add YouTube link> |

## Key Takeaways
1. Always create parent tables before child tables that reference them with foreign keys, and use `ENGINE=InnoDB`.
2. Referential actions (`ON DELETE RESTRICT`, `ON DELETE SET NULL`, `ON DELETE CASCADE`) encode real business rules right in the schema.
3. Making SQL scripts idempotent with `DROP DATABASE IF EXISTS` lets them be re-run cleanly during testing and grading.
