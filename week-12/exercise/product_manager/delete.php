<?php
require_once __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $del->execute(['id' => $id]);
    if (!empty($product['image'])) {
        removeUploadedImage($product['image']);
    }
    setFlash('success', 'Product deleted successfully!');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product — Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php" class="brand">Product Manager</a>
        <nav>
            <a href="index.php">Products</a>
            <a href="dashboard.php">Dashboard</a>
        </nav>
    </header>
    <main>
        <section class="card">
            <h1>Delete Product</h1>
            <div class="alert alert-error">
                Are you sure you want to delete <strong><?= e($product['name']) ?></strong>?
            </div>
            <form method="post" action="delete.php?id=<?= (int) $id ?>">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <button type="submit" class="btn btn-danger">Confirm Delete</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>
