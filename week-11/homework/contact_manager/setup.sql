/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 11 - Homework 11 (Contact Manager MVC Schema)
 * Date: 2026-12-19
 */

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT '',
    group_name VARCHAR(50) NOT NULL DEFAULT 'General',
    notes TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
    ('Nguyen Minh Anh', 'minh.anh@example.com', '0912345001', 'Friends', 'Met during the INS3064 web development lab.'),
    ('Tran Quoc Bao', 'quoc.bao@example.com', '0912345002', 'Work', 'Frontend teammate for the semester project.'),
    ('Le Thu Ha', 'thu.ha@example.com', '0912345003', 'Family', 'Older sister living in Da Nang.'),
    ('Pham Gia Huy', 'gia.huy@example.com', '0912345004', 'Friends', 'Badminton partner on weekends.'),
    ('Hoang Khanh Linh', 'khanh.linh@example.com', '0912345005', 'Work', 'Database design study group leader.'),
    ('Doan Duc Manh', 'duc.manh@example.com', '0912345006', 'General', 'Photography club contact.'),
    ('Vu Ngoc Diep', 'ngoc.diep@example.com', '0912345007', 'Work', 'UI/UX feedback reviewer.'),
    ('Bui Thanh Son', 'thanh.son@example.com', '0912345008', 'Other', 'Campus bookstore manager.');
