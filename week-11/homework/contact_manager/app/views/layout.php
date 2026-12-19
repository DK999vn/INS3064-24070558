<?php
$pageTitle = $pageTitle ?? 'Contact Manager';
$baseDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/public/index.php')), '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Contact Manager MVC</title>
    <link rel="stylesheet" href="<?= e($baseDir) ?>/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= e(routeUrl('/')) ?>" class="brand">Contact Manager <small>MVC</small></a>
            <nav>
                <a href="<?= e(routeUrl('/')) ?>">All Contacts</a>
                <a href="<?= e(routeUrl('/create')) ?>" class="btn btn-sm">+ Add Contact</a>
            </nav>
        </div>
    </header>
    <main class="container main-content">
        <?php if (!empty($_SESSION['flash'])): ?>
            <?php
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            ?>
            <div class="alert alert-<?= e($flash['type'] ?? 'success') ?>"><?= e($flash['message'] ?? '') ?></div>
        <?php endif; ?>
        <?php
        if (!empty($viewFile) && is_file($viewFile)) {
            require $viewFile;
        }
        ?>
    </main>
    <footer class="site-footer">
        <div class="container">
            INS3064 &middot; Contact Manager (OOP + MVC) &middot; Dam Trung Kien (24070558)
        </div>
    </footer>
</body>
</html>
