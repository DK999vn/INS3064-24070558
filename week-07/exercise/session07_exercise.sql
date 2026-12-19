/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 07 - Exercise 07 (Exercises A, B, and C)
 * Date: 2026-12-19
 */

-- ============================================================================
-- SETUP: Week 07 shop_db schema and seed data (from Student Handbook)
-- ============================================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    city VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    CONSTRAINT fk_w7_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    CONSTRAINT fk_w7_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_w7_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_w7_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO customers (full_name, email, city) VALUES
    ('An Nguyen', 'an@gmail.com', 'Hanoi'),
    ('Binh Tran', 'binh@gmail.com', 'Hanoi'),
    ('Chi Le', 'chi@gmail.com', 'HCMC'),
    ('Dung Pham', 'dung@gmail.com', 'Da Nang'),
    ('Emi Hoang', 'emi@gmail.com', 'HCMC'),
    ('Giang Vo', 'giang@gmail.com', 'Hue');

INSERT INTO categories (name, slug) VALUES
    ('Electronics', 'electronics'),
    ('Clothing', 'clothing'),
    ('Books', 'books'),
    ('Sports', 'sports'),
    ('Toys', 'toys');

INSERT INTO products (category_id, name, price, stock) VALUES
    (1, 'Laptop', 1200.00, 15),
    (1, 'Smartphone', 800.00, 30),
    (1, 'Headphones', 50.00, 100),
    (2, 'T-Shirt', 15.00, 200),
    (2, 'Jeans', 40.00, 80),
    (2, 'Jacket', 85.00, 40),
    (3, 'PHP Programming', 35.00, 50),
    (3, 'MySQL Cookbook', 45.00, 30),
    (4, 'Football', 25.00, 60),
    (4, 'Tennis Racket', 95.00, 20);

INSERT INTO orders (customer_id, order_date, status) VALUES
    (1, '2024-09-15', 'delivered'),
    (1, '2024-10-01', 'delivered'),
    (2, '2024-09-20', 'shipped'),
    (2, '2024-11-05', 'delivered'),
    (3, '2024-10-10', 'delivered'),
    (3, '2024-10-25', 'pending'),
    (4, '2024-11-01', 'cancelled'),
    (5, '2024-11-10', 'delivered'),
    (5, '2024-11-15', 'shipped'),
    (5, '2024-12-01', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1, 1, 1, 1200.00),
    (1, 3, 2, 50.00),
    (2, 2, 1, 800.00),
    (2, 7, 1, 35.00),
    (3, 4, 3, 15.00),
    (3, 8, 1, 45.00),
    (4, 9, 2, 25.00),
    (5, 1, 1, 1200.00),
    (5, 5, 2, 40.00),
    (6, 6, 1, 85.00),
    (7, 9, 1, 25.00),
    (8, 2, 1, 800.00),
    (8, 10, 1, 95.00),
    (9, 7, 2, 35.00),
    (10, 3, 1, 50.00),
    (10, 4, 5, 15.00);

-- ============================================================================
-- EXERCISE A: JOIN Queries
-- ============================================================================

-- Query 1: Orders with customer info (INNER JOIN -> 10 rows)
SELECT
    o.id AS order_id,
    o.order_date,
    o.status,
    c.full_name,
    c.city
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.id ASC;

-- Query 2: Products with category name (LEFT JOIN keeps uncategorized products)
SELECT
    p.name AS product_name,
    p.price,
    c.name AS category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
ORDER BY p.id ASC;

-- Query 3: Categories with no products (LEFT JOIN + IS NULL -> Toys)
SELECT
    c.id AS category_id,
    c.name AS category_name
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
WHERE p.id IS NULL;

-- Query 4: Detailed order line items across orders, products, and categories
SELECT
    oi.order_id,
    p.name AS product_name,
    c.name AS category_name,
    oi.quantity,
    oi.unit_price,
    (oi.quantity * oi.unit_price) AS line_total
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.id
LEFT JOIN categories c ON p.category_id = c.id
ORDER BY oi.order_id ASC, oi.id ASC;

-- Query 5: Customers and their order count (includes Giang Vo with 0 orders)
SELECT
    c.full_name,
    COUNT(o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name
ORDER BY c.id ASC;

-- Query 6: Products never ordered (LEFT JOIN + IS NULL anti-join)
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.price
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
WHERE oi.id IS NULL;

-- ============================================================================
-- EXERCISE B: Reporting with Aggregate Functions
-- ============================================================================

-- Query 1: Revenue by category (includes all categories; excludes cancelled orders)
SELECT
    c.name AS category_name,
    COALESCE(SUM(CASE WHEN o.status <> 'cancelled' THEN oi.quantity * oi.unit_price ELSE 0 END), 0.00) AS total_revenue
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
LEFT JOIN order_items oi ON p.id = oi.product_id
LEFT JOIN orders o ON oi.order_id = o.id
GROUP BY c.id, c.name
ORDER BY total_revenue DESC;

-- Query 2: Top 5 customers by total spending (non-cancelled orders)
SELECT
    c.full_name,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_spent,
    COUNT(DISTINCT o.id) AS order_count
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id AND o.status <> 'cancelled'
INNER JOIN order_items oi ON o.id = oi.order_id
GROUP BY c.id, c.full_name
ORDER BY total_spent DESC
LIMIT 5;

-- Query 3: Average order value per customer using a derived table
SELECT
    c.full_name,
    COUNT(ot.order_id) AS num_orders,
    ROUND(AVG(ot.order_total), 2) AS avg_order_value
FROM customers c
INNER JOIN (
    SELECT
        o.id AS order_id,
        o.customer_id,
        SUM(oi.quantity * oi.unit_price) AS order_total
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    WHERE o.status <> 'cancelled'
    GROUP BY o.id, o.customer_id
) AS ot ON c.id = ot.customer_id
GROUP BY c.id, c.full_name
ORDER BY avg_order_value DESC;

-- Query 4: Monthly revenue report (excludes cancelled orders)
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price) AS monthly_revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status <> 'cancelled'
GROUP BY month
ORDER BY month ASC;

-- Query 5: Categories with average product price greater than $50 (HAVING)
SELECT
    c.name AS category_name,
    ROUND(AVG(p.price), 2) AS avg_price,
    COUNT(p.id) AS product_count
FROM categories c
INNER JOIN products p ON c.id = p.category_id
GROUP BY c.id, c.name
HAVING AVG(p.price) > 50.00
ORDER BY avg_price DESC;

-- ============================================================================
-- EXERCISE C: Complex Queries (Bonus)
-- ============================================================================

-- Query 1: Month-over-month revenue growth using CTE and LAG() window function
WITH monthly_revenue AS (
    SELECT
        DATE_FORMAT(o.order_date, '%Y-%m') AS month,
        SUM(oi.quantity * oi.unit_price) AS revenue
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    WHERE o.status <> 'cancelled'
    GROUP BY month
)
SELECT
    month,
    revenue AS monthly_revenue,
    LAG(revenue) OVER (ORDER BY month) AS prev_month_revenue,
    ROUND(
        (revenue - LAG(revenue) OVER (ORDER BY month))
        / NULLIF(LAG(revenue) OVER (ORDER BY month), 0) * 100,
        1
    ) AS growth_pct
FROM monthly_revenue
ORDER BY month ASC;

-- Query 2: Customers who bought from EVERY category (relational division)
-- Policy: cancelled orders are excluded so only valid purchases count.
-- Note: Since 'Toys' has zero products, this correctly returns 0 rows.
SELECT
    c.id AS customer_id,
    c.full_name
FROM customers c
WHERE NOT EXISTS (
    SELECT cat.id
    FROM categories cat
    WHERE NOT EXISTS (
        SELECT 1
        FROM orders o
        INNER JOIN order_items oi ON o.id = oi.order_id
        INNER JOIN products p ON oi.product_id = p.id
        WHERE o.customer_id = c.id
          AND o.status <> 'cancelled'
          AND p.category_id = cat.id
    )
);
