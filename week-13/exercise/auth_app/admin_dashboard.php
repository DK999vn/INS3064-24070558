<?php
require_once __DIR__ . '/config.php';
requireRole('admin');

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = (int) ($_POST['user_id'] ?? 0);
    $newRole = (string) ($_POST['role'] ?? 'user');
    if ($targetId > 0 && in_array($newRole, ['user', 'admin'], true)) {
        $upd = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        $upd->execute(['role' => $newRole, 'id' => $targetId]);
        if ($targetId === (int) $_SESSION['user_id']) {
            $_SESSION['role'] = $newRole;
        }
        $message = 'User role updated successfully.';
    }
}

$users = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();
$totalAdmins = count(array_filter($users, fn($u) => $u['role'] === 'admin'));

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Admin Panel — User Management</h1>
    <p>Total users: <strong><?= count($users) ?></strong> &middot; Admins: <strong><?= $totalAdmins ?></strong></p>
    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Change Role</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u['id'] ?></td>
                    <td><strong><?= e($u['username']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="role-badge role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                    <td>
                        <form method="post" action="admin_dashboard.php" style="display:flex; gap:6px; align-items:center;">
                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                            <select name="role" style="width:auto;">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button type="submit" class="btn btn-sm">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
