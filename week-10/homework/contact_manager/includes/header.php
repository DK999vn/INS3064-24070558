<?php
$pageTitle = $pageTitle ?? 'Contact Manager';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">Contact Manager</a>
            <nav>
                <a href="index.php">All Contacts</a>
                <a href="add.php" class="btn btn-sm">+ Add Contact</a>
            </nav>
        </div>
    </header>
    <main class="container main-content">
        <?php if (!empty($_SESSION['message'])): ?>
            <?php
            $msgType = $_SESSION['message_type'] ?? 'success';
            $msgText = $_SESSION['message'];
            unset($_SESSION['message'], $_SESSION['message_type']);
            ?>
            <div class="alert alert-<?= e($msgType) ?>"><?= e($msgText) ?></div>
        <?php endif; ?>
