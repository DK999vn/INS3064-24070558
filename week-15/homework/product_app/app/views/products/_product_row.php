<?php
/** @var array $p */
?>
<tr data-product-id="<?= (int) $p['id'] ?>">
    <td>
        <?php if (!empty($p['image'])): ?>
            <img src="<?= e(uploadUrl($p['image'])) ?>" alt="<?= e($p['name']) ?>" class="table-thumb">
        <?php else: ?>
            <span class="thumb-empty">No Img</span>
        <?php endif; ?>
    </td>
    <td>
        <a href="<?= e(routeUrl('/products/show', ['id' => (int) $p['id']])) ?>"><strong><?= e($p['name']) ?></strong></a>
    </td>
    <td><span class="cat-badge"><?= e($p['category_name'] ?? 'Uncategorized') ?></span></td>
    <td>$<?= number_format((float) $p['price'], 2) ?></td>
    <td class="card-actions">
        <a href="<?= e(routeUrl('/products/show', ['id' => (int) $p['id']])) ?>" class="btn btn-secondary btn-sm">View</a>
        <a href="<?= e(routeUrl('/products/edit', ['id' => (int) $p['id']])) ?>" class="btn btn-sm">Edit</a>
        <a href="<?= e(routeUrl('/products/delete', ['id' => (int) $p['id']])) ?>"
           class="btn btn-danger btn-sm js-delete-product"
           data-id="<?= (int) $p['id'] ?>"
           data-name="<?= e($p['name']) ?>">Delete</a>
    </td>
</tr>
