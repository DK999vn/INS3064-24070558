<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/config.php';

try {
    $pdo = getAjaxDb();
    $query = trim((string) ($_GET['q'] ?? ''));

    if ($query === '') {
        $stmt = $pdo->query('SELECT id, name, price, stock, created_at FROM products ORDER BY id DESC');
        $products = $stmt->fetchAll();
    } else {
        $stmt = $pdo->prepare('SELECT id, name, price, stock, created_at FROM products WHERE name LIKE :query ORDER BY id DESC');
        $stmt->execute(['query' => '%' . $query . '%']);
        $products = $stmt->fetchAll();
    }

    echo json_encode([
        'success' => true,
        'products' => $products,
        'count' => count($products),
    ]);
} catch (PDOException $ex) {
    error_log('AJAX search.php error: ' . $ex->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Search failed due to a server error.']);
}
