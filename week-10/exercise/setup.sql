/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 10 - Exercise 10 (store_db setup)
 * Date: 2026-12-19
 */

DROP DATABASE IF EXISTS store_db;
CREATE DATABASE store_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE store_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO products (name, description, price, stock, category) VALUES
    ('Laptop Pro 15', '15-inch laptop with 16GB RAM', 1299.99, 10, 'Electronics'),
    ('Wireless Mouse', 'Ergonomic Bluetooth mouse', 29.99, 150, 'Electronics'),
    ('USB-C Hub', '7-in-1 USB-C adapter', 45.00, 80, 'Electronics'),
    ('PHP & MySQL Book', 'Learning PHP, MySQL & JavaScript', 39.99, 50, 'Books'),
    ('JavaScript Guide', 'Modern JavaScript from the start', 34.99, 45, 'Books'),
    ('SQL Cookbook', 'Query solutions and techniques', 49.99, 30, 'Books'),
    ('Standing Desk', 'Electric height-adjustable desk', 399.99, 15, 'Furniture'),
    ('Office Chair', 'Ergonomic mesh back chair', 249.99, 25, 'Furniture'),
    ('Monitor 27"', '4K IPS display', 349.99, 20, 'Electronics'),
    ('Keyboard Mechanical', 'Cherry MX Blue switches', 79.99, 60, 'Electronics'),
    ('Notebook A5', 'Dotted journal notebook', 9.99, 200, 'Stationery'),
    ('Pen Set', 'Premium ballpoint pens (12-pack)', 14.99, 120, 'Stationery'),
    ('Desk Lamp', 'LED desk lamp with dimmer', 35.00, 40, 'Furniture'),
    ('Webcam HD', '1080p USB webcam', 59.99, 35, 'Electronics'),
    ('Backpack', 'Laptop backpack 15.6"', 45.00, 70, 'Accessories');
