<section class="card">
    <h1>Add Category</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e(routeUrl('/categories/store')) ?>">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="name">Category Name *</label>
            <input type="text" id="name" name="name" value="<?= e($form['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?= e($form['description'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save Category</button>
            <a href="<?= e(routeUrl('/categories')) ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
