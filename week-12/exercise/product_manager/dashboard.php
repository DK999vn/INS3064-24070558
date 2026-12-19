<?php
require_once __DIR__ . '/config.php';

$stats = $pdo->query('
    SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(price * stock), 0) AS total_value,
        COALESCE(AVG(price), 0) AS avg_price,
        SUM(CASE WHEN stock < 10 THEN 1 ELSE 0 END) AS low_stock_count
    FROM products
')->fetch();

$perCategory = $pdo->query('
    SELECT c.name AS category_name, COUNT(p.id) AS product_count, COALESCE(SUM(p.price * p.stock), 0) AS category_value
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id, c.name
    ORDER BY product_count DESC
')->fetchAll();

$lowStock = $pdo->query('
    SELECT id, name, stock, price
    FROM products
    WHERE stock < 10
    ORDER BY stock ASC
')->fetchAll();

$mostExpensive = $pdo->query('
    SELECT p.name, p.price, p.stock, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.price DESC
    LIMIT 1
')->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Product Manager</title>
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
        <h1>Inventory Dashboard</h1>
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Products</div>
                <div class="stat-value"><?= number_format((int) $stats['total_products']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Inventory Value</div>
                <div class="stat-value">$<?= number_format((float) $stats['total_value'], 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Average Price</div>
                <div class="stat-value">$<?= number_format((float) $stats['avg_price'], 2) ?></div>
            </div>
            <div class="stat-card" style="border-left-color:#dc2626;">
                <div class="stat-label">Low Stock Items (&lt; 10)</div>
                <div class="stat-value" style="color:#dc2626;"><?= number_format((int) $stats['low_stock_count']) ?></div>
            </div>
        </section>

        <?php if ($mostExpensive): ?>
            <section class="card">
                <h2>Most Expensive Product</h2>
                <p style="margin:0;">
                    <strong><?= e($mostExpensive['name']) ?></strong>
                    (<?= e($mostExpensive['category_name'] ?? 'Uncategorized') ?>) —
                    <strong>$<?= number_format((float) $mostExpensive['price'], 2) ?></strong>
                    &middot; Stock: <?= (int) $mostExpensive['stock'] ?>
                </p>
            </section>
        <?php endif; ?>

        <section class="card">
            <h2>Products per Category</h2>
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Products</th>
                        <th>Inventory Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($perCategory as $row): ?>
                        <tr>
                            <td><?= e($row['category_name']) ?></td>
                            <td><?= number_format((int) $row['product_count']) ?></td>
                            <td>$<?= number_format((float) $row['category_value'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2>Low Stock Alert (&lt; 10 units)</h2>
            <?php if (empty($lowStock)): ?>
                <p>All products have sufficient stock.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStock as $item): ?>
                            <tr>
                                <td><?= e($item['name']) ?></td>
                                <td>$<?= number_format((float) $item['price'], 2) ?></td>
                                <td class="low-stock"><?= (int) $item['stock'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
