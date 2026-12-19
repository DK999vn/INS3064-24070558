/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 13 - Homework 13 (Product App + Users Schema)
 * Date: 2026-12-19
 */

DROP DATABASE IF EXISTS product_app;
CREATE DATABASE product_app
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE product_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Demo user: demo / Demo@12345
INSERT INTO users (username, email, password) VALUES
    ('demo', 'demo@example.com', '$2y$10$hwRWfQdLNS2r/rTzmcuph.EWm5KG4BHY1G0nBRJ7j2.rXb9ejrFim');

-- 5 categories
INSERT INTO categories (name, description) VALUES
    ('Electronics', 'Laptops, monitors, tablets, and audio hardware'),
    ('Accessories', 'Keyboards, mice, hubs, and desk gadgets'),
    ('Books', 'Programming, SQL, and web design references'),
    ('Furniture', 'Ergonomic desks, chairs, and lighting'),
    ('Stationery', 'Notebooks, pens, and study supplies');

-- 24 products
INSERT INTO products (name, description, price, category_id) VALUES
    ('Ultrabook Air 13', 'Thin 13-inch laptop with 16GB RAM and 512GB SSD.', 999.00, 1),
    ('Developer Laptop Pro 15', 'High-performance workstation for coding and design.', 1499.00, 1),
    ('27-inch 4K IPS Monitor', 'Wide-gamut display ideal for layout and code.', 379.00, 1),
    ('Wireless ANC Headphones', 'Over-ear Bluetooth headphones with noise canceling.', 189.00, 1),
    ('Compact Tablet 11', 'Great for reading PDFs and sketching wireframes.', 449.00, 1),
    ('USB Condenser Microphone', 'Clear voice capture for tutorials and OBS recordings.', 79.00, 1),
    ('1080p HD Webcam', 'Auto-focus webcam with privacy shutter.', 59.00, 1),
    ('Mechanical Keyboard 75%', 'Hot-swappable tactile switches with PBT keycaps.', 95.00, 2),
    ('Ergonomic Wireless Mouse', 'Quiet click mouse with multi-device Bluetooth.', 39.50, 2),
    ('USB-C Hub 8-in-1', 'HDMI, Ethernet, SD reader, and PD passthrough.', 49.00, 2),
    ('Aluminum Laptop Stand', 'Foldable stand elevating screen to eye level.', 34.00, 2),
    ('XXL Desk Mat', 'Stitched micro-weave mat protecting desk surface.', 22.00, 2),
    ('GaN 65W Charger', 'Compact multi-port USB-C fast charger.', 42.00, 2),
    ('PHP 8 Modern Guide', 'Practical handbook covering OOP, PDO, and security.', 38.00, 3),
    ('MySQL Query Cookbook', 'Hands-on patterns for joins, indexes, and tuning.', 44.00, 3),
    ('Clean Code Edition', 'Principles for writing readable, maintainable software.', 36.00, 3),
    ('Designing Web APIs', 'RESTful endpoints, status codes, and JSON design.', 32.00, 3),
    ('jQuery & AJAX in Action', 'Progressive enhancement and dynamic frontends.', 29.00, 3),
    ('Standing Desk Frame', 'Dual-motor electric height-adjustable frame.', 349.00, 4),
    ('Mesh Ergonomic Chair', 'Breathable lumbar support office chair.', 219.00, 4),
    ('LED Architect Desk Lamp', 'Adjustable color temperature desk lighting.', 46.00, 4),
    ('Dot-Grid Notebook A5', '180-page hardcover notebook for wireframing.', 12.50, 5),
    ('Fine-Liner Pen Set', 'Pack of 10 smudge-free drafting pens.', 15.00, 5),
    ('Sticky Note Pack', 'Assorted pastel notes for sprint planning.', 8.50, 5);
