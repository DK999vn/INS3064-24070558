<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';
$flash = $_SESSION['sec_flash'] ?? '';
unset($_SESSION['sec_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = :u LIMIT 1');
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        generateCSRFToken();
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login — Week 14</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="login.php" class="brand">Secure App</a>
        <nav>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="secure_version.php">Hardened Audit Demo</a>
        </nav>
    </header>
    <main>
        <section class="card narrow">
            <h1>Secure Login</h1>
            <?php if ($flash !== ''): ?><div class="alert alert-success"><?= e($flash) ?></div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <form method="post" action="login.php">
                <?= csrfField() ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn" style="width:100%;">Sign In</button>
            </form>
        </section>
    </main>
    <footer>INS3064 &middot; Week 14 Secure App &middot; Dam Trung Kien (24070558)</footer>
</body>
</html>
