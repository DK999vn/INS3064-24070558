<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 12 - Exercise 12 (Product Manager Config)
 * Date: 2026-12-19
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = 'product_manager_db';

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE
        ) ENGINE=InnoDB
    ');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NULL,
            name VARCHAR(150) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_pm_category
                FOREIGN KEY (category_id) REFERENCES categories(id)
                ON DELETE SET NULL
                ON UPDATE CASCADE
        ) ENGINE=InnoDB
    ');

    if ((int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO categories (name) VALUES ('Electronics'), ('Accessories'), ('Books'), ('Furniture')");
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO products (category_id, name, description, price, stock) VALUES
            (1, 'Ultrabook 14', 'Lightweight laptop for developers', 1199.00, 6),
            (1, '4K Monitor', 'Color-calibrated IPS monitor', 389.00, 14),
            (2, 'Wireless Mouse', 'Silent Bluetooth mouse', 32.50, 48),
            (2, 'Mechanical Keyboard', 'Tactile 75% keyboard', 95.00, 8),
            (3, 'PHP 8 Handbook', 'Modern PHP & PDO patterns', 39.00, 22),
            (4, 'Ergonomic Chair', 'Adjustable lumbar mesh chair', 249.00, 5)
        ");
    }
} catch (PDOException $ex) {
    error_log('Product Manager DB error: ' . $ex->getMessage());
    die('Database connection failed. Please make sure MySQL is running in XAMPP.');
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['pm_flash'] = ['type' => $type, 'message' => $message];
}

function popFlash(): ?array
{
    $flash = $_SESSION['pm_flash'] ?? null;
    unset($_SESSION['pm_flash']);
    return $flash;
}

/**
 * Validate and move an uploaded image using finfo_file(), size limit, and random hex name.
 */
function handleProductImageUpload(array $file, ?string &$error = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Image upload failed with error code ' . (int) $file['error'] . '.';
        return null;
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        $error = 'Image file size must not exceed 2 MB.';
        return null;
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedMime[$mime])) {
        $error = 'Invalid image type. Only JPEG, PNG, GIF, and WebP images are allowed.';
        return null;
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
    $destination = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $error = 'Could not save uploaded image.';
        return null;
    }

    return $filename;
}

function removeUploadedImage(?string $filename): void
{
    if (!$filename) {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($filename);
    if (is_file($path)) {
        unlink($path);
    }
}
