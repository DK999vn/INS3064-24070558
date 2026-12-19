<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 09 - Exercise C (Error Logger - Bonus)
 * Date: 2026-12-19
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Simple file-based logger supporting INFO, WARNING, and ERROR levels.
 */
class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile = '')
    {
        $this->logFile = $logFile !== '' ? $logFile : __DIR__ . '/logs/app.log';
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    public function info(string $message): void
    {
        $this->write('INFO', $message);
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    private function write(string $level, string $message): void
    {
        $cleanMessage = str_replace(["\r", "\n"], ' ', $message);
        $entry = sprintf("[%s] [%s] %s%s", date('Y-m-d H:i:s'), $level, $cleanMessage, PHP_EOL);
        file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Return the last N log entries (newest last).
     */
    public function getRecentLogs(int $limit = 5): array
    {
        if (!is_file($this->logFile)) {
            return [];
        }
        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }
        return array_slice($lines, -$limit);
    }
}

$logger = new ErrorLogger();
$username = '';
$email = '';
$status = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    $logger->info("Registration attempt started for username='{$username}'.");

    try {
        if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
            throw new InvalidArgumentException('All fields are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Please enter a valid email address.');
        }
        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Password must be at least 8 characters.');
        }
        if ($password !== $confirmPassword) {
            throw new InvalidArgumentException('Passwords do not match.');
        }
        if (strtolower($username) === 'admin') {
            throw new InvalidArgumentException("Username 'admin' is already taken.");
        }
        if (strpos($username, 'error_') === 0) {
            throw new RuntimeException('Failed to save user to database.');
        }

        $status = 'success';
        $message = "User '{$username}' registered successfully.";
        $logger->info("User registered: {$username}");
    } catch (InvalidArgumentException $ex) {
        $status = 'warning';
        $message = $ex->getMessage();
        $logger->warning($ex->getMessage());
    } catch (RuntimeException $ex) {
        $status = 'error';
        $message = $ex->getMessage();
        $logger->error($ex->getMessage());
    }
}

$recentLogs = $logger->getRecentLogs(5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise C — File Error Logger</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f4f6fb; color: #1e293b; margin: 0; padding: 36px 20px; }
        .card { max-width: 660px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1, h2 { color: #0f4c81; margin-top: 0; }
        h2 { margin-top: 24px; font-size: 1.1rem; }
        .group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { width: 100%; background: #0f4c81; color: #fff; border: none; padding: 11px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .alert { border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .log-list { display: grid; gap: 8px; }
        .log-item { font-family: Consolas, monospace; font-size: 0.85rem; padding: 8px 12px; border-radius: 6px; border-left: 4px solid #64748b; background: #f8fafc; word-break: break-word; }
        .log-INFO { border-left-color: #2563eb; background: #eff6ff; color: #1e3a8a; }
        .log-WARNING { border-left-color: #d97706; background: #fefce8; color: #92400e; }
        .log-ERROR { border-left-color: #dc2626; background: #fef2f2; color: #991b1b; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Registration with Error Logger</h1>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?= e($status) ?>"><?= e($message) ?></div>
        <?php endif; ?>

        <form method="post" action="error_logger.php" novalidate>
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
            <button type="submit">Register &amp; Log</button>
        </form>

        <h2>Recent Log Entries (Last 5)</h2>
        <?php if (empty($recentLogs)): ?>
            <p style="color: #64748b;">No log entries recorded yet.</p>
        <?php else: ?>
            <div class="log-list">
                <?php foreach ($recentLogs as $line): ?>
                    <?php
                    $levelClass = 'log-INFO';
                    if (strpos($line, '[ERROR]') !== false) {
                        $levelClass = 'log-ERROR';
                    } elseif (strpos($line, '[WARNING]') !== false) {
                        $levelClass = 'log-WARNING';
                    }
                    ?>
                    <div class="log-item <?= $levelClass ?>"><?= e($line) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
