<section class="card">
    <h1 style="color:#dc2626;"><?= e($title ?? '404 Not Found') ?></h1>
    <p><?= e($message ?? 'The requested page could not be found.') ?></p>
    <a href="<?= e(routeUrl('/products')) ?>" class="btn">&larr; Back to Products</a>
</section>
