<?php
require_once __DIR__ . '/config.php';

$stmt = $pdo->query('
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
');
$products = $stmt->fetchAll();
$flash = popFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager — Week 12</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php" class="brand">Product Manager</a>
        <nav>
            <a href="index.php">Products</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="create.php" class="btn btn-sm" style="background:#0ea5e9;">+ Add Product</a>
        </nav>
    </header>
    <main>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <section class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <div>
                    <h1 style="margin-bottom:4px;">Products</h1>
                    <p style="margin:0; color:#64748b;">Total products: <strong><?= count($products) ?></strong></p>
                </div>
                <a href="create.php" class="btn">+ Add New Product</a>
            </div>
            <table style="margin-top:16px;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="7">No products found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><?= (int) $p['id'] ?></td>
                                <td>
                                    <?php if (!empty($p['image'])): ?>
                                        <img src="uploads/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="thumb">
                                    <?php else: ?>
                                        <div class="thumb-placeholder">No Img</div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= e($p['name']) ?></strong></td>
                                <td><?= e($p['category_name'] ?? 'Uncategorized') ?></td>
                                <td>$<?= number_format((float) $p['price'], 2) ?></td>
                                <td class="<?= (int) $p['stock'] < 10 ? 'low-stock' : '' ?>"><?= (int) $p['stock'] ?></td>
                                <td class="actions">
                                    <a href="edit.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= (int) $p['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
