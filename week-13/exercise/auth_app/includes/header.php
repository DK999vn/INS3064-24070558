<?php
$pageTitle = $pageTitle ?? 'Auth App';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Auth App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="dashboard.php" class="brand">Auth App</a>
        <nav>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span>Signed in as <strong><?= e($_SESSION['username']) ?></strong> (<?= e($_SESSION['role']) ?>)</span>
                <a href="dashboard.php">Dashboard</a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin_dashboard.php">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
