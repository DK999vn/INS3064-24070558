<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 10 - Homework 10 (Contact List, Search & Sort)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/config.php';

$search = trim((string) filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW));
$sortKey = (string) ($_GET['sort'] ?? 'name');
$dirInput = strtolower((string) ($_GET['dir'] ?? 'asc'));
$direction = $dirInput === 'desc' ? 'DESC' : 'ASC';

// Strict allowlist for dynamic ORDER BY column names
$allowedSortColumns = [
    'name' => 'name',
    'email' => 'email',
    'phone' => 'phone',
    'group_name' => 'group_name',
    'created_at' => 'created_at',
];
$sortColumn = $allowedSortColumns[$sortKey] ?? 'name';
$effectiveSortKey = array_key_exists($sortKey, $allowedSortColumns) ? $sortKey : 'name';

$sql = 'SELECT id, name, email, phone, group_name, notes, created_at FROM contacts';
$params = [];

if ($search !== '') {
    $sql .= ' WHERE name LIKE :search_name OR email LIKE :search_email';
    $params['search_name'] = '%' . $search . '%';
    $params['search_email'] = '%' . $search . '%';
}

$sql .= " ORDER BY {$sortColumn} {$direction}, id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

function sortLink(string $key, string $label, string $activeKey, string $activeDir, string $search): string
{
    $nextDir = ($activeKey === $key && $activeDir === 'ASC') ? 'desc' : 'asc';
    $indicator = '';
    if ($activeKey === $key) {
        $indicator = $activeDir === 'ASC' ? ' ▲' : ' ▼';
    }
    $query = ['sort' => $key, 'dir' => $nextDir];
    if ($search !== '') {
        $query['q'] = $search;
    }
    $href = 'index.php?' . http_build_query($query);
    return '<a href="' . e($href) . '">' . e($label . $indicator) . '</a>';
}

$pageTitle = 'All Contacts';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Contacts Directory</h1>
    <p style="margin: 0; color: #64748b;">
        Total contacts shown: <strong><?= count($contacts) ?></strong>
        <?= $search !== '' ? ' matching "' . e($search) . '"' : '' ?>
    </p>

    <div class="toolbar">
        <form method="get" action="index.php" class="search-form">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search by name or email...">
            <input type="hidden" name="sort" value="<?= e($effectiveSortKey) ?>">
            <input type="hidden" name="dir" value="<?= e(strtolower($direction)) ?>">
            <button type="submit" class="btn">Search</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
        <a href="add.php" class="btn">+ Add New Contact</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th><?= sortLink('name', 'Name', $effectiveSortKey, $direction, $search) ?></th>
                    <th><?= sortLink('email', 'Email', $effectiveSortKey, $direction, $search) ?></th>
                    <th><?= sortLink('phone', 'Phone', $effectiveSortKey, $direction, $search) ?></th>
                    <th><?= sortLink('group_name', 'Group', $effectiveSortKey, $direction, $search) ?></th>
                    <th><?= sortLink('created_at', 'Created At', $effectiveSortKey, $direction, $search) ?></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b; padding: 24px;">
                            No contacts found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong><?= e($contact['name']) ?></strong></td>
                            <td><?= e($contact['email']) ?></td>
                            <td><?= e($contact['phone'] ?: '—') ?></td>
                            <td><span class="group-badge"><?= e($contact['group_name']) ?></span></td>
                            <td><?= e(date('d M Y, H:i', strtotime($contact['created_at']))) ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= (int) $contact['id'] ?>" class="btn btn-sm">Edit</a>
                                <a href="delete.php?id=<?= (int) $contact['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
