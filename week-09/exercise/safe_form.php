<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 09 - Exercise A (Safe Form Processing with Try-Catch)
 * Date: 2026-12-19
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$username = '';
$email = '';
$status = '';
$message = '';
$processLog = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    try {
        if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
            throw new Exception('All fields are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }

        if (strlen($password) < 8) {
            throw new Exception('Password must be at least 8 characters.');
        }

        if ($password !== $confirmPassword) {
            throw new Exception('Passwords do not match.');
        }

        // Simulate duplicate username check
        if (strtolower($username) === 'admin') {
            throw new Exception("Username 'admin' is already taken.");
        }

        // Simulate database save failure
        if (strpos($username, 'error_') === 0) {
            throw new Exception('Failed to save user to database.');
        }

        $status = 'success';
        $message = "Account created successfully for '{$username}'.";
    } catch (Exception $ex) {
        $status = 'error';
        $message = $ex->getMessage();
    } finally {
        $processLog[] = '[' . date('Y-m-d H:i:s') . '] Processing attempt completed.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise A — Safe Form Processing</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f4f6fb; color: #1e293b; margin: 0; padding: 36px 20px; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; color: #0f4c81; }
        .group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { width: 100%; background: #0f4c81; color: #fff; border: none; padding: 11px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .alert { border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .log-panel { margin-top: 18px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 14px; font-family: Consolas, monospace; font-size: 0.88rem; }
        .hint { font-size: 0.85rem; color: #64748b; margin-top: 10px; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Safe Registration Form</h1>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= e($status) ?>"><?= e($message) ?></div>
        <?php endif; ?>

        <form method="post" action="safe_form.php" novalidate>
            <div class="group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>">
            </div>
            <div class="group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>">
            </div>
            <div class="group">
                <label for="password">Password (min 8 chars)</label>
                <input type="password" id="password" name="password">
            </div>
            <div class="group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password">
            </div>
            <button type="submit">Register</button>
        </form>

        <p class="hint">Try username <code>admin</code> (duplicate) or <code>error_test</code> (simulated DB error).</p>

        <?php if (!empty($processLog)): ?>
            <div class="log-panel">
                <strong>Finally Block Log:</strong><br>
                <?php foreach ($processLog as $line): ?>
                    <?= e($line) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
