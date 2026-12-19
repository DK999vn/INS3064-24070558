<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 14 - Exercise C (Hardened Replacement for vulnerable.php)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/config.php';

$searchResults = [];
$searchQuery = '';
$notice = '';
$noticeType = 'success';

// ===== SEARCH FEATURE (PDO prepared statement + escaped output) =====
if (isset($_GET['q'])) {
    $searchQuery = trim((string) $_GET['q']);
    $stmt = $pdo->prepare('SELECT id, username, email FROM users WHERE username LIKE :q ORDER BY username ASC LIMIT 50');
    $stmt->execute(['q' => '%' . $searchQuery . '%']);
    $searchResults = $stmt->fetchAll();
}

// ===== LOGIN FEATURE (CSRF + prepared statement + password_verify + session regeneration) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    verifyCSRF();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        generateCSRFToken();
        $notice = 'Welcome back, ' . $user['username'] . '!';
    } else {
        $noticeType = 'error';
        $notice = 'Invalid username or password.';
    }
}

// ===== PROFILE UPDATE (auth + CSRF + prepared statement + XSS escaping) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_bio'])) {
    requireLogin();
    verifyCSRF();
    $bio = trim((string) ($_POST['bio'] ?? ''));
    $stmt = $pdo->prepare('UPDATE users SET bio = :bio WHERE id = :id');
    $stmt->execute(['bio' => $bio, 'id' => (int) $_SESSION['user_id']]);
    $notice = 'Bio updated! You wrote: ' . $bio;
}

// ===== SECURE AVATAR UPLOAD (auth + CSRF + size/MIME/ext checks + random name + protected dir) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    requireLogin();
    verifyCSRF();
    $file = $_FILES['avatar'];
    $allowed = ['image/jpeg' => ['jpg', 'jpeg'], 'image/png' => ['png'], 'image/gif' => ['gif'], 'image/webp' => ['webp']];

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $noticeType = 'error';
        $notice = 'Upload failed.';
    } elseif (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        $noticeType = 'error';
        $notice = 'Avatar must be 2 MB or smaller.';
    } else {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));

        if (!isset($allowed[$mime]) || !in_array($ext, $allowed[$mime], true) || @getimagesize($file['tmp_name']) === false) {
            $noticeType = 'error';
            $notice = 'Only valid image files are permitted.';
        } else {
            $dir = __DIR__ . '/secure_uploads';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $stored = bin2hex(random_bytes(16)) . '.' . $allowed[$mime][0];
            if (move_uploaded_file($file['tmp_name'], $dir . '/' . $stored)) {
                $stmt = $pdo->prepare('
                    INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size)
                    VALUES (:uid, :orig, :stored, :mime, :size)
                ');
                $stmt->execute([
                    'uid' => (int) $_SESSION['user_id'],
                    'orig' => basename((string) $file['name']),
                    'stored' => $stored,
                    'mime' => $mime,
                    'size' => (int) $file['size'],
                ]);
                $notice = 'Avatar uploaded safely as ' . basename((string) $file['name']);
            } else {
                $noticeType = 'error';
                $notice = 'Unable to store avatar file.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hardened Version — Week 14 Audit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="dashboard.php" class="brand">Secure App</a>
        <nav>
            <a href="login.php">Login</a>
            <a href="uploads_form.php">Uploads</a>
        </nav>
    </header>
    <main>
        <section class="card">
            <h1>Hardened Version of <code>vulnerable.php</code></h1>
            <?php if ($notice !== ''): ?>
                <div class="alert alert-<?= e($noticeType) ?>"><?= e($notice) ?></div>
            <?php endif; ?>

            <h2>Search Users</h2>
            <form method="get" action="secure_version.php" style="display:flex; gap:8px;">
                <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Search by username...">
                <button type="submit" class="btn">Search</button>
            </form>
            <?php if (isset($_GET['q'])): ?>
                <p>Results for: <strong><?= e($searchQuery) ?></strong> (<?= count($searchResults) ?>)</p>
                <?php foreach ($searchResults as $row): ?>
                    <div><strong><?= e($row['username']) ?></strong> — <?= e($row['email']) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <?php if (!empty($_SESSION['user_id'])): ?>
            <section class="card">
                <h2>Update Bio (CSRF + Prepared Statement)</h2>
                <form method="post" action="secure_version.php">
                    <?= csrfField() ?>
                    <div class="form-group">
                        <label for="bio">Bio</label>
                        <textarea id="bio" name="bio" rows="2"></textarea>
                    </div>
                    <button type="submit" name="update_bio" value="1" class="btn">Update Bio</button>
                </form>
            </section>
        <?php endif; ?>
    </main>
    <footer>INS3064 &middot; Week 14 Security Audit &middot; Dam Trung Kien (24070558)</footer>
</body>
</html>
