# Week 08 — Review & Midterm Exam

Midterm exam week (no graded homework submission or video required). This folder contains concise English review notes covering Weeks 01–07 plus optional practice files under `exercise/`.

## Key Concepts to Review

### 1. PHP Basics (Weeks 01–02)
- `==` (loose comparison with type juggling) vs `===` (strict comparison checking value and type).
- Indexed vs associative arrays, `foreach`, `for`, `usort()`, and custom functions.
- Outputting safely inside HTML5 with `htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8')`.

### 2. HTTP Forms & Sessions (Week 03)
- `GET` sends parameters in the URL query string (good for search/filter links).
- `POST` sends data in the request body (required for login, registration, create/update/delete).
- Always validate server-side; call `session_start()` and `header('Location: ...')` before any HTML output.

### 3. Relational Database Design & Normalization (Weeks 04 & 06)
- **Primary Key:** uniquely identifies each row in a table.
- **Foreign Key:** enforces referential integrity between tables (`RESTRICT`, `SET NULL`, `CASCADE`).
- **1NF:** atomic values, no repeating groups.
- **2NF:** in 1NF and no partial dependencies on part of a composite primary key.
- **3NF:** in 2NF and no transitive dependencies between non-key columns.

### 4. SQL Querying (Weeks 05 & 07)
- Execution order: `FROM/JOIN` → `WHERE` → `GROUP BY` → `HAVING` → `SELECT` → `ORDER BY` → `LIMIT`.
- `INNER JOIN` returns matching pairs only; `LEFT JOIN` keeps all rows from the left table (`IS NULL` finds unmatched rows).
- Subqueries (scalar, `IN`, `EXISTS`, derived tables), `UNION ALL`, window functions (`LAG()`), and `CREATE VIEW`.

## Optional Practice
- [exercise/](exercise/) — self-processing registration form (`session08_exercise.php`) and SQL/schema review (`session08_exercise.sql`).
