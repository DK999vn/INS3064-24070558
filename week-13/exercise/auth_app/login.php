<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';
$flash = $_SESSION['auth_flash'] ?? '';
unset($_SESSION['auth_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $remember = !empty($_POST['remember_me']);

    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    $account = $stmt->fetch();

    if ($account && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $account['id'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['role'] = $account['role'];

        if ($remember) {
            issueRememberToken($pdo, (int) $account['id']);
        }

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<section class="card card-narrow">
    <h1>Sign In</h1>
    <?php if ($flash !== ''): ?>
        <div class="alert alert-success"><?= e($flash) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="remember_me" value="1">
                Remember me for 30 days
            </label>
        </div>
        <button type="submit" class="btn" style="width:100%;">Login</button>
    </form>
    <p style="font-size:0.86rem; color:#64748b; margin-top:16px;">
        Demo accounts: <code>admin</code> / <code>admin123</code> (Admin) &middot; <code>student</code> / <code>student123</code> (User)
    </p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
