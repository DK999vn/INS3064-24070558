<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 10 - Exercise A (PDO Connect & Read)
 * Date: 2026-12-19
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = 'store_db';

$products = [];
$dbError = '';

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    // Ensure store_db exists and is seeded for zero-setup demo
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            stock INT DEFAULT 0,
            category VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $pdo->exec("
            INSERT INTO products (name, description, price, stock, category) VALUES
            ('Laptop Pro 15', '15-inch laptop with 16GB RAM', 1299.99, 10, 'Electronics'),
            ('Wireless Mouse', 'Ergonomic Bluetooth mouse', 29.99, 150, 'Electronics'),
            ('USB-C Hub', '7-in-1 USB-C adapter', 45.00, 80, 'Electronics'),
            ('PHP & MySQL Book', 'Learning PHP, MySQL & JavaScript', 39.99, 50, 'Books'),
            ('JavaScript Guide', 'Modern JavaScript from the start', 34.99, 45, 'Books'),
            ('SQL Cookbook', 'Query solutions and techniques', 49.99, 30, 'Books'),
            ('Standing Desk', 'Electric height-adjustable desk', 399.99, 15, 'Furniture'),
            ('Office Chair', 'Ergonomic mesh back chair', 249.99, 25, 'Furniture'),
            ('Monitor 27\"', '4K IPS display', 349.99, 20, 'Electronics'),
            ('Keyboard Mechanical', 'Cherry MX Blue switches', 79.99, 60, 'Electronics'),
            ('Notebook A5', 'Dotted journal notebook', 9.99, 200, 'Stationery'),
            ('Pen Set', 'Premium ballpoint pens (12-pack)', 14.99, 120, 'Stationery'),
            ('Desk Lamp', 'LED desk lamp with dimmer', 35.00, 40, 'Furniture'),
            ('Webcam HD', '1080p USB webcam', 59.99, 35, 'Electronics'),
            ('Backpack', 'Laptop backpack 15.6\"', 45.00, 70, 'Accessories')
        ");
    }

    $stmt = $pdo->query('SELECT id, name, price, stock, category FROM products ORDER BY name ASC');
    $products = $stmt->fetchAll();
} catch (PDOException $ex) {
    error_log('Week 10 Ex A DB error: ' . $ex->getMessage());
    $dbError = 'Unable to connect to the database right now. Please confirm MySQL is running in XAMPP.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise A — PDO Connect &amp; Read</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f4f6fb; color: #1e293b; margin: 0; padding: 32px 20px; }
        .card { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; color: #0f4c81; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; border-radius: 8px; padding: 12px 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f4c81; color: #fff; }
        tbody tr:nth-child(even) { background: #f8fafc; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Store Products (PDO Read)</h1>
        <?php if ($dbError !== ''): ?>
            <div class="error"><?= e($dbError) ?></div>
        <?php elseif (empty($products)): ?>
            <p>No products found.</p>
        <?php else: ?>
            <p>Total products: <strong><?= count($products) ?></strong></p>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int) $p['id'] ?></td>
                            <td><?= e($p['name']) ?></td>
                            <td>$<?= number_format((float) $p['price'], 2) ?></td>
                            <td><?= (int) $p['stock'] ?></td>
                            <td><?= e($p['category']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
