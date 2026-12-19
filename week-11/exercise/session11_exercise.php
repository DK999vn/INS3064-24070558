<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 11 - Exercise A (ProductModel Test Runner)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/product_model.php';

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

$results = [];

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `test_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `test_db`');
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ');

    $model = new ProductModel($pdo);

    // 1. Test validation exception with invalid input
    try {
        $model->create(['name' => '   ', 'price' => -10, 'stock' => -2]);
        $results[] = ['label' => 'Validation check', 'status' => 'FAIL', 'detail' => 'Expected exception was not thrown.'];
    } catch (InvalidArgumentException $ex) {
        $results[] = ['label' => 'Validation check (invalid data rejected)', 'status' => 'PASS', 'detail' => $ex->getMessage()];
    }

    // 2. Test create()
    $newId = (int) $model->create(['name' => 'Demo Webcam', 'price' => 49.99, 'stock' => 15]);
    $results[] = ['label' => 'create()', 'status' => 'PASS', 'detail' => "Inserted product ID #{$newId}"];

    // 3. Test findById()
    $found = $model->findById($newId);
    $results[] = ['label' => 'findById()', 'status' => $found ? 'PASS' : 'FAIL', 'detail' => $found ? json_encode($found) : 'Record missing'];

    // 4. Test update()
    $model->update($newId, ['name' => 'Demo Webcam HD', 'price' => 59.99, 'stock' => 12]);
    $updated = $model->findById($newId);
    $results[] = ['label' => 'update()', 'status' => ($updated && $updated['name'] === 'Demo Webcam HD') ? 'PASS' : 'FAIL', 'detail' => json_encode($updated)];

    // 5. Test findAll()
    $all = $model->findAll();
    $results[] = ['label' => 'findAll()', 'status' => 'PASS', 'detail' => 'Total rows in test_db.products: ' . count($all)];

    // 6. Test delete()
    $model->delete($newId);
    $afterDelete = $model->findById($newId);
    $results[] = ['label' => 'delete()', 'status' => !$afterDelete ? 'PASS' : 'FAIL', 'detail' => "Deleted product ID #{$newId}"];
} catch (Throwable $ex) {
    $results[] = ['label' => 'Database Setup', 'status' => 'FAIL', 'detail' => $ex->getMessage()];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise A — ProductModel Test Results</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f4f6fb; color: #1e293b; margin: 0; padding: 32px 20px; }
        .card { max-width: 820px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; color: #0f4c81; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f4c81; color: #fff; }
        .badge { padding: 3px 9px; border-radius: 999px; font-weight: 700; font-size: 0.8rem; }
        .PASS { background: #dcfce7; color: #166534; }
        .FAIL { background: #fee2e2; color: #991b1b; }
        code { word-break: break-word; font-size: 0.86rem; }
    </style>
</head>
<body>
    <main class="card">
        <h1>ProductModel CRUD &amp; Validation Tests</h1>
        <p><a href="mvc_app/index.php">Open MVC Mini Project (Exercises B &amp; C) &rarr;</a></p>
        <table>
            <thead>
                <tr>
                    <th>Test Case</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                    <tr>
                        <td><strong><?= e($r['label']) ?></strong></td>
                        <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                        <td><code><?= e($r['detail']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
