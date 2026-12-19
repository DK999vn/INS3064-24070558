# Week 09 — Error Handling and Debugging

## Overview
This week introduces structured exception handling in PHP: `try-catch-finally`, domain-specific custom exception classes, file-based logging with severity levels (`INFO`, `WARNING`, `ERROR`), and hiding internal errors from end users while recording diagnostic details safely.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 09 — Safe Form, Custom Exceptions & Error Logger | [exercise/](exercise/) | <Add YouTube link> |
| Homework 09 — Robust PHP Calculator | [homework/](homework/) | <Add YouTube link> |

## Key Takeaways
1. Custom exception classes allow separate `catch` blocks for validation, database, and arithmetic failures.
2. `finally` runs whether an exception was thrown or not, making it ideal for audit logging and cleanup.
3. Never expose raw stack traces or log files publicly; protect log directories with `.htaccess`.
