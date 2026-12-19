<section class="card">
    <h1>Delete Category</h1>
    <div class="alert alert-error">
        Delete category <strong><?= e($category['name']) ?></strong>?
        It currently has <strong><?= (int) $category['product_count'] ?></strong> linked product(s), which will become Uncategorized.
    </div>
    <form method="post" action="<?= e(routeUrl('/categories/delete')) ?>" class="form-actions">
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a href="<?= e(routeUrl('/categories')) ?>" class="btn btn-secondary">Cancel</a>
    </form>
</section>
