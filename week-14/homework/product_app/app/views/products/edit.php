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
    <form method="post" action="<?= e(routeUrl('/products/update')) ?>" enctype="multipart/form-data">
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) ($form['id'] ?? 0) ?>">
        <div class="form-group">
            <label for="name">Product Name *</label>
            <input type="text" id="name" name="name" value="<?= e($form['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">-- Uncategorized --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) ($form['category_id'] ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="price">Price ($) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($form['price'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="image">Replace Image (optional — JPEG, PNG, GIF, max 2 MB)</label>
            <?php if (!empty($form['image'])): ?>
                <img src="<?= e(uploadUrl($form['image'])) ?>" alt="<?= e($form['name']) ?>" class="preview-img">
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= e($form['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Update Product</button>
            <a href="<?= e(routeUrl('/products')) ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
