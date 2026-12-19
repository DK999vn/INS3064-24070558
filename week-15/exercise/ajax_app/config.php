<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 15 - Exercises B & C (AJAX App DB Config)
 * Date: 2026-12-19
 */

function getAjaxDb(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    $dbName = 'ajax_app_db';

    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ');

    if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO products (name, price, stock) VALUES
            ('Laptop Pro 14', 1299.00, 12),
            ('Wireless Mouse', 29.50, 50),
            ('Mechanical Keyboard', 89.00, 24),
            ('USB-C Hub 7-in-1', 45.00, 38),
            ('PHP 8 Cookbook', 39.99, 30),
            ('27-inch 4K Monitor', 349.00, 8)
        ");
    }

    return $pdo;
}
