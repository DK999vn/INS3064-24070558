/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 06 - Exercise 06 (Exercises A, B, and C)
 * Date: 2026-12-19
 */

-- ============================================================================
-- EXERCISE A: Blog Database Design (blog_db)
-- ============================================================================
DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE blog_db;

CREATE TABLE blog_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    slug VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NULL,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    body TEXT NOT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Junction table resolving M:N relationship between posts and tags
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id) REFERENCES tags(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO blog_users (username, email, password_hash) VALUES
    ('kien_dam', 'kien@blog.local', '$2y$10$examplehashplaceholder000000000000000000000000000001'),
    ('anh_nguyen', 'anh@blog.local', '$2y$10$examplehashplaceholder000000000000000000000000000002');

INSERT INTO categories (name, slug) VALUES
    ('Technology', 'technology'),
    ('Design', 'design');

INSERT INTO posts (user_id, category_id, title, slug, body, status, published_at) VALUES
    (1, 1, 'Getting Started with PHP 8', 'getting-started-php-8', 'A practical intro to PHP 8.', 'published', '2026-10-05 09:00:00'),
    (2, 2, 'Clean Relational Schemas', 'clean-relational-schemas', 'Why 3NF matters.', 'published', '2026-10-12 14:30:00');

INSERT INTO tags (name, slug) VALUES
    ('PHP', 'php'),
    ('MySQL', 'mysql'),
    ('Design', 'design');

INSERT INTO post_tags (post_id, tag_id) VALUES (1, 1), (1, 2), (2, 2), (2, 3);
INSERT INTO comments (post_id, user_id, body) VALUES (1, 2, 'Helpful walkthrough!'), (2, 1, 'Clear explanation.');

-- ============================================================================
-- EXERCISE B: E-commerce Database Design (ecommerce_db)
-- ============================================================================
DROP DATABASE IF EXISTS ecommerce_db;
CREATE DATABASE ecommerce_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_customers_email (email)
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    parent_id INT NULL,
    CONSTRAINT fk_ecom_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock_quantity INT NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ecom_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_status (status),
    CONSTRAINT fk_ecom_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10, 2) NOT NULL CHECK (unit_price >= 0), -- Historical snapshot price
    INDEX idx_order_items_pair (order_id, product_id),
    CONSTRAINT fk_ecom_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_ecom_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO customers (full_name, email, phone, address) VALUES
    ('Dam Trung Kien', 'kien@store.local', '0912000111', 'Hanoi'),
    ('Nguyen Minh Anh', 'anh@store.local', '0912000222', 'Da Nang');

INSERT INTO categories (name, parent_id) VALUES
    ('Electronics', NULL),
    ('Laptops', 1),
    ('Accessories', NULL);

INSERT INTO products (category_id, name, description, price, stock_quantity) VALUES
    (2, 'Developer Laptop 14', '16GB RAM, 512GB SSD', 1150.00, 12),
    (3, 'USB-C Dock', 'Multi-port aluminum adapter', 49.50, 45);

INSERT INTO orders (customer_id, status, total_amount) VALUES
    (1, 'delivered', 1199.50);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1, 1, 1, 1150.00),
    (1, 2, 1, 49.50);

-- ============================================================================
-- EXERCISE C: Normalize This (raw_student_courses -> 3NF)
-- ============================================================================
/*
 * Normalization Analysis:
 * - 1NF: Already satisfied because every column holds a single atomic value.
 * - 2NF Violations: Assuming composite key (student_id, course_code),
 *   student_name and student_email depend only on student_id; course_name,
 *   instructor_name, and instructor_email depend only on course_code.
 * - 3NF Violations: instructor_email depends on instructor_name, which depends
 *   on course_code (transitive dependency).
 *
 * Solution (3NF):
 *   students(student_id PK, student_name, student_email)
 *   instructors(instructor_id PK, instructor_name, instructor_email)
 *   courses(course_code PK, course_name, instructor_id FK)
 *   enrollments(student_id FK, course_code FK, grade, semester, PK(student_id, course_code))
 */
DROP DATABASE IF EXISTS normalization_db;
CREATE DATABASE normalization_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE normalization_db;

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_code VARCHAR(20) PRIMARY KEY,
    course_name VARCHAR(120) NOT NULL,
    instructor_id INT NOT NULL,
    CONSTRAINT fk_norm_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_id INT NOT NULL,
    course_code VARCHAR(20) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    CONSTRAINT fk_norm_enroll_student
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_norm_enroll_course
        FOREIGN KEY (course_code) REFERENCES courses(course_code)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO students (student_id, student_name, student_email) VALUES
    (1, 'An Nguyen', 'an@vnu.edu.vn'),
    (2, 'Binh Tran', 'binh@vnu.edu.vn'),
    (3, 'Chi Le', 'chi@vnu.edu.vn');

INSERT INTO instructors (instructor_id, instructor_name, instructor_email) VALUES
    (1, 'Dr. Tuan', 'tuan@vnu.edu.vn'),
    (2, 'Dr. Lan', 'lan@vnu.edu.vn'),
    (3, 'Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses (course_code, course_name, instructor_id) VALUES
    ('CS101', 'Intro to CS', 1),
    ('MA201', 'Linear Algebra', 2),
    ('PH100', 'Physics I', 3);

INSERT INTO enrollments (student_id, course_code, grade, semester) VALUES
    (1, 'CS101', 'A', 'Fall2024'),
    (1, 'MA201', 'B+', 'Fall2024'),
    (2, 'CS101', 'A-', 'Fall2024'),
    (3, 'CS101', 'B', 'Fall2024'),
    (3, 'PH100', 'A', 'Spr2025');

-- Verify JOIN reconstructs all 5 original denormalized rows exactly
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_code,
    c.course_name,
    i.instructor_name,
    i.instructor_email,
    e.grade,
    e.semester
FROM enrollments e
JOIN students s ON e.student_id = s.student_id
JOIN courses c ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id ASC, c.course_code ASC;
