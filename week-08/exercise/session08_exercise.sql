/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 08 - Optional Midterm Practice (SQL Review)
 * Date: 2026-12-19
 */

DROP DATABASE IF EXISTS midterm_review_db;
CREATE DATABASE midterm_review_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE midterm_review_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(15) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    credits TINYINT NOT NULL CHECK (credits > 0)
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    score DECIMAL(5, 2) NULL CHECK (score BETWEEN 0 AND 100),
    PRIMARY KEY (student_id, course_id),
    CONSTRAINT fk_mr_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_mr_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO students (full_name, email) VALUES
    ('An Nguyen', 'an@review.local'),
    ('Binh Tran', 'binh@review.local'),
    ('Chi Le', 'chi@review.local');

INSERT INTO courses (code, title, credits) VALUES
    ('INS3064', 'Web Development', 3),
    ('INS3010', 'Database Systems', 3);

INSERT INTO enrollments (student_id, course_id, score) VALUES
    (1, 1, 91.50), (1, 2, 85.00),
    (2, 1, 74.00);

-- Review query: average score per student including students with zero enrollments
SELECT
    s.full_name,
    COUNT(e.course_id) AS courses_taken,
    ROUND(AVG(e.score), 2) AS average_score
FROM students s
LEFT JOIN enrollments e ON s.id = e.student_id
GROUP BY s.id, s.full_name
ORDER BY average_score DESC;
