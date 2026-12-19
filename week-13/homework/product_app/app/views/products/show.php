<section class="card">
    <div class="detail-grid">
        <div class="detail-media">
            <?php if (!empty($product['image'])): ?>
                <img src="<?= e(uploadUrl($product['image'])) ?>" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <div class="media-placeholder tall">No Image</div>
            <?php endif; ?>
        </div>
        <div>
            <span class="cat-badge"><?= e($product['category_name'] ?? 'Uncategorized') ?></span>
            <h1><?= e($product['name']) ?></h1>
            <div class="price large">$<?= number_format((float) $product['price'], 2) ?></div>
            <p><?= nl2br(e($product['description'] ?: 'No description provided.')) ?></p>
            <p class="muted" style="font-size:0.88rem;">
                Created: <?= e($product['created_at']) ?><br>
                Updated: <?= e($product['updated_at']) ?>
            </p>
            <div class="form-actions">
                <a href="<?= e(routeUrl('/products/edit', ['id' => (int) $product['id']])) ?>" class="btn">Edit</a>
                <a href="<?= e(routeUrl('/products/delete', ['id' => (int) $product['id']])) ?>" class="btn btn-danger">Delete</a>
                <a href="<?= e(routeUrl('/products')) ?>" class="btn btn-secondary">&larr; Back</a>
            </div>
        </div>
    </div>
</section>
