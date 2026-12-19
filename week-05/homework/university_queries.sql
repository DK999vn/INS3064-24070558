/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 05 - Homework 05 (10 University SQL Queries)
 * Date: 2026-12-19
 *
 * Prerequisite: Run week-04/homework/university_db.sql first.
 */

USE university_db;

/*
 * Query 1: List All Students
 * Description: Retrieves core profile columns for every student in university_db.
 * Expected Output: 8 student rows ordered by primary key ID.
 */
SELECT id, student_code, first_name, last_name, email, gender, gpa
FROM students
ORDER BY id ASC;
/*
 * +----+--------------+------------+------------+--------------------+--------+------+
 * | id | student_code | first_name | last_name  | email              | gender | gpa  |
 * +----+--------------+------------+------------+--------------------+--------+------+
 * |  1 | 24070558     | Dam        | Trung Kien | kien.dt@vnu.edu.vn | Male   | 3.62 |
 * |  2 | 24070111     | Nguyen     | Minh Anh   | anh.nm@vnu.edu.vn  | Female | 3.85 |
 * |  3 | 24070112     | Tran       | Quoc Bao   | bao.tq@vnu.edu.vn  | Male   | 2.75 |
 * |  4 | 24070113     | Le         | Thu Ha     | ha.lt@vnu.edu.vn   | Female | 3.40 |
 * |  5 | 24070114     | Pham       | Gia Huy    | huy.pg@vnu.edu.vn  | Male   | 2.95 |
 * |  6 | 24070115     | Hoang      | Khanh Linh | linh.hk@vnu.edu.vn | Female | 3.18 |
 * |  7 | 24070116     | Doan       | Duc Manh   | manh.dd@vnu.edu.vn | Male   | 2.40 |
 * |  8 | 24070117     | Vu         | Ngoc Diep  | diep.vn@vnu.edu.vn | Female | 3.92 |
 * +----+--------------+------------+------------+--------------------+--------+------+
 * (8 rows)
 */

/*
 * Query 2: Students with GPA Above 3.00
 * Description: Filters students whose GPA exceeds 3.00, sorted from highest to lowest.
 * Expected Output: 5 high-performing students.
 */
SELECT student_code, CONCAT(first_name, ' ', last_name) AS student_name, gpa
FROM students
WHERE gpa > 3.00
ORDER BY gpa DESC;
/*
 * +--------------+------------------+------+
 * | student_code | student_name     | gpa  |
 * +--------------+------------------+------+
 * | 24070117     | Vu Ngoc Diep     | 3.92 |
 * | 24070111     | Nguyen Minh Anh  | 3.85 |
 * | 24070558     | Dam Trung Kien   | 3.62 |
 * | 24070113     | Le Thu Ha        | 3.40 |
 * | 24070115     | Hoang Khanh Linh | 3.18 |
 * +--------------+------------------+------+
 * (5 rows)
 */

/*
 * Query 3: Selected Courses Using AND / OR Conditions
 * Description: Lists courses in Department 1 (CS) or Department 2 (IS) with at least 3 credits.
 * Expected Output: 5 matching CS/IS courses.
 */
SELECT course_code, title AS course_title, credits, department_id
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3
ORDER BY course_code ASC;
/*
 * +-------------+-------------------------------------+---------+---------------+
 * | course_code | course_title                        | credits | department_id |
 * +-------------+-------------------------------------+---------+---------------+
 * | CS101       | Introduction to Programming         |       3 |             1 |
 * | CS201       | Data Structures and Algorithms      |       4 |             1 |
 * | CS305       | Operating Systems Fundamentals      |       3 |             1 |
 * | INS3064     | Multimedia Design and Web Development|      3 |             2 |
 * | IS202       | Introduction to Database Systems    |       3 |             2 |
 * +-------------+-------------------------------------+---------+---------------+
 * (5 rows)
 */

/*
 * Query 4: Students Ordered by Last Name and First Name
 * Description: Sorts all students alphabetically by last_name ascending, then first_name ascending.
 * Expected Output: 8 student rows sorted by last_name.
 */
SELECT student_code, last_name, first_name, enrollment_year
FROM students
ORDER BY last_name ASC, first_name ASC;
/*
 * +--------------+------------+------------+-----------------+
 * | student_code | last_name  | first_name | enrollment_year |
 * +--------------+------------+------------+-----------------+
 * | 24070116     | Duc Manh   | Doan       |            2024 |
 * | 24070114     | Gia Huy    | Pham       |            2024 |
 * | 24070115     | Khanh Linh | Hoang      |            2023 |
 * | 24070111     | Minh Anh   | Nguyen     |            2024 |
 * | 24070117     | Ngoc Diep  | Vu         |            2023 |
 * | 24070112     | Quoc Bao   | Tran       |            2024 |
 * | 24070113     | Thu Ha     | Le         |            2023 |
 * | 24070558     | Trung Kien | Dam        |            2024 |
 * +--------------+------------+------------+-----------------+
 * (8 rows)
 */

/*
 * Query 5: Top 3 Highest-Graded Enrollments
 * Description: Returns the 3 completed enrollments with the highest grades using LIMIT.
 * Expected Output: 3 rows ordered by grade descending.
 */
SELECT id AS enrollment_id, student_id, course_id, grade
FROM enrollments
WHERE status = 'completed' AND grade IS NOT NULL
ORDER BY grade DESC, id ASC
LIMIT 3;
/*
 * +---------------+------------+-----------+-------+
 * | enrollment_id | student_id | course_id | grade |
 * +---------------+------------+-----------+-------+
 * |             4 |          2 |         1 |  4.00 |
 * |            15 |          8 |         2 |  3.95 |
 * |             6 |          2 |         3 |  3.90 |
 * +---------------+------------+-----------+-------+
 * (3 rows)
 */

/*
 * Query 6: Pattern Matching with LIKE
 * Description: Finds courses whose title contains "Introduction" using LIKE with wildcards.
 * Expected Output: 2 introductory courses.
 */
SELECT course_code, title AS course_title, credits
FROM courses
WHERE title LIKE '%Introduction%'
ORDER BY course_code ASC;
/*
 * +-------------+----------------------------------+---------+
 * | course_code | course_title                     | credits |
 * +-------------+----------------------------------+---------+
 * | CS101       | Introduction to Programming      |       3 |
 * | IS202       | Introduction to Database Systems |       3 |
 * +-------------+----------------------------------+---------+
 * (2 rows)
 */

/*
 * Query 7: Aggregate COUNT and SUM
 * Description: Counts courses and sums total offered credits for each department.
 * Expected Output: 5 department rows with course count and total credits.
 */
SELECT
    d.department_code,
    d.department_name,
    COUNT(c.id) AS total_courses,
    COALESCE(SUM(c.credits), 0) AS total_credits
FROM departments d
LEFT JOIN courses c ON d.id = c.department_id
GROUP BY d.id, d.department_code, d.department_name
ORDER BY total_credits DESC, d.department_code ASC;
/*
 * +-----------------+-------------------------+---------------+---------------+
 * | department_code | department_name         | total_courses | total_credits |
 * +-----------------+-------------------------+---------------+---------------+
 * | CS              | Computer Science        |             3 |            10 |
 * | IS              | Information Systems     |             2 |             6 |
 * | DS              | Data Science            |             1 |             3 |
 * | MD              | Multimedia Design       |             1 |             3 |
 * | BA              | Business Administration |             1 |             2 |
 * +-----------------+-------------------------+---------------+---------------+
 * (5 rows)
 */

/*
 * Query 8: Departments with More Than 2 Courses (GROUP BY + HAVING)
 * Description: Groups courses by department and keeps only departments offering more than 2 courses.
 * Expected Output: 1 row (Computer Science with 3 courses).
 */
SELECT
    d.department_code,
    d.department_name,
    COUNT(c.id) AS course_count
FROM departments d
JOIN courses c ON d.id = c.department_id
GROUP BY d.id, d.department_code, d.department_name
HAVING COUNT(c.id) > 2;
/*
 * +-----------------+------------------+--------------+
 * | department_code | department_name  | course_count |
 * +-----------------+------------------+--------------+
 * | CS              | Computer Science |            3 |
 * +-----------------+------------------+--------------+
 * (1 row)
 */

/*
 * Query 9: Courses with Instructor Names (Two-Table JOIN)
 * Description: Joins courses and instructors to show each course alongside its assigned instructor.
 * Expected Output: 8 course rows with instructor full names.
 */
SELECT
    c.course_code,
    c.title AS course_title,
    CONCAT(i.first_name, ' ', i.last_name) AS instructor_name
FROM courses c
LEFT JOIN instructors i ON c.instructor_id = i.id
ORDER BY c.course_code ASC;
/*
 * +-------------+--------------------------------------+-----------------+
 * | course_code | course_title                         | instructor_name |
 * +-------------+--------------------------------------+-----------------+
 * | BA105       | Principles of Management             | Pham Thu Thao   |
 * | CS101       | Introduction to Programming          | Nguyen Van Hung |
 * | CS201       | Data Structures and Algorithms       | Tran Minh Tuan  |
 * | CS305       | Operating Systems Fundamentals       | Nguyen Van Hung |
 * | DS210       | Applied Statistics for Data Science  | Le Hoang Nam    |
 * | INS3064     | Multimedia Design and Web Development| Nguyen Thi Lan  |
 * | IS202       | Introduction to Database Systems     | Nguyen Thi Lan  |
 * | MD110       | Digital Media Production             | Vo Quang Hieu   |
 * +-------------+--------------------------------------+-----------------+
 * (8 rows)
 */

/*
 * Query 10: Enrollment Details Across Four Tables (Multi-Table JOIN)
 * Description: Joins enrollments, students, courses, and semesters to display full registration details.
 * Expected Output: 15 enrollment records ordered by semester start date and student name.
 */
SELECT
    CONCAT(s.first_name, ' ', s.last_name) AS student_name,
    c.course_code,
    c.title AS course_title,
    sem.semester_name,
    e.status,
    e.grade
FROM enrollments e
JOIN students s ON e.student_id = s.id
JOIN courses c ON e.course_id = c.id
JOIN semesters sem ON e.semester_id = sem.id
ORDER BY sem.start_date ASC, student_name ASC, c.course_code ASC;
/*
 * +------------------+-------------+--------------------------------------+-------------+-----------+-------+
 * | student_name     | course_code | course_title                         | semester    | status    | grade |
 * +------------------+-------------+--------------------------------------+-------------+-----------+-------+
 * | Dam Trung Kien   | CS101       | Introduction to Programming          | Fall 2024   | completed |  3.55 |
 * | Hoang Khanh Linh | BA105       | Principles of Management             | Fall 2024   | completed |  3.20 |
 * | Nguyen Minh Anh  | CS101       | Introduction to Programming          | Fall 2024   | completed |  4.00 |
 * | Tran Quoc Bao    | CS101       | Introduction to Programming          | Fall 2024   | completed |  2.60 |
 * | Le Thu Ha        | IS202       | Introduction to Database Systems     | Spring 2025 | completed |  3.30 |
 * | Nguyen Minh Anh  | CS201       | Data Structures and Algorithms       | Spring 2025 | completed |  3.80 |
 * | Tran Quoc Bao    | CS201       | Data Structures and Algorithms       | Spring 2025 | dropped   |  NULL |
 * | Vu Ngoc Diep     | CS201       | Data Structures and Algorithms       | Spring 2025 | completed |  3.95 |
 * | Dam Trung Kien   | IS202       | Introduction to Database Systems     | Fall 2025   | completed |  3.70 |
 * | Le Thu Ha        | DS210       | Applied Statistics for Data Science  | Fall 2025   | completed |  3.50 |
 * | Nguyen Minh Anh  | CS305       | Operating Systems Fundamentals       | Fall 2025   | completed |  3.90 |
 * | Pham Gia Huy     | IS202       | Introduction to Database Systems     | Fall 2025   | completed |  2.85 |
 * | Dam Trung Kien   | INS3064     | Multimedia Design and Web Development| Spring 2026 | enrolled  |  NULL |
 * | Doan Duc Manh    | MD110       | Digital Media Production             | Spring 2026 | enrolled  |  NULL |
 * | Pham Gia Huy     | INS3064     | Multimedia Design and Web Development| Spring 2026 | enrolled  |  NULL |
 * +------------------+-------------+--------------------------------------+-------------+-----------+-------+
 * (15 rows)
 */
