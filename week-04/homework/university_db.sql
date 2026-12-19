/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 04 - Homework 04 (University Course Registration Database)
 * Date: 2026-12-19
 *
 * Description:
 *   Idempotent schema and seed script for university_db containing 6 InnoDB tables:
 *   departments, semesters, instructors, students, courses, and enrollments.
 *   Compatible with both MariaDB 10.4+ (XAMPP) and MySQL 8.0+.
 */

DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE university_db;

-- Drop in reverse dependency order for extra safety
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- 1. Academic departments (parent table with no foreign keys)
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(10) NOT NULL UNIQUE,   -- Short unique department code (e.g., CS, IS)
    department_name VARCHAR(100) NOT NULL UNIQUE,  -- Full department name
    office_location VARCHAR(100) NOT NULL,         -- Campus room/building
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Academic semesters (parent table with date-order validation)
CREATE TABLE semesters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester_name VARCHAR(50) NOT NULL UNIQUE,     -- e.g., Fall 2025, Spring 2026
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    CONSTRAINT chk_semester_dates CHECK (end_date > start_date)
) ENGINE=InnoDB;

-- 3. Instructors (each instructor belongs to one department)
CREATE TABLE instructors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,            -- Unique university email
    phone VARCHAR(20),
    title VARCHAR(50) NOT NULL DEFAULT 'Lecturer', -- Academic rank/title
    department_id INT NOT NULL,
    CONSTRAINT fk_instructors_department
        FOREIGN KEY (department_id) REFERENCES departments(id)
        ON DELETE RESTRICT                         -- Prevent deleting a department with active staff
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Students (each student has a primary major department)
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,      -- Official student ID code
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    gpa DECIMAL(3, 2) NOT NULL DEFAULT 0.00 CHECK (gpa >= 0.00 AND gpa <= 4.00),
    enrollment_year SMALLINT NOT NULL CHECK (enrollment_year >= 2000),
    department_id INT NOT NULL,
    CONSTRAINT fk_students_department
        FOREIGN KEY (department_id) REFERENCES departments(id)
        ON DELETE RESTRICT                         -- Keep department records referenced by students
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Courses (belong to a department; instructor may be NULL if unassigned)
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,       -- e.g., INS3064
    title VARCHAR(150) NOT NULL,
    description TEXT,
    credits INT NOT NULL CHECK (credits > 0),      -- Must be at least 1 credit
    department_id INT NOT NULL,
    instructor_id INT NULL,
    CONSTRAINT fk_courses_department
        FOREIGN KEY (department_id) REFERENCES departments(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(id)
        ON DELETE SET NULL                         -- Course remains if its instructor leaves
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Enrollments (junction table resolving M:N between students, courses, and semesters)
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester_id INT NOT NULL,
    enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('enrolled', 'completed', 'dropped') NOT NULL DEFAULT 'enrolled',
    grade DECIMAL(3, 2) NULL CHECK (grade >= 0.00 AND grade <= 4.00),
    UNIQUE KEY unique_enrollment (student_id, course_id, semester_id),
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE                          -- Remove registrations when a student is removed
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE RESTRICT                         -- Preserve courses that have enrollment history
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_semester
        FOREIGN KEY (semester_id) REFERENCES semesters(id)
        ON DELETE RESTRICT                         -- Preserve semesters that have enrollment history
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- SAMPLE DATA
-- ============================================================================

-- 5 departments
INSERT INTO departments (department_code, department_name, office_location) VALUES
    ('CS', 'Computer Science', 'Building A - Room 301'),
    ('IS', 'Information Systems', 'Building B - Room 204'),
    ('DS', 'Data Science', 'Building C - Room 105'),
    ('BA', 'Business Administration', 'Building D - Room 402'),
    ('MD', 'Multimedia Design', 'Building E - Room 210');

-- 5 semesters
INSERT INTO semesters (semester_name, start_date, end_date) VALUES
    ('Fall 2024', '2024-09-02', '2024-12-20'),
    ('Spring 2025', '2025-02-10', '2025-06-05'),
    ('Summer 2025', '2025-06-23', '2025-08-15'),
    ('Fall 2025', '2025-09-01', '2025-12-19'),
    ('Spring 2026', '2026-02-09', '2026-06-05');

-- 6 instructors (ASCII-Romanized Vietnamese names)
INSERT INTO instructors (first_name, last_name, email, phone, title, department_id) VALUES
    ('Nguyen', 'Van Hung', 'hung.nv@vnu.edu.vn', '0901112201', 'Associate Professor', 1),
    ('Nguyen', 'Thi Lan', 'lan.nt@vnu.edu.vn', '0901112202', 'Senior Lecturer', 2),
    ('Tran', 'Minh Tuan', 'tuan.tm@vnu.edu.vn', '0901112203', 'Lecturer', 1),
    ('Le', 'Hoang Nam', 'nam.lh@vnu.edu.vn', '0901112204', 'Senior Lecturer', 3),
    ('Pham', 'Thu Thao', 'thao.pt@vnu.edu.vn', '0901112205', 'Lecturer', 4),
    ('Vo', 'Quang Hieu', 'hieu.vq@vnu.edu.vn', '0901112206', 'Lecturer', 5);

-- 8 students (mix of GPAs above and below 3.00)
INSERT INTO students (student_code, first_name, last_name, email, date_of_birth, gender, gpa, enrollment_year, department_id) VALUES
    ('24070558', 'Dam', 'Trung Kien', 'kien.dt@vnu.edu.vn', '2006-05-12', 'Male', 3.62, 2024, 2),
    ('24070111', 'Nguyen', 'Minh Anh', 'anh.nm@vnu.edu.vn', '2006-03-18', 'Female', 3.85, 2024, 1),
    ('24070112', 'Tran', 'Quoc Bao', 'bao.tq@vnu.edu.vn', '2006-07-24', 'Male', 2.75, 2024, 1),
    ('24070113', 'Le', 'Thu Ha', 'ha.lt@vnu.edu.vn', '2005-11-09', 'Female', 3.40, 2023, 3),
    ('24070114', 'Pham', 'Gia Huy', 'huy.pg@vnu.edu.vn', '2006-01-30', 'Male', 2.95, 2024, 2),
    ('24070115', 'Hoang', 'Khanh Linh', 'linh.hk@vnu.edu.vn', '2005-09-14', 'Female', 3.18, 2023, 4),
    ('24070116', 'Doan', 'Duc Manh', 'manh.dd@vnu.edu.vn', '2006-04-02', 'Male', 2.40, 2024, 5),
    ('24070117', 'Vu', 'Ngoc Diep', 'diep.vn@vnu.edu.vn', '2005-12-21', 'Female', 3.92, 2023, 1);

-- 8 courses (CS has 3 courses to satisfy HAVING COUNT(*) > 2)
INSERT INTO courses (course_code, title, description, credits, department_id, instructor_id) VALUES
    ('CS101', 'Introduction to Programming', 'Core programming logic using structured design and functions.', 3, 1, 1),
    ('CS201', 'Data Structures and Algorithms', 'Arrays, linked lists, trees, sorting, and algorithm analysis.', 4, 1, 3),
    ('CS305', 'Operating Systems Fundamentals', 'Processes, threads, memory management, and file systems.', 3, 1, 1),
    ('IS202', 'Introduction to Database Systems', 'Relational modeling, SQL, normalization, and transactions.', 3, 2, 2),
    ('INS3064', 'Multimedia Design and Web Development', 'Dynamic web development with PHP, MySQL, and AJAX.', 3, 2, 2),
    ('DS210', 'Applied Statistics for Data Science', 'Probability, hypothesis testing, and regression modeling.', 3, 3, 4),
    ('BA105', 'Principles of Management', 'Foundational management concepts for modern organizations.', 2, 4, 5),
    ('MD110', 'Digital Media Production', 'Visual storytelling, layout, and multimedia asset creation.', 3, 5, 6);

-- 15 enrollments across students, courses, and semesters
INSERT INTO enrollments (student_id, course_id, semester_id, status, grade) VALUES
    (1, 4, 4, 'completed', 3.70),
    (1, 5, 5, 'enrolled', NULL),
    (1, 1, 1, 'completed', 3.55),
    (2, 1, 1, 'completed', 4.00),
    (2, 2, 2, 'completed', 3.80),
    (2, 3, 4, 'completed', 3.90),
    (3, 1, 1, 'completed', 2.60),
    (3, 2, 2, 'dropped', NULL),
    (4, 6, 4, 'completed', 3.50),
    (4, 4, 2, 'completed', 3.30),
    (5, 4, 4, 'completed', 2.85),
    (5, 5, 5, 'enrolled', NULL),
    (6, 7, 1, 'completed', 3.20),
    (7, 8, 5, 'enrolled', NULL),
    (8, 2, 2, 'completed', 3.95);
