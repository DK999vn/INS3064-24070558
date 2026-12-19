<?php
$pageTitle = $pageTitle ?? 'Product Management System';
$basePath = appBasePath();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Product App</title>
    <link rel="stylesheet" href="<?= e($basePath) ?>/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= e(routeUrl('/products')) ?>" class="brand">Product App</a>
            <nav class="nav-links">
                <a href="<?= e(routeUrl('/products')) ?>">Products</a>
                <a href="<?= e(routeUrl('/categories')) ?>">Categories</a>
                <a href="<?= e(routeUrl('/products/create')) ?>" class="btn btn-accent btn-sm">+ Add Product</a>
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
            INS3064 &middot; Product Management System (Week 12 MVC) &middot; Dam Trung Kien (24070558)
        </div>
    </footer>
</body>
</html>
