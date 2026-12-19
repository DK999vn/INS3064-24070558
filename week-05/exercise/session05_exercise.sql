/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 05 - Exercise 05 (Exercises A, B, and C)
 * Date: 2026-12-19
 */

-- Self-contained setup for shop_db so this script runs cleanly top-to-bottom
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(80) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    product_name VARCHAR(120) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_shop_products_cat
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name, description) VALUES
    ('Electronics', 'Smartphones, laptops, and tablets'),
    ('Accessories', 'Input devices and adapters'),
    ('Books', 'Programming and SQL references'),
    ('Home Office', 'Desks, chairs, and lighting');

-- ============================================================================
-- EXERCISE A: Basic CRUD Operations
-- ============================================================================

-- 1. INSERT 10 products across categories (including "iPhone 15", "Pro" items, and 1 inactive item)
INSERT INTO products (category_id, product_name, price, stock_qty, is_active) VALUES
    (1, 'iPhone 15', 799.00, 20, 1),
    (1, 'MacBook Pro 14', 1999.00, 7, 1),
    (1, 'iPad Pro 11', 999.00, 12, 1),
    (2, 'Wireless Mouse Pro', 49.99, 55, 1),
    (2, 'USB-C Hub 7-in-1', 45.00, 40, 1),
    (2, 'Mechanical Keyboard', 119.00, 18, 1),
    (3, 'PHP 8 Web Guide', 35.00, 30, 1),
    (3, 'MySQL Cookbook', 48.00, 25, 1),
    (4, 'LED Desk Lamp', 39.00, 4, 1),
    (4, 'Legacy Monitor Stand', 25.00, 0, 0);

-- 2. SELECT products more expensive than $100
SELECT product_id, product_name, price, stock_qty
FROM products
WHERE price > 100.00;

-- 3. SELECT products priced BETWEEN $35 and $120
SELECT product_id, product_name, price
FROM products
WHERE price BETWEEN 35.00 AND 120.00;

-- 4. SELECT products matching LIKE '%Pro%'
SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Pro%';

-- 5. SELECT products in categories IN (1, 4)
SELECT product_id, category_id, product_name, price
FROM products
WHERE category_id IN (1, 4);

-- 6. UPDATE price and stock of iPhone 15
UPDATE products
SET price = 749.00,
    stock_qty = 28
WHERE product_name = 'iPhone 15';

-- 7. DELETE inactive products
DELETE FROM products
WHERE is_active = 0;

-- 8. Final SELECT of remaining active products
SELECT product_id, category_id, product_name, price, stock_qty, is_active
FROM products
ORDER BY product_id ASC;

-- ============================================================================
-- EXERCISE B: Advanced Queries (ORDER BY, LIMIT, OFFSET, Aggregates, GROUP BY, HAVING)
-- ============================================================================

-- 1. Sort products from highest price to lowest
SELECT product_id, product_name, price
FROM products
ORDER BY price DESC;

-- 2. Top 5 most expensive products
SELECT product_id, product_name, price
FROM products
ORDER BY price DESC
LIMIT 5;

-- 3. Pagination example: page 2 (3 rows per page -> LIMIT 3 OFFSET 3)
SELECT product_id, product_name, price
FROM products
ORDER BY product_id ASC
LIMIT 3 OFFSET 3;

-- 4. Partial name search with LIKE
SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Book%' OR product_name LIKE '%Guide%';

-- 5. Count products per category using COUNT() and GROUP BY
SELECT c.category_name, COUNT(p.product_id) AS product_count
FROM categories c
LEFT JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
ORDER BY product_count DESC;

-- 6. Aggregate summary: AVG, MIN, MAX product prices
SELECT
    ROUND(AVG(price), 2) AS avg_price,
    MIN(price) AS min_price,
    MAX(price) AS max_price
FROM products;

-- 7. Total inventory value across all products
SELECT ROUND(SUM(price * stock_qty), 2) AS total_inventory_value
FROM products;

-- 8. Categories with more than 2 products using HAVING
SELECT c.category_name, COUNT(p.product_id) AS product_count
FROM categories c
JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
HAVING COUNT(p.product_id) > 2;

-- ============================================================================
-- EXERCISE C: Business Reporting Queries (Bonus)
-- ============================================================================

-- Report 1: Total inventory value by category
SELECT
    c.category_name,
    COUNT(p.product_id) AS sku_count,
    SUM(p.stock_qty) AS total_units,
    ROUND(SUM(p.price * p.stock_qty), 2) AS inventory_value
FROM categories c
LEFT JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
ORDER BY inventory_value DESC;

-- Report 2: Stock status labels using CASE
SELECT
    product_name,
    stock_qty,
    CASE
        WHEN stock_qty = 0 THEN 'Out of Stock'
        WHEN stock_qty < 10 THEN 'Low Stock'
        WHEN stock_qty < 30 THEN 'Medium Stock'
        ELSE 'In Stock'
    END AS stock_status
FROM products
ORDER BY stock_qty ASC;

-- Report 3: Rank products by price within each category using session variables
SELECT
    category_name,
    product_name,
    price,
    category_rank
FROM (
    SELECT
        c.category_name,
        p.product_name,
        p.price,
        @rank := IF(@prev_cat = c.category_id, @rank + 1, 1) AS category_rank,
        @prev_cat := c.category_id AS cat_tracker
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    CROSS JOIN (SELECT @rank := 0, @prev_cat := 0) AS vars
    ORDER BY c.category_id ASC, p.price DESC
) AS ranked_products;

-- Report 4: Group products into price ranges using CASE
SELECT
    CASE
        WHEN price < 50 THEN 'Budget (< $50)'
        WHEN price <= 200 THEN 'Mid-Range ($50 - $200)'
        ELSE 'Premium (> $200)'
    END AS price_range,
    COUNT(*) AS product_count,
    ROUND(AVG(price), 2) AS avg_price_in_range
FROM products
GROUP BY price_range
ORDER BY avg_price_in_range ASC;

-- Report 5: Admin dashboard summary combining multiple aggregates
SELECT
    COUNT(*) AS total_products,
    SUM(stock_qty) AS total_units_in_stock,
    ROUND(AVG(price), 2) AS average_price,
    ROUND(SUM(price * stock_qty), 2) AS total_inventory_value,
    SUM(CASE WHEN stock_qty < 10 THEN 1 ELSE 0 END) AS low_stock_products
FROM products;

-- Report 6: Top 3 products by calculated inventory value
SELECT
    product_name,
    price,
    stock_qty,
    ROUND(price * stock_qty, 2) AS inventory_value
FROM products
ORDER BY inventory_value DESC
LIMIT 3;
