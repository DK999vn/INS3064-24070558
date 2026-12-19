<section class="card">
    <h1>Delete Product</h1>
    <div class="alert alert-error">
        Are you sure you want to delete <strong><?= e($product['name']) ?></strong>? This action cannot be undone.
    </div>
    <form method="post" action="<?= e(routeUrl('/products/delete')) ?>" class="form-actions">
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a href="<?= e(routeUrl('/products')) ?>" class="btn btn-secondary">Cancel</a>
    </form>
</section>
