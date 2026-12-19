<?php
require_once __DIR__ . '/config.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM uploaded_files WHERE id = :id AND user_id = :uid LIMIT 1');
$stmt->execute(['id' => $id, 'uid' => (int) $_SESSION['user_id']]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    die('404 File Not Found');
}

$path = __DIR__ . '/secure_uploads/' . basename($record['stored_name']);
if (!is_file($path)) {
    http_response_code(404);
    die('404 File Not Found');
}

header('Content-Type: ' . $record['mime_type']);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
