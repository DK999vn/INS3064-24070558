<?php
session_start();
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 10 - Exercises B & C (Full CRUD + Search & Pagination)
 * Date: 2026-12-19
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function getStorePdo(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    $dbName = 'store_db';

    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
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

    return $pdo;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['store_flash'] = ['type' => $type, 'message' => $message];
}

function popFlash(): ?array
{
    $flash = $_SESSION['store_flash'] ?? null;
    unset($_SESSION['store_flash']);
    return $flash;
}

function validateProductInput(array $input): array
{
    $errors = [];
    $name = trim((string) ($input['name'] ?? ''));
    $priceRaw = trim((string) ($input['price'] ?? ''));
    $stockRaw = trim((string) ($input['stock'] ?? '0'));

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }
    if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
        $errors[] = 'Price must be a positive number.';
    }
    if ($stockRaw === '' || !ctype_digit($stockRaw)) {
        $errors[] = 'Stock must be a non-negative whole number.';
    }

    return $errors;
}

$action = (string) ($_GET['action'] ?? 'list');
$errors = [];
$form = ['id' => 0, 'name' => '', 'description' => '', 'price' => '', 'stock' => '0', 'category' => ''];
$dbError = '';

try {
    $pdo = getStorePdo();

    // Handle DELETE (POST only)
    if ($action === 'delete') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            setFlash('error', 'Delete requires a POST request.');
            header('Location: session10_exercise.php');
            exit;
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
            $stmt->execute(['id' => $id]);
            setFlash('success', 'Product deleted successfully.');
        }
        header('Location: session10_exercise.php');
        exit;
    }

    // Handle ADD
    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $form = [
            'id' => 0,
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'stock' => trim((string) ($_POST['stock'] ?? '0')),
            'category' => trim((string) ($_POST['category'] ?? '')),
        ];
        $errors = validateProductInput($form);
        if (empty($errors)) {
            $stmt = $pdo->prepare('
                INSERT INTO products (name, description, price, stock, category)
                VALUES (:name, :description, :price, :stock, :category)
            ');
            $stmt->execute([
                'name' => $form['name'],
                'description' => $form['description'],
                'price' => (float) $form['price'],
                'stock' => (int) $form['stock'],
                'category' => $form['category'],
            ]);
            setFlash('success', 'Product added successfully.');
            header('Location: session10_exercise.php');
            exit;
        }
    }

    // Handle EDIT
    if ($action === 'edit') {
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $existing = $stmt->fetch();

        if (!$existing) {
            setFlash('error', 'Product not found.');
            header('Location: session10_exercise.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form = [
                'id' => $id,
                'name' => trim((string) ($_POST['name'] ?? '')),
                'description' => trim((string) ($_POST['description'] ?? '')),
                'price' => trim((string) ($_POST['price'] ?? '')),
                'stock' => trim((string) ($_POST['stock'] ?? '0')),
                'category' => trim((string) ($_POST['category'] ?? '')),
            ];
            $errors = validateProductInput($form);
            if (empty($errors)) {
                $update = $pdo->prepare('
                    UPDATE products
                    SET name = :name, description = :description, price = :price, stock = :stock, category = :category
                    WHERE id = :id
                ');
                $update->execute([
                    'name' => $form['name'],
                    'description' => $form['description'],
                    'price' => (float) $form['price'],
                    'stock' => (int) $form['stock'],
                    'category' => $form['category'],
                    'id' => $id,
                ]);
                setFlash('success', 'Product updated successfully.');
                header('Location: session10_exercise.php');
                exit;
            }
        } else {
            $form = $existing;
        }
    }

    // Handle LIST with prepared-statement search and pagination
    $search = trim((string) ($_GET['q'] ?? ''));
    $perPage = 10;
    $page = max(1, (int) ($_GET['page'] ?? 1));

    $whereSql = '';
    $params = [];
    if ($search !== '') {
        $whereSql = 'WHERE name LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products {$whereSql}");
    foreach ($params as $key => $val) {
        $countStmt->bindValue($key, $val, PDO::PARAM_STR);
    }
    $countStmt->execute();
    $totalProducts = (int) $countStmt->fetchColumn();
    $totalPages = max(1, (int) ceil($totalProducts / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $listStmt = $pdo->prepare("SELECT id, name, description, price, stock, category FROM products {$whereSql} ORDER BY id ASC LIMIT :offset, :perPage");
    foreach ($params as $key => $val) {
        $listStmt->bindValue($key, $val, PDO::PARAM_STR);
    }
    $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listStmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $listStmt->execute();
    $products = $listStmt->fetchAll();
} catch (PDOException $ex) {
    error_log('Week 10 Ex B/C DB error: ' . $ex->getMessage());
    $dbError = 'Database error occurred. Please check that MySQL is running in XAMPP.';
    $products = [];
    $totalProducts = 0;
    $totalPages = 1;
    $offset = 0;
    $page = 1;
    $search = '';
}

$flash = popFlash();
$fromItem = $totalProducts === 0 ? 0 : $offset + 1;
$toItem = min($offset + count($products), $totalProducts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Products CRUD — Week 10</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 30px 18px; }
        .container { max-width: 1020px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 26px 30px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin: 0 0 12px; color: #0f4c81; }
        .toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 12px; margin-bottom: 16px; align-items: center; }
        .search-form { display: flex; gap: 8px; flex-wrap: wrap; }
        input[type="text"], input[type="number"], textarea { padding: 8px 11px; border: 1px solid #cbd5e1; border-radius: 7px; font-family: inherit; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; box-sizing: border-box; }
        .btn { display: inline-block; padding: 8px 15px; border-radius: 7px; border: none; background: #0f4c81; color: #fff; font-weight: 600; text-decoration: none; cursor: pointer; font-size: 0.92rem; }
        .btn:hover { background: #1d6fa5; }
        .btn-secondary { background: #64748b; }
        .btn-danger { background: #dc2626; }
        .btn-sm { padding: 5px 10px; font-size: 0.85rem; }
        .alert { padding: 11px 15px; border-radius: 8px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f4c81; color: #fff; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .pagination { display: flex; gap: 6px; margin-top: 18px; flex-wrap: wrap; align-items: center; }
        .page-link { padding: 6px 11px; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #0f4c81; font-weight: 600; }
        .page-link.active { background: #0f4c81; color: #fff; border-color: #0f4c81; }
    </style>
</head>
<body>
    <main class="container">
        <h1>Store Products Manager (PDO CRUD)</h1>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error"><?= e($dbError) ?></div>
        <?php endif; ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <h2><?= $action === 'add' ? 'Add New Product' : 'Edit Product #' . (int) $form['id'] ?></h2>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post" action="session10_exercise.php?action=<?= e($action) ?><?= $action === 'edit' ? '&id=' . (int) $form['id'] : '' ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?= e($form['category']) ?>">
                </div>
                <div class="form-group">
                    <label for="price">Price ($) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($form['price']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" min="0" value="<?= e($form['stock']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= e($form['description']) ?></textarea>
                </div>
                <button type="submit" class="btn"><?= $action === 'add' ? 'Create Product' : 'Save Changes' ?></button>
                <a href="session10_exercise.php" class="btn btn-secondary">Cancel</a>
            </form>
        <?php else: ?>
            <div class="toolbar">
                <form method="get" action="session10_exercise.php" class="search-form">
                    <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search products by name...">
                    <button type="submit" class="btn">Search</button>
                    <?php if ($search !== ''): ?>
                        <a href="session10_exercise.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
                <a href="session10_exercise.php?action=add" class="btn">+ Add Product</a>
            </div>

            <p>Showing <strong><?= $fromItem ?>–<?= $toItem ?></strong> of <strong><?= $totalProducts ?></strong> products<?= $search !== '' ? ' for "' . e($search) . '"' : '' ?>.</p>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="6">No products found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= (int) $p['id'] ?></td>
                                <td><strong><?= e($p['name']) ?></strong></td>
                                <td><?= e($p['category']) ?></td>
                                <td>$<?= number_format((float) $p['price'], 2) ?></td>
                                <td><?= (int) $p['stock'] ?></td>
                                <td class="actions">
                                    <a class="btn btn-sm" href="session10_exercise.php?action=edit&id=<?= (int) $p['id'] ?>">Edit</a>
                                    <form method="post" action="session10_exercise.php?action=delete" onsubmit="return confirm('Delete this product?');" style="margin:0;">
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Pagination">
                    <?php $qParam = $search !== '' ? '&q=' . urlencode($search) : ''; ?>
                    <?php if ($page > 1): ?>
                        <a class="page-link" href="session10_exercise.php?page=<?= $page - 1 . $qParam ?>">&laquo; Previous</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a class="page-link<?= $i === $page ? ' active' : '' ?>" href="session10_exercise.php?page=<?= $i . $qParam ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a class="page-link" href="session10_exercise.php?page=<?= $page + 1 . $qParam ?>">Next &raquo;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
