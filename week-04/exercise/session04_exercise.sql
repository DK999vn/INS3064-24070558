/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 04 - Exercise 04 (Exercises A, B, and C)
 * Date: 2026-12-19
 */

-- ============================================================================
-- EXERCISE A: Student Management Database (student_management)
-- ============================================================================
DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE student_management;

-- Parent table: classes
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_code VARCHAR(20) NOT NULL UNIQUE,
    class_name VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Child table: students referencing classes
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    class_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_class
        FOREIGN KEY (class_id) REFERENCES classes(class_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bonus sample data: 2 classes and 5 students
INSERT INTO classes (class_code, class_name, academic_year) VALUES
    ('INS306404', 'Web Development - Group 04', '2026-2027'),
    ('INS306405', 'Web Development - Group 05', '2026-2027');

INSERT INTO students (student_code, full_name, email, date_of_birth, gender, class_id) VALUES
    ('24070558', 'Dam Trung Kien', 'kien.dam@vnu.edu.vn', '2006-05-12', 'Male', 1),
    ('24070102', 'Nguyen Minh Anh', 'anh.nguyen@vnu.edu.vn', '2006-08-21', 'Female', 1),
    ('24070103', 'Tran Quoc Bao', 'bao.tran@vnu.edu.vn', '2006-02-14', 'Male', 1),
    ('24070104', 'Le Thu Ha', 'ha.le@vnu.edu.vn', '2006-11-03', 'Female', 2),
    ('24070105', 'Pham Gia Huy', 'huy.pham@vnu.edu.vn', '2006-07-19', 'Male', 2);

-- Verify table structures
DESCRIBE classes;
DESCRIBE students;

-- ============================================================================
-- EXERCISE B: Product Database (shop_db)
-- ============================================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- Parent table: categories
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(80) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Child table: products referencing categories
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    product_name VARCHAR(120) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bonus sample data: 4 categories and 8 products
INSERT INTO categories (category_name, description) VALUES
    ('Electronics', 'Smartphones, laptops, and audio devices'),
    ('Accessories', 'Keyboards, mice, hubs, and cables'),
    ('Books', 'Programming and database textbooks'),
    ('Home Office', 'Desks, chairs, and lighting');

INSERT INTO products (category_id, product_name, description, price, stock_qty, is_active) VALUES
    (1, 'iPhone 15', '128GB smartphone with USB-C', 799.00, 15, 1),
    (1, 'Ultrabook Pro 14', 'Lightweight laptop for developers', 1299.00, 8, 1),
    (2, 'Wireless Mouse', 'Silent ergonomic Bluetooth mouse', 29.50, 60, 1),
    (2, 'Mechanical Keyboard', 'Compact 75% tactile keyboard', 89.99, 25, 1),
    (3, 'PHP 8 Guide', 'Practical web backend programming', 34.00, 40, 1),
    (3, 'SQL Cookbook', 'Everyday query recipes and patterns', 42.50, 30, 1),
    (4, 'LED Desk Lamp', 'Dimmable aluminum study lamp', 39.90, 22, 1),
    (4, 'Ergonomic Mesh Chair', 'Adjustable lumbar office chair', 219.00, 10, 1);

-- Verify table structures
DESCRIBE categories;
DESCRIBE products;

-- ============================================================================
-- EXERCISE C: Library Database (library_db) - Bonus
-- ============================================================================
DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE library_db;

-- Books catalog table
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    published_year SMALLINT,
    total_copies INT NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_available_le_total CHECK (available_copies <= total_copies)
) ENGINE=InnoDB;

-- Library members table
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20),
    joined_date DATE NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Junction/transaction table: borrowings (prevents deleting referenced books/members)
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id) REFERENCES members(member_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bonus sample data: 5 books, 3 members, and 5 borrowings
INSERT INTO books (isbn, title, author, published_year, total_copies, available_copies) VALUES
    ('978-0132350884', 'Clean Code', 'Robert C. Martin', 2008, 4, 3),
    ('978-0201616224', 'The Pragmatic Programmer', 'Andrew Hunt', 1999, 3, 2),
    ('978-1491918661', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 2018, 5, 4),
    ('978-0596007126', 'Head First Design Patterns', 'Eric Freeman', 2004, 3, 3),
    ('978-1449373320', 'Designing Data-Intensive Applications', 'Martin Kleppmann', 2017, 2, 1);

INSERT INTO members (full_name, email, phone, joined_date, is_active) VALUES
    ('Dam Trung Kien', 'kien.lib@vnu.edu.vn', '0912345671', '2026-09-01', 1),
    ('Nguyen Thu Trang', 'trang.lib@vnu.edu.vn', '0912345672', '2026-09-05', 1),
    ('Hoang Minh Duc', 'duc.lib@vnu.edu.vn', '0912345673', '2026-09-12', 1);

INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
    (1, 1, '2026-10-01', '2026-10-15', '2026-10-12', 'returned'),
    (2, 1, '2026-11-10', '2026-11-24', NULL, 'overdue'),
    (3, 2, '2026-12-05', '2026-12-19', NULL, 'borrowed'),
    (5, 3, '2026-12-08', '2026-12-22', NULL, 'borrowed'),
    (1, 2, '2026-12-10', '2026-12-24', NULL, 'borrowed');

-- Verify table structures
DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;
