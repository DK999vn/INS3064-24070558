<section class="card" id="ajax-products-page">
    <div class="page-head">
        <div>
            <h1>Products</h1>
            <p class="muted" id="products-summary">Showing <?= count($products) ?> of <strong><?= (int) $total ?></strong> products.</p>
        </div>
        <div class="head-actions">
            <button type="button" id="open-add-modal" class="btn btn-accent">+ Quick Add (AJAX)</button>
            <a href="<?= e(routeUrl('/products/create')) ?>" class="btn btn-secondary">Standard Form</a>
        </div>
    </div>

    <form method="get" action="<?= e($_SERVER['SCRIPT_NAME'] ?? 'index.php') ?>" class="filter-bar" id="product-filter-form">
        <input type="hidden" name="route" value="/products">
        <input type="text" id="search-input" name="search" value="<?= e($search) ?>" placeholder="Live search products (300ms debounce)...">
        <select id="category-filter" name="category_id">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= ($categoryId !== null && $categoryId === (int) $cat['id']) ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <button type="button" id="clear-filters-btn" class="btn btn-secondary">Clear</button>
    </form>

    <div class="table-wrap">
        <table id="products-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="products-tbody">
                <?php if (empty($products)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">No products match your filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <?php require __DIR__ . '/_product_row.php'; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- AJAX Add Product Modal -->
<div class="modal-overlay" id="add-product-modal" role="dialog" aria-modal="true" aria-labelledby="add-modal-title" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h2 id="add-modal-title" style="margin:0;">Add Product (AJAX)</h2>
            <button type="button" class="modal-close" aria-label="Close">&times;</button>
        </div>
        <div id="modal-errors" class="alert alert-error" style="display:none;"></div>
        <form id="ajax-product-form" method="post" action="<?= e(routeUrl('/products/store')) ?>" enctype="multipart/form-data">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-group">
                <label for="modal-name">Product Name *</label>
                <input type="text" id="modal-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="modal-category">Category</label>
                <select id="modal-category" name="category_id">
                    <option value="">-- Uncategorized --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="modal-price">Price ($) *</label>
                <input type="number" id="modal-price" name="price" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label for="modal-image">Image (JPEG, PNG, GIF — max 2 MB)</label>
                <input type="file" id="modal-image" name="image" accept="image/jpeg,image/png,image/gif">
            </div>
            <div class="form-group">
                <label for="modal-description">Description</label>
                <textarea id="modal-description" name="description" rows="3"></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Save Product</button>
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
            </div>
        </form>
    </div>
</div>
