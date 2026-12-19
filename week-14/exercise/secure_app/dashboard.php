<?php
require_once __DIR__ . '/config.php';
requireLogin();

$stmt = $pdo->prepare('SELECT id, username, email, bio, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => (int) $_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Secure App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="dashboard.php" class="brand">Secure App</a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="uploads_form.php">Secure Upload</a>
            <a href="secure_version.php">Audit Demo</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <section class="card">
            <h1>Welcome, <?= e($user['username'] ?? '') ?></h1>
            <p>
                <strong>Email:</strong> <?= e($user['email'] ?? '') ?><br>
                <strong>Account created:</strong> <?= e($user['created_at'] ?? '') ?>
            </p>
            <p>All forms in this application are protected by CSRF tokens verified with <code>hash_equals()</code>, prepared statements (<code>ATTR_EMULATE_PREPARES = false</code>), strict output escaping, and HTTP security headers.</p>
            <a href="uploads_form.php" class="btn">Open Secure File Upload</a>
        </section>
    </main>
    <footer>INS3064 &middot; Week 14 Secure App &middot; Dam Trung Kien (24070558)</footer>
</body>
</html>
