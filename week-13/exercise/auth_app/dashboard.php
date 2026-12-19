<?php
require_once __DIR__ . '/config.php';
requireLogin();

$stmt = $pdo->prepare('SELECT id, username, email, role, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => (int) $_SESSION['user_id']]);
$currentUser = $stmt->fetch();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Welcome, <?= e($currentUser['username'] ?? $_SESSION['username']) ?>!</h1>
    <p>You are signed in with role <span class="role-badge role-<?= e($_SESSION['role']) ?>"><?= e($_SESSION['role']) ?></span>.</p>
    <p>
        <strong>Email:</strong> <?= e($currentUser['email'] ?? '') ?><br>
        <strong>Member since:</strong> <?= e($currentUser['created_at'] ?? '') ?>
    </p>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="admin_dashboard.php" class="btn">Open Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
