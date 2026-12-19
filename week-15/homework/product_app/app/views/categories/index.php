<section class="card">
    <div class="page-head">
        <div>
            <h1>Categories</h1>
            <p class="muted">Deleting a category sets related products to <strong>Uncategorized</strong> (<code>ON DELETE SET NULL</code>).</p>
        </div>
        <a href="<?= e(routeUrl('/categories/create')) ?>" class="btn">+ Add Category</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="5">No categories found.</td></tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= (int) $cat['id'] ?></td>
                            <td><strong><?= e($cat['name']) ?></strong></td>
                            <td><?= e($cat['description'] ?: '—') ?></td>
                            <td><?= (int) $cat['product_count'] ?></td>
                            <td class="card-actions">
                                <a href="<?= e(routeUrl('/categories/edit', ['id' => (int) $cat['id']])) ?>" class="btn btn-sm">Edit</a>
                                <a href="<?= e(routeUrl('/categories/delete', ['id' => (int) $cat['id']])) ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
