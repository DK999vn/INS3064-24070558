<?php
function mvcSortLink(string $key, string $label, string $activeSort, string $activeDir, string $search): string
{
    $nextDir = ($activeSort === $key && $activeDir === 'ASC') ? 'desc' : 'asc';
    $arrow = '';
    if ($activeSort === $key) {
        $arrow = $activeDir === 'ASC' ? ' ▲' : ' ▼';
    }
    $query = ['sort' => $key, 'dir' => $nextDir];
    if ($search !== '') {
        $query['q'] = $search;
    }
    return '<a href="' . e(routeUrl('/', $query)) . '">' . e($label . $arrow) . '</a>';
}
?>
<section class="card">
    <h1>Contacts Directory</h1>
    <p class="muted">
        Total contacts shown: <strong><?= count($contacts) ?></strong>
        <?= $search !== '' ? ' matching "' . e($search) . '"' : '' ?>
    </p>

    <div class="toolbar">
        <form method="get" action="<?= e($_SERVER['SCRIPT_NAME'] ?? 'index.php') ?>" class="search-form">
            <input type="hidden" name="route" value="/">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <input type="hidden" name="dir" value="<?= e(strtolower($dir)) ?>">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search by name or email...">
            <button type="submit" class="btn">Search</button>
            <?php if ($search !== ''): ?>
                <a href="<?= e(routeUrl('/')) ?>" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
        <a href="<?= e(routeUrl('/create')) ?>" class="btn">+ Add New Contact</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th><?= mvcSortLink('name', 'Name', $sort, $dir, $search) ?></th>
                    <th><?= mvcSortLink('email', 'Email', $sort, $dir, $search) ?></th>
                    <th><?= mvcSortLink('phone', 'Phone', $sort, $dir, $search) ?></th>
                    <th><?= mvcSortLink('group_name', 'Group', $sort, $dir, $search) ?></th>
                    <th><?= mvcSortLink('created_at', 'Created At', $sort, $dir, $search) ?></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:24px; color:#64748b;">No contacts found.</td></tr>
                <?php else: ?>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong><?= e($contact['name']) ?></strong></td>
                            <td><?= e($contact['email']) ?></td>
                            <td><?= e($contact['phone'] ?: '—') ?></td>
                            <td><span class="group-badge"><?= e($contact['group_name']) ?></span></td>
                            <td><?= e(date('d M Y, H:i', strtotime($contact['created_at']))) ?></td>
                            <td class="actions">
                                <a href="<?= e(routeUrl('/edit', ['id' => (int) $contact['id']])) ?>" class="btn btn-sm">Edit</a>
                                <a href="<?= e(routeUrl('/delete', ['id' => (int) $contact['id']])) ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
