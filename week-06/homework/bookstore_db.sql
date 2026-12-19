/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 06 - Homework 06 (Online Bookstore Database)
 * Date: 2026-12-19
 *
 * Normalization Summary (3NF):
 * - 1NF: All columns contain atomic scalar values; no repeating groups or
 *   comma-separated lists are stored in any table.
 * - 2NF: Many-to-many relationships are decomposed into book_authors and
 *   book_categories junction tables with composite primary keys; no table
 *   contains non-key attributes depending on only part of a composite key.
 * - 3NF: Transitive dependencies are eliminated by storing publisher metadata
 *   in publishers, author metadata in authors, category metadata in categories,
 *   and customer profile data in customers. Note: order_items.unit_price is
 *   an intentional historical snapshot of the price at order time.
 */

DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE bookstore_db;

-- 1. Publishers (1:N with books)
CREATE TABLE publishers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    address VARCHAR(255) NOT NULL,
    website VARCHAR(150),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Authors (M:N with books via book_authors)
CREATE TABLE authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    nationality VARCHAR(60),
    biography TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Categories (hierarchical self-referencing 1:N, M:N with books)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Books catalog
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL CHECK (price > 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    publication_date DATE NOT NULL,
    description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_publisher
        FOREIGN KEY (publisher_id) REFERENCES publishers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Junction table: books <-> authors (M:N)
CREATE TABLE book_authors (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_book_authors_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_book_authors_author
        FOREIGN KEY (author_id) REFERENCES authors(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Junction table: books <-> categories (M:N)
CREATE TABLE book_categories (
    book_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_book_categories_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_book_categories_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Customers
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Orders header
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
    shipping_address VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_date (order_date),
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. Order line items (order_id + book_id)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10, 2) NOT NULL CHECK (unit_price > 0),
    subtotal DECIMAL(10, 2) NOT NULL CHECK (subtotal >= 0),
    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_book (book_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. Customer book reviews (rating 1..5, one review per customer per book)
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    customer_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_customer_book_review (book_id, customer_id),
    CONSTRAINT fk_reviews_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================================
-- SAMPLE DATA
-- ============================================================================

-- 4 publishers
INSERT INTO publishers (name, address, website) VALUES
    ('O''Reilly Media', 'Sebastopol, CA, USA', 'https://www.oreilly.com'),
    ('Prentice Hall', 'Hoboken, NJ, USA', 'https://www.pearson.com'),
    ('Manning Publications', 'Shelter Island, NY, USA', 'https://www.manning.com'),
    ('Pragmatic Bookshelf', 'Raleigh, NC, USA', 'https://pragprog.com');

-- 7 authors
INSERT INTO authors (full_name, nationality, biography) VALUES
    ('Robin Nixon', 'British', 'Author of widely used full-stack PHP and MySQL books.'),
    ('Robert C. Martin', 'American', 'Software engineer and advocate of clean code practices.'),
    ('Martin Kleppmann', 'German', 'Researcher focusing on distributed systems and databases.'),
    ('Andrew Hunt', 'American', 'Co-author of The Pragmatic Programmer.'),
    ('David Thomas', 'British', 'Co-author of The Pragmatic Programmer and Agile manifesto signatory.'),
    ('Eric Freeman', 'American', 'Educator and co-author of Head First technical guides.'),
    ('Elisabeth Robson', 'American', 'Software architect and co-author of Head First Design Patterns.');

-- 6 categories (including hierarchical sub-categories)
INSERT INTO categories (name, description, parent_id) VALUES
    ('Technology', 'Computing, software, and engineering titles', NULL),
    ('Web Development', 'Frontend and backend web programming', 1),
    ('Databases', 'Relational modeling, SQL, and data architecture', 1),
    ('Software Engineering', 'Architecture, testing, and craft', 1),
    ('Design Patterns', 'Reusable object-oriented solutions', 4),
    ('Career & Productivity', 'Developer habits and professional growth', NULL);

-- 10 books (Book 10 has no sales and no reviews for LEFT JOIN verification)
INSERT INTO books (publisher_id, title, isbn, price, stock, publication_date, description) VALUES
    (1, 'Learning PHP, MySQL & JavaScript', '978-1491918661', 42.00, 25, '2021-07-01', 'Full-stack guide to dynamic web apps.'),
    (2, 'Clean Code', '978-0132350884', 38.50, 30, '2008-08-01', 'Handbook of agile software craftsmanship.'),
    (1, 'Designing Data-Intensive Applications', '978-1449373320', 48.00, 18, '2017-04-01', 'Big ideas behind reliable, scalable systems.'),
    (4, 'The Pragmatic Programmer', '978-0135957059', 45.00, 22, '2019-09-13', 'Journey from journeyman to master.'),
    (1, 'Head First Design Patterns', '978-1492078005', 52.00, 15, '2020-12-01', 'Brain-friendly guide to OOP design patterns.'),
    (2, 'Clean Architecture', '978-0134494166', 41.00, 20, '2017-09-20', 'Guide to software structure and design.'),
    (3, 'SQL Performance Explained', '978-3950307825', 32.00, 28, '2012-06-15', 'Understanding indexes and query plans.'),
    (1, 'PHP 8 Cookbook', '978-1098121327', 39.00, 19, '2023-05-10', 'Modern solutions for PHP developers.'),
    (4, 'Agile Web Development', '978-1680506709', 36.00, 14, '2020-02-25', 'Building web apps iteratively.'),
    (3, 'Database Internals', '978-1492040347', 55.00, 10, '2019-10-01', 'Deep dive into distributed data storage.');

-- Book-Author links (includes multi-author books 4 and 5)
INSERT INTO book_authors (book_id, author_id) VALUES
    (1, 1),
    (2, 2),
    (3, 3),
    (4, 4),
    (4, 5),
    (5, 6),
    (5, 7),
    (6, 2),
    (7, 3),
    (8, 1),
    (9, 5),
    (10, 3);

-- Book-Category links (includes multi-category books)
INSERT INTO book_categories (book_id, category_id) VALUES
    (1, 2), (1, 3),
    (2, 4),
    (3, 3), (3, 4),
    (4, 4), (4, 6),
    (5, 4), (5, 5),
    (6, 4),
    (7, 3),
    (8, 2),
    (9, 2), (9, 6),
    (10, 3);

-- 6 customers (Customer 6 has zero orders for LEFT JOIN verification)
INSERT INTO customers (full_name, email, password_hash, phone, address) VALUES
    ('Dam Trung Kien', 'kien.book@example.com', '$2y$10$demoHashValue00000000000000000000000000000000000001', '0912345601', '144 Xuan Thuy, Hanoi'),
    ('Nguyen Minh Anh', 'anh.book@example.com', '$2y$10$demoHashValue00000000000000000000000000000000000002', '0912345602', '25 Cau Giay, Hanoi'),
    ('Tran Quoc Bao', 'bao.book@example.com', '$2y$10$demoHashValue00000000000000000000000000000000000003', '0912345603', '88 Nguyen Hue, HCMC'),
    ('Le Thu Ha', 'ha.book@example.com', '$2y$10$demoHashValue00000000000000000000000000000000000004', '0912345604', '12 Le Duan, Da Nang'),
    ('Pham Gia Huy', 'huy.book@example.com', '$2y$10$demoHashValue00000000000000000000000000000000000005', '0912345605', '56 Tran Hung Dao, Hue'),
    ('Hoang Khanh Linh', 'linh.book@example.com', '$2y$10$demoHashValue00000000000000000000000000000000000006', '0912345606', '79 Hai Ba Trung, Hanoi');

-- 8 orders across 2026 (months Apr, Jun, Aug, Oct have zero revenue)
INSERT INTO orders (customer_id, order_date, status, total_amount, shipping_address) VALUES
    (1, '2026-01-18', 'delivered', 80.50, '144 Xuan Thuy, Hanoi'),
    (2, '2026-02-14', 'delivered', 135.00, '25 Cau Giay, Hanoi'),
    (3, '2026-03-22', 'delivered', 120.00, '88 Nguyen Hue, HCMC'),
    (1, '2026-05-09', 'delivered', 90.00, '144 Xuan Thuy, Hanoi'),
    (4, '2026-07-11', 'delivered', 103.00, '12 Le Duan, Da Nang'),
    (5, '2026-09-25', 'shipped', 78.00, '56 Tran Hung Dao, Hue'),
    (2, '2026-11-12', 'delivered', 128.00, '25 Cau Giay, Hanoi'),
    (3, '2026-12-03', 'processing', 84.00, '88 Nguyen Hue, HCMC');

-- 15 order items (totals match orders.total_amount exactly)
INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
    (1, 1, 1, 42.00, 42.00),
    (1, 2, 1, 38.50, 38.50),
    (2, 3, 1, 48.00, 48.00),
    (2, 4, 1, 45.00, 45.00),
    (2, 1, 1, 42.00, 42.00),
    (3, 5, 1, 52.00, 52.00),
    (3, 7, 1, 32.00, 32.00),
    (3, 9, 1, 36.00, 36.00),
    (4, 4, 2, 45.00, 90.00),
    (5, 2, 1, 38.50, 38.50),
    (5, 6, 1, 41.00, 41.00),
    (5, 7, 1, 23.50, 23.50),
    (6, 8, 2, 39.00, 78.00),
    (7, 3, 1, 48.00, 48.00),
    (7, 6, 1, 41.00, 41.00);

-- Re-align order 7 and order 8 items cleanly so sums match header totals
UPDATE orders SET total_amount = 89.00 WHERE id = 7;
INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
    (8, 1, 2, 42.00, 84.00);

-- 14 reviews (customers 1 and 2 each have 3+ reviews with rating >= 3; includes low ratings 2)
INSERT INTO reviews (book_id, customer_id, rating, comment, created_at) VALUES
    (1, 1, 5, 'Great practical introduction to PHP and MySQL.', '2026-01-25 10:15:00'),
    (2, 1, 5, 'Essential habits for writing maintainable code.', '2026-01-28 19:20:00'),
    (4, 1, 4, 'Timeless engineering advice.', '2026-05-15 08:45:00'),
    (1, 2, 4, 'Clear examples and well-paced chapters.', '2026-02-20 14:10:00'),
    (3, 2, 5, 'The best book on distributed data concepts.', '2026-02-22 11:05:00'),
    (4, 2, 5, 'Every developer should read this at least once.', '2026-02-26 16:30:00'),
    (6, 2, 3, 'Dense in places, but strong architectural ideas.', '2026-11-18 09:00:00'),
    (5, 3, 4, 'Visual explanations make patterns stick.', '2026-03-30 17:45:00'),
    (7, 3, 2, 'Good index basics, though examples feel brief.', '2026-04-02 20:10:00'),
    (9, 3, 3, 'Solid overview of iterative development.', '2026-04-05 12:00:00'),
    (2, 4, 5, 'Improved how I name functions and classes.', '2026-07-19 15:25:00'),
    (6, 4, 4, 'Practical principles for modular design.', '2026-07-23 18:40:00'),
    (8, 5, 4, 'Handy recipes for modern PHP 8 features.', '2026-10-01 13:15:00'),
    (7, 5, 2, 'A bit dry without more hands-on exercises.', '2026-10-04 21:00:00');
