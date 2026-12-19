<?php
/*
 * Week 11 Exercises B & C — MVC Mini Project Config
 */

function getMvcStorePdo(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `mvc_store` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `mvc_store`');
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            description TEXT
        ) ENGINE=InnoDB
    ');

    if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO products (name, price, stock, description) VALUES
            ('Mechanical Keyboard', 89.00, 18, 'Compact tactile keyboard with aluminum frame.'),
            ('Wireless Mouse', 35.50, 42, 'Lightweight ergonomic wireless mouse.'),
            ('27-inch 4K Monitor', 349.00, 9, 'IPS panel with wide color accuracy.'),
            ('USB-C Docking Station', 64.90, 27, 'Dual-display hub with PD charging.'),
            ('Noise-Canceling Headset', 129.00, 14, 'Comfortable headset for calls and coding.')
        ");
    }

    return $pdo;
}
