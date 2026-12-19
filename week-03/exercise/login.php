<?php
session_start();
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Exercise C (Login Form with Attempt Limit)
 * Date: 2026-12-19
 */

function escapeHtml($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Hardcoded demo credentials per exercise instructions
$validUser = 'admin';
$validPass = '123456';
$maxAttempts = 3;

// Initialize failed attempt counter in session
if (!isset($_SESSION['attempts'])) {
    $_SESSION['attempts'] = 0;
}

// Reset attempt counter when requested
if (isset($_GET['reset'])) {
    $_SESSION['attempts'] = 0;
    header('Location: login.php');
    exit;
}

$username = '';
$status = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['attempts'] >= $maxAttempts) {
        $status = 'locked';
        $message = 'Account locked after 3 failed login attempts. Click "Reset Attempts" to try again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === $validUser && $password === $validPass) {
            $_SESSION['attempts'] = 0;
            $status = 'success';
            $message = 'Login successful! Welcome back, ' . $username . '.';
        } else {
            $_SESSION['attempts']++;
            $remaining = $maxAttempts - $_SESSION['attempts'];
            if ($remaining <= 0) {
                $status = 'locked';
                $message = 'Account locked! You have used all 3 login attempts.';
            } else {
                $status = 'error';
                $message = "Invalid username or password. Remaining attempts: {$remaining}.";
            }
        }
    }
}

$isLocked = ($_SESSION['attempts'] >= $maxAttempts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .card {
            max-width: 440px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 { margin-top: 0; color: #0f4c81; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="password"] {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
        }
        input:disabled, button:disabled {
            background: #e2e8f0;
            color: #64748b;
            cursor: not-allowed;
        }
        button {
            background: #0f4c81;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        button:hover:not(:disabled) { background: #1d6fa5; }
        .alert {
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }
        .alert-success { background: #dcfce7; color: #166534; border-color: #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .alert-locked { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        .footer-row {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: #475569;
        }
        a.reset-link {
            color: #0f4c81;
            font-weight: 600;
            text-decoration: none;
        }
        a.reset-link:hover { text-decoration: underline; }
        .hint {
            margin-top: 14px;
            font-size: 0.85rem;
            color: #64748b;
            background: #f8fafc;
            padding: 10px 12px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Login</h1>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= escapeHtml($status) ?>">
                <?= escapeHtml($message) ?>
            </div>
        <?php elseif ($isLocked): ?>
            <div class="alert alert-locked">
                Account locked after 3 failed attempts. Please reset attempts to continue.
            </div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?= escapeHtml($username) ?>"
                       <?= $isLocked ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       <?= $isLocked ? 'disabled' : '' ?>>
            </div>
            <button type="submit" <?= $isLocked ? 'disabled' : '' ?>>Sign In</button>
        </form>

        <div class="footer-row">
            <span>Failed attempts: <strong><?= (int) $_SESSION['attempts'] ?> / <?= $maxAttempts ?></strong></span>
            <a class="reset-link" href="login.php?reset=1">Reset Attempts</a>
        </div>

        <div class="hint">
            Demo credentials: <code>admin</code> / <code>123456</code>
        </div>
    </main>
</body>
</html>
