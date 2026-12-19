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
 * +---------------------------------------+----------------+------------------+
 * | book_title                            | isbn           | author_name      |
 * +---------------------------------------+----------------+------------------+
 * | Agile Web Development                 | 978-1680506709 | David Thomas     |
 * | Clean Architecture                    | 978-0134494166 | Robert C. Martin |
 * | Clean Code                            | 978-0132350884 | Robert C. Martin |
 * | Database Internals                    | 978-1492040347 | Martin Kleppmann |
 * | Designing Data-Intensive Applications | 978-1449373320 | Martin Kleppmann |
 * | Head First Design Patterns            | 978-1492078005 | Elisabeth Robson |
 * | Head First Design Patterns            | 978-1492078005 | Eric Freeman     |
 * | Learning PHP, MySQL & JavaScript      | 978-1491918661 | Robin Nixon      |
 * | PHP 8 Cookbook                        | 978-1098121327 | Robin Nixon      |
 * | SQL Performance Explained             | 978-3950307825 | Martin Kleppmann |
 * | The Pragmatic Programmer              | 978-0135957059 | Andrew Hunt      |
 * | The Pragmatic Programmer              | 978-0135957059 | David Thomas     |
 * +---------------------------------------+----------------+------------------+
 * (12 rows)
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
 * +----------+-----------------+------------+---------------------------------------+----------+------------+------------+
 * | order_id | customer_name   | order_date | book_title                            | quantity | unit_price | line_total |
 * +----------+-----------------+------------+---------------------------------------+----------+------------+------------+
 * |        8 | Tran Quoc Bao   | 2026-12-03 | Learning PHP, MySQL & JavaScript      |        2 |      42.00 |      84.00 |
 * |        7 | Nguyen Minh Anh | 2026-11-12 | Clean Architecture                    |        1 |      41.00 |      41.00 |
 * |        7 | Nguyen Minh Anh | 2026-11-12 | Designing Data-Intensive Applications |        1 |      48.00 |      48.00 |
 * |        6 | Pham Gia Huy    | 2026-09-25 | PHP 8 Cookbook                        |        2 |      39.00 |      78.00 |
 * |        5 | Le Thu Ha       | 2026-07-11 | Clean Architecture                    |        1 |      41.00 |      41.00 |
 * |        5 | Le Thu Ha       | 2026-07-11 | Clean Code                            |        1 |      38.50 |      38.50 |
 * |        5 | Le Thu Ha       | 2026-07-11 | SQL Performance Explained             |        1 |      23.50 |      23.50 |
 * |        4 | Dam Trung Kien  | 2026-05-09 | The Pragmatic Programmer              |        2 |      45.00 |      90.00 |
 * |        3 | Tran Quoc Bao   | 2026-03-22 | Agile Web Development                 |        1 |      36.00 |      36.00 |
 * |        3 | Tran Quoc Bao   | 2026-03-22 | Head First Design Patterns            |        1 |      52.00 |      52.00 |
 * |        3 | Tran Quoc Bao   | 2026-03-22 | SQL Performance Explained             |        1 |      32.00 |      32.00 |
 * |        2 | Nguyen Minh Anh | 2026-02-14 | Designing Data-Intensive Applications |        1 |      48.00 |      48.00 |
 * |        2 | Nguyen Minh Anh | 2026-02-14 | Learning PHP, MySQL & JavaScript      |        1 |      42.00 |      42.00 |
 * |        2 | Nguyen Minh Anh | 2026-02-14 | The Pragmatic Programmer              |        1 |      45.00 |      45.00 |
 * |        1 | Dam Trung Kien  | 2026-01-18 | Clean Code                            |        1 |      38.50 |      38.50 |
 * |        1 | Dam Trung Kien  | 2026-01-18 | Learning PHP, MySQL & JavaScript      |        1 |      42.00 |      42.00 |
 * +----------+-----------------+------------+---------------------------------------+----------+------------+------------+
 * (16 rows)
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
 * +---------------------------------------+----------------------+---------------------------------------------+
 * | book_title                            | publisher_name       | categories                                  |
 * +---------------------------------------+----------------------+---------------------------------------------+
 * | Agile Web Development                 | Pragmatic Bookshelf  | Career & Productivity, Web Development      |
 * | Clean Architecture                    | Prentice Hall        | Software Engineering                        |
 * | Clean Code                            | Prentice Hall        | Software Engineering                        |
 * | Database Internals                    | Manning Publications | Databases                                   |
 * | Designing Data-Intensive Applications | O'Reilly Media       | Databases, Software Engineering             |
 * | Head First Design Patterns            | O'Reilly Media       | Design Patterns, Software Engineering       |
 * | Learning PHP, MySQL & JavaScript      | O'Reilly Media       | Databases, Web Development                  |
 * | PHP 8 Cookbook                        | O'Reilly Media       | Web Development                             |
 * | SQL Performance Explained             | Manning Publications | Databases                                   |
 * | The Pragmatic Programmer              | Pragmatic Bookshelf  | Career & Productivity, Software Engineering |
 * +---------------------------------------+----------------------+---------------------------------------------+
 * (10 rows)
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
 * +---------------------------------------+---------------------+---------------+
 * | book_title                            | total_quantity_sold | total_revenue |
 * +---------------------------------------+---------------------+---------------+
 * | Learning PHP, MySQL & JavaScript      |                   4 |        168.00 |
 * | The Pragmatic Programmer              |                   3 |        135.00 |
 * | Designing Data-Intensive Applications |                   2 |         96.00 |
 * | Clean Architecture                    |                   2 |         82.00 |
 * | PHP 8 Cookbook                        |                   2 |         78.00 |
 * | Clean Code                            |                   2 |         77.00 |
 * | SQL Performance Explained             |                   2 |         55.50 |
 * | Head First Design Patterns            |                   1 |         52.00 |
 * | Agile Web Development                 |                   1 |         36.00 |
 * | Database Internals                    |                   0 |          0.00 |
 * +---------------------------------------+---------------------+---------------+
 * (10 rows)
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
 * +------------------+--------------+-------------+
 * | customer_name    | total_orders | total_spent |
 * +------------------+--------------+-------------+
 * | Nguyen Minh Anh  |            2 |      224.00 |
 * | Tran Quoc Bao    |            2 |      204.00 |
 * | Dam Trung Kien   |            2 |      170.50 |
 * | Le Thu Ha        |            1 |      103.00 |
 * | Pham Gia Huy     |            1 |       78.00 |
 * | Hoang Khanh Linh |            0 |        0.00 |
 * +------------------+--------------+-------------+
 * (6 rows)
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
 * +---------------------------------------+-------+
 * | book_title                            | price |
 * +---------------------------------------+-------+
 * | Database Internals                    | 55.00 |
 * | Head First Design Patterns            | 52.00 |
 * | Designing Data-Intensive Applications | 48.00 |
 * | The Pragmatic Programmer              | 45.00 |
 * +---------------------------------------+-------+
 * (4 rows)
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
 * +-------------+---------------------+
 * | author_name | total_quantity_sold |
 * +-------------+---------------------+
 * | Robin Nixon |                   6 |
 * +-------------+---------------------+
 * (1 row)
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
 * +-----------------+--------------------+
 * | customer_name   | qualifying_reviews |
 * +-----------------+--------------------+
 * | Nguyen Minh Anh |                  4 |
 * | Dam Trung Kien  |                  3 |
 * +-----------------+--------------------+
 * (2 rows)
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
 * +---------------------------------------+----------------+----------------------+---------------------+---------------+----------------+--------------+
 * | book_title                            | isbn           | publisher_name       | total_quantity_sold | total_revenue | average_rating | review_count |
 * +---------------------------------------+----------------+----------------------+---------------------+---------------+----------------+--------------+
 * | Learning PHP, MySQL & JavaScript      | 978-1491918661 | O'Reilly Media       |                   4 |        168.00 |           4.50 |            2 |
 * | The Pragmatic Programmer              | 978-0135957059 | Pragmatic Bookshelf  |                   3 |        135.00 |           4.50 |            2 |
 * | Designing Data-Intensive Applications | 978-1449373320 | O'Reilly Media       |                   2 |         96.00 |           5.00 |            1 |
 * | Clean Architecture                    | 978-0134494166 | Prentice Hall        |                   2 |         82.00 |           3.50 |            2 |
 * | PHP 8 Cookbook                        | 978-1098121327 | O'Reilly Media       |                   2 |         78.00 |           4.00 |            1 |
 * | Clean Code                            | 978-0132350884 | Prentice Hall        |                   2 |         77.00 |           5.00 |            2 |
 * | SQL Performance Explained             | 978-3950307825 | Manning Publications |                   2 |         55.50 |           2.00 |            2 |
 * | Head First Design Patterns            | 978-1492078005 | O'Reilly Media       |                   1 |         52.00 |           4.00 |            1 |
 * | Agile Web Development                 | 978-1680506709 | Pragmatic Bookshelf  |                   1 |         36.00 |           3.00 |            1 |
 * | Database Internals                    | 978-1492040347 | Manning Publications |                   0 |          0.00 |           NULL |            0 |
 * +---------------------------------------+----------------+----------------------+---------------------+---------------+----------------+--------------+
 * (10 rows)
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
 * +-----------+------------+-------------+------------------+---------------+
 * | month_num | month_name | order_count | total_items_sold | total_revenue |
 * +-----------+------------+-------------+------------------+---------------+
 * |         1 | January    |           1 |                2 |         80.50 |
 * |         2 | February   |           1 |                3 |        135.00 |
 * |         3 | March      |           1 |                3 |        120.00 |
 * |         4 | April      |           0 |                0 |          0.00 |
 * |         5 | May        |           1 |                2 |         90.00 |
 * |         6 | June       |           0 |                0 |          0.00 |
 * |         7 | July       |           1 |                3 |        103.00 |
 * |         8 | August     |           0 |                0 |          0.00 |
 * |         9 | September  |           1 |                2 |         78.00 |
 * |        10 | October    |           0 |                0 |          0.00 |
 * |        11 | November   |           1 |                2 |         89.00 |
 * |        12 | December   |           1 |                2 |         84.00 |
 * +-----------+------------+-------------+------------------+---------------+
 * (12 rows)
 */
