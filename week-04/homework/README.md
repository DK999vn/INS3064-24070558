# Week 04 — Homework 04: University Course Registration Database

## Task
Design and implement an idempotent MySQL database (`university_db.sql`) for a University Course Registration System with 6 normalized tables, appropriate data types, constraints, foreign key actions, and realistic sample data.

## Files
| File | Purpose |
|---|---|
| `university_db.sql` | Complete idempotent SQL script creating `university_db`, 6 InnoDB tables, and sample data |

## How to run
1. Start **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) → **SQL** or **Import** tab → run `university_db.sql`.
3. Or execute `mysql -u root < university_db.sql` from a terminal.

## What I built
- 6 InnoDB tables created in dependency order:
  - `departments` (5 rows)
  - `semesters` (5 rows, `CHECK (end_date > start_date)`)
  - `instructors` (6 rows, FK → `departments` `ON DELETE RESTRICT`)
  - `students` (8 rows, `ENUM` gender, `DECIMAL(3,2)` GPA checked `0.00–4.00`, FK → `departments` `ON DELETE RESTRICT`)
  - `courses` (8 rows, `credits > 0`, FK → `departments` `ON DELETE RESTRICT`, FK → `instructors` `ON DELETE SET NULL`)
  - `enrollments` (15 rows, composite `UNIQUE (student_id, course_id, semester_id)`, nullable `grade` checked `0.00–4.00`)
- Realistic ASCII-Romanized Vietnamese names for students and instructors to support clean Homework 05 query tests (including names starting with `Ng` and courses containing `Introduction`).

## What I learned
- Separating `enrollments` as a junction table prevents duplicate registrations via a composite `UNIQUE` constraint.
- Choosing `ON DELETE SET NULL` for `courses.instructor_id` preserves course records even if an instructor leaves.
- Using `ON DELETE CASCADE` on `enrollments.student_id` automatically removes enrollments when a student record is deleted.

## Problems and how I solved them
- **MariaDB vs MySQL check constraints:** Verified all `CHECK` expressions use simple single-row column checks supported by both MariaDB 10.4 and MySQL 8.0.

## Demo video
<Add YouTube link — `INS3064 | W04 | Homework 04 | University Database | 24070558`>
