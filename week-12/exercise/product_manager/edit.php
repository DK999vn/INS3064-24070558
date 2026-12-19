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

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$categoryIds = array_map('intval', array_column($categories, 'id'));
$errors = [];
$form = $product;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim((string) ($_POST['name'] ?? ''));
    $form['category_id'] = (string) ($_POST['category_id'] ?? '');
    $form['price'] = trim((string) ($_POST['price'] ?? ''));
    $form['stock'] = trim((string) ($_POST['stock'] ?? '0'));
    $form['description'] = trim((string) ($_POST['description'] ?? ''));

    if ($form['name'] === '') {
        $errors[] = 'Product name is required.';
    }
    if ($form['price'] === '' || !is_numeric($form['price']) || (float) $form['price'] <= 0) {
        $errors[] = 'Price must be greater than 0.';
    }
    if ($form['stock'] === '' || !ctype_digit($form['stock'])) {
        $errors[] = 'Stock must be a non-negative integer.';
    }
    $catId = $form['category_id'] === '' ? null : (int) $form['category_id'];
    if ($catId !== null && !in_array($catId, $categoryIds, true)) {
        $errors[] = 'Selected category does not exist.';
    }

    $uploadError = null;
    $newImage = null;
    if (isset($_FILES['image'])) {
        $newImage = handleProductImageUpload($_FILES['image'], $uploadError);
        if ($uploadError !== null) {
            $errors[] = $uploadError;
        }
    }

    if (empty($errors)) {
        $finalImage = $newImage ?? $product['image'];
        $update = $pdo->prepare('
            UPDATE products
            SET category_id = :category_id, name = :name, description = :description, price = :price, stock = :stock, image = :image
            WHERE id = :id
        ');
        $update->execute([
            'category_id' => $catId,
            'name' => $form['name'],
            'description' => $form['description'],
            'price' => (float) $form['price'],
            'stock' => (int) $form['stock'],
            'image' => $finalImage,
            'id' => $id,
        ]);
        if ($newImage !== null && !empty($product['image'])) {
            removeUploadedImage($product['image']);
        }
        setFlash('success', 'Product updated successfully!');
        header('Location: index.php');
        exit;
    } elseif ($newImage !== null) {
        removeUploadedImage($newImage);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product — Product Manager</title>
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
            <h1>Edit Product</h1>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post" action="edit.php?id=<?= (int) $id ?>" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">-- Uncategorized --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (string) $form['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price ($) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($form['price']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stock Quantity *</label>
                    <input type="number" id="stock" name="stock" min="0" value="<?= e($form['stock']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="image">Replace Image (optional)</label>
                    <?php if (!empty($product['image'])): ?>
                        <div style="margin-bottom:8px;">
                            <img src="uploads/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" class="thumb" style="width:80px;height:80px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= e($form['description']) ?></textarea>
                </div>
                <button type="submit" class="btn">Update Product</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>
