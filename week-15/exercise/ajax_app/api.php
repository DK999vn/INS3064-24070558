<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/config.php';

try {
    $pdo = getAjaxDb();
    $action = (string) ($_GET['action'] ?? $_POST['action'] ?? 'list');

    if ($action === 'list') {
        $stmt = $pdo->query('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC');
        echo json_encode(['success' => true, 'products' => $stmt->fetchAll()]);
        exit;
    }

    if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $priceRaw = trim((string) ($_POST['price'] ?? ''));
        $stockRaw = trim((string) ($_POST['stock'] ?? '0'));
        $errors = [];

        if ($name === '') {
            $errors[] = 'Name is required.';
        }
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw <= 0) {
            $errors[] = 'Price must be a positive number.';
        }
        if ($stockRaw === '' || !ctype_digit($stockRaw)) {
            $errors[] = 'Stock must be a non-negative integer.';
        }

        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO products (name, price, stock) VALUES (:name, :price, :stock)');
        $stmt->execute([
            'name' => $name,
            'price' => (float) $priceRaw,
            'stock' => (int) $stockRaw,
        ]);
        http_response_code(201);
        echo json_encode(['success' => true, 'id' => (int) $pdo->lastInsertId()]);
        exit;
    }

    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid product ID.']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        echo json_encode(['success' => true]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid action or HTTP method.']);
} catch (PDOException $ex) {
    error_log('AJAX app api.php error: ' . $ex->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error occurred.']);
}
