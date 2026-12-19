<section class="card">
    <div class="page-head">
        <div>
            <h1>Products</h1>
            <p class="muted">Showing <?= count($products) ?> of <strong><?= (int) $total ?></strong> products (page <?= (int) $page ?> of <?= (int) $totalPages ?>).</p>
        </div>
        <a href="<?= e(routeUrl('/products/create')) ?>" class="btn">+ Add Product</a>
    </div>

    <form method="get" action="<?= e($_SERVER['SCRIPT_NAME'] ?? 'index.php') ?>" class="filter-bar">
        <input type="hidden" name="route" value="/products">
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search products by name...">
        <select name="category_id">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= ($categoryId !== null && $categoryId === (int) $cat['id']) ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <?php if ($search !== '' || $categoryId !== null): ?>
            <a href="<?= e(routeUrl('/products')) ?>" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($products)): ?>
        <div class="empty-state">No products match your current filter.</div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <article class="product-card">
                    <div class="product-media">
                        <?php if (!empty($p['image'])): ?>
                            <img src="<?= e(uploadUrl($p['image'])) ?>" alt="<?= e($p['name']) ?>">
                        <?php else: ?>
                            <div class="media-placeholder">No Image</div>
                        <?php endif; ?>
                    </div>
                    <div class="product-body">
                        <span class="cat-badge"><?= e($p['category_name'] ?? 'Uncategorized') ?></span>
                        <h2><a href="<?= e(routeUrl('/products/show', ['id' => (int) $p['id']])) ?>"><?= e($p['name']) ?></a></h2>
                        <div class="price">$<?= number_format((float) $p['price'], 2) ?></div>
                        <div class="card-actions">
                            <a href="<?= e(routeUrl('/products/show', ['id' => (int) $p['id']])) ?>" class="btn btn-secondary btn-sm">View</a>
                            <a href="<?= e(routeUrl('/products/edit', ['id' => (int) $p['id']])) ?>" class="btn btn-sm">Edit</a>
                            <a href="<?= e(routeUrl('/products/delete', ['id' => (int) $p['id']])) ?>" class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Product pages">
            <?php
            $baseQuery = [];
            if ($search !== '') {
                $baseQuery['search'] = $search;
            }
            if ($categoryId !== null) {
                $baseQuery['category_id'] = $categoryId;
            }
            ?>
            <?php if ($page > 1): ?>
                <a class="page-link" href="<?= e(routeUrl('/products', array_merge($baseQuery, ['page' => $page - 1]))) ?>">&laquo; Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="page-link<?= $i === $page ? ' active' : '' ?>" href="<?= e(routeUrl('/products', array_merge($baseQuery, ['page' => $i]))) ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a class="page-link" href="<?= e(routeUrl('/products', array_merge($baseQuery, ['page' => $page + 1]))) ?>">Next &raquo;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
