<?php
require_once __DIR__ . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method Not Allowed');
}

verifyCSRF();

$file = $_FILES['product_image'] ?? null;
if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    $_SESSION['upload_flash'] = ['type' => 'error', 'message' => 'Upload failed or no file was selected.'];
    header('Location: uploads_form.php');
    exit;
}

if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
    $_SESSION['upload_flash'] = ['type' => 'error', 'message' => 'File exceeds the 2 MB size limit.'];
    header('Location: uploads_form.php');
    exit;
}

$allowedMimeToExt = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png' => ['png'],
    'image/gif' => ['gif'],
    'image/webp' => ['webp'],
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
if (!isset($allowedMimeToExt[$mime]) || !in_array($ext, $allowedMimeToExt[$mime], true)) {
    $_SESSION['upload_flash'] = ['type' => 'error', 'message' => 'Invalid file type or mismatched extension.'];
    header('Location: uploads_form.php');
    exit;
}

$storedDir = __DIR__ . '/secure_uploads';
if (!is_dir($storedDir)) {
    mkdir($storedDir, 0755, true);
}

$storedName = bin2hex(random_bytes(16)) . '.' . $allowedMimeToExt[$mime][0];
$destination = $storedDir . '/' . $storedName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    $_SESSION['upload_flash'] = ['type' => 'error', 'message' => 'Could not save uploaded file.'];
    header('Location: uploads_form.php');
    exit;
}

$stmt = $pdo->prepare('
    INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size)
    VALUES (:uid, :orig, :stored, :mime, :size)
');
$stmt->execute([
    'uid' => (int) $_SESSION['user_id'],
    'orig' => basename((string) $file['name']),
    'stored' => $storedName,
    'mime' => $mime,
    'size' => (int) $file['size'],
]);

$_SESSION['upload_flash'] = ['type' => 'success', 'message' => 'Image uploaded securely!'];
header('Location: uploads_form.php');
exit;
