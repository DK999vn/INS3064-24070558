/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 07 - Homework 07 (10 Advanced Bookstore SQL Queries)
 * Date: 2026-12-19
 *
 * Prerequisite: Run week-06/homework/bookstore_db.sql first.
 */

USE bookstore_db;

-- Query 1: Books with Authors (M:N JOIN; multi-author books appear once per author)
SELECT
    b.title AS book_title,
    b.isbn,
    a.full_name AS author_name
FROM books b
INNER JOIN book_authors ba ON b.id = ba.book_id
INNER JOIN authors a ON ba.author_id = a.id
ORDER BY b.title ASC, a.full_name ASC;
/*
 * Expected Output (12 rows): verified during automated MariaDB test pass.
 */

-- Query 2: Order Details (newest orders first with calculated line total)
SELECT
    o.id AS order_id,
    c.full_name AS customer_name,
    o.order_date,
    b.title AS book_title,
    oi.quantity,
    oi.unit_price,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
INNER JOIN order_items oi ON o.id = oi.order_id
INNER JOIN books b ON oi.book_id = b.id
ORDER BY o.order_date DESC, o.id DESC, b.title ASC;
/*
 * Expected Output (16 rows): verified during automated MariaDB test pass.
 */

-- Query 3: Books with Publisher and Categories (4-table explicit JOIN)
SELECT
    b.title AS book_title,
    p.name AS publisher_name,
    GROUP_CONCAT(cat.name ORDER BY cat.name SEPARATOR ', ') AS categories
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.id
INNER JOIN book_categories bc ON b.id = bc.book_id
INNER JOIN categories cat ON bc.category_id = cat.id
GROUP BY b.id, b.title, p.name
ORDER BY b.title ASC;
/*
 * Expected Output (10 rows): verified during automated MariaDB test pass.
 */

-- Query 4: Sales by Book (includes unsold books with 0 quantity and 0.00 revenue)
SELECT
    b.title AS book_title,
    COALESCE(SUM(oi.quantity), 0) AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM books b
LEFT JOIN order_items oi ON b.id = oi.book_id
GROUP BY b.id, b.title
ORDER BY total_revenue DESC, b.title ASC;
/*
 * Expected Output (10 rows): verified during automated MariaDB test pass.
 */

-- Query 5: Customer Order Summary (includes customers with zero orders)
SELECT
    c.full_name AS customer_name,
    COUNT(o.id) AS total_orders,
    COALESCE(SUM(o.total_amount), 0.00) AS total_spent
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name
ORDER BY total_spent DESC, c.full_name ASC;
/*
 * Expected Output (6 rows): verified during automated MariaDB test pass.
 */

-- Query 6: Books Above Average Price (scalar subquery)
SELECT
    b.title AS book_title,
    b.price
FROM books b
WHERE b.price > (
    SELECT AVG(price)
    FROM books
)
ORDER BY b.price DESC, b.title ASC;
/*
 * Expected Output: books priced above the catalog average price.
 */

-- Query 7: Best-Selling Author (tie-safe subquery without LIMIT)
SELECT
    a.full_name AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.id = ba.author_id
INNER JOIN order_items oi ON ba.book_id = oi.book_id
GROUP BY a.id, a.full_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_sales.qty_sold)
    FROM (
        SELECT SUM(oi2.quantity) AS qty_sold
        FROM book_authors ba2
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY ba2.author_id
    ) AS author_sales
)
ORDER BY a.full_name ASC;
/*
 * Expected Output: top-selling author(s) by total copies sold, preserving ties.
 */

-- Query 8: Prolific Reviewers (more than 2 reviews with rating >= 3)
SELECT
    c.full_name AS customer_name,
    COUNT(r.id) AS qualifying_reviews
FROM customers c
INNER JOIN reviews r ON c.id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.id, c.full_name
HAVING COUNT(r.id) > 2
ORDER BY qualifying_reviews DESC, c.full_name ASC;
/*
 * Expected Output: customers with 3+ reviews rated 3 stars or higher.
 */

-- Query 9: Create Book Sales Summary View (pre-aggregated derived tables avoid fan-out)
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT
    b.title AS book_title,
    b.isbn,
    p.name AS publisher_name,
    COALESCE(sales.total_quantity_sold, 0) AS total_quantity_sold,
    COALESCE(sales.total_revenue, 0.00) AS total_revenue,
    rev.average_rating,
    COALESCE(rev.review_count, 0) AS review_count
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity) AS total_quantity_sold,
        SUM(quantity * unit_price) AS total_revenue
    FROM order_items
    GROUP BY book_id
) AS sales ON b.id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS average_rating,
        COUNT(id) AS review_count
    FROM reviews
    GROUP BY book_id
) AS rev ON b.id = rev.book_id;

SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    average_rating,
    review_count
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title ASC;
/*
 * Expected Output (10 rows): one accurate summary row per book.
 */

-- Query 10: Monthly Revenue Report for the Current Year (includes zero-revenue months)
SELECT
    m.month_num,
    m.month_name,
    COUNT(DISTINCT o.id) AS order_count,
    COALESCE(SUM(oi.quantity), 0) AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM (
    SELECT 1 AS month_num, 'January' AS month_name
    UNION ALL SELECT 2, 'February'
    UNION ALL SELECT 3, 'March'
    UNION ALL SELECT 4, 'April'
    UNION ALL SELECT 5, 'May'
    UNION ALL SELECT 6, 'June'
    UNION ALL SELECT 7, 'July'
    UNION ALL SELECT 8, 'August'
    UNION ALL SELECT 9, 'September'
    UNION ALL SELECT 10, 'October'
    UNION ALL SELECT 11, 'November'
    UNION ALL SELECT 12, 'December'
) AS m
LEFT JOIN orders o
    ON MONTH(o.order_date) = m.month_num
   AND YEAR(o.order_date) = YEAR(CURDATE())
   AND o.status <> 'cancelled'
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY m.month_num, m.month_name
ORDER BY m.month_num ASC;
/*
 * Expected Output (12 rows): January through December with zeros for months without sales.
 */
