<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 13 - Exercise 13 (Auth App Config & Auto-Login)
 * Date: 2026-12-19
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function isHttpsRequest(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = 'auth_app_db';

try {
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS remember_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token_hash VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            CONSTRAINT fk_rt_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ');

    // Seed default admin and student users if missing
    $seedUsers = [
        ['admin', 'admin@authapp.local', 'admin123', 'admin'],
        ['student', 'student@authapp.local', 'student123', 'user'],
    ];
    foreach ($seedUsers as [$uName, $uEmail, $uPass, $uRole]) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
        $chk->execute(['u' => $uName]);
        if (!$chk->fetch()) {
            $ins = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)');
            $ins->execute([
                'u' => $uName,
                'e' => $uEmail,
                'p' => password_hash($uPass, PASSWORD_DEFAULT),
                'r' => $uRole,
            ]);
        }
    }
} catch (PDOException $ex) {
    error_log('Auth App DB error: ' . $ex->getMessage());
    die('Database connection failed. Please confirm MySQL is running in XAMPP.');
}

function issueRememberToken(PDO $pdo, int $userId): void
{
    $rawToken = bin2hex(random_bytes(32));
    $hash = hash('sha256', $rawToken);
    $expiresAt = date('Y-m-d H:i:s', time() + 86400 * 30);

    $stmt = $pdo->prepare('INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (:uid, :hash, :exp)');
    $stmt->execute(['uid' => $userId, 'hash' => $hash, 'exp' => $expiresAt]);

    setcookie('remember_me', $rawToken, [
        'expires' => time() + 86400 * 30,
        'path' => '/',
        'secure' => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clearRememberCookie(): void
{
    setcookie('remember_me', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Auto-login via remember_me cookie with token rotation
if (empty($_SESSION['user_id']) && !empty($_COOKIE['remember_me'])) {
    $rawCookie = (string) $_COOKIE['remember_me'];
    $cookieHash = hash('sha256', $rawCookie);

    $stmt = $pdo->prepare('
        SELECT rt.id AS token_id, u.id, u.username, u.role
        FROM remember_tokens rt
        INNER JOIN users u ON rt.user_id = u.id
        WHERE rt.token_hash = :hash AND rt.expires_at > NOW()
        LIMIT 1
    ');
    $stmt->execute(['hash' => $cookieHash]);
    $row = $stmt->fetch();

    if ($row) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // Rotate used token
        $del = $pdo->prepare('DELETE FROM remember_tokens WHERE id = :tid');
        $del->execute(['tid' => (int) $row['token_id']]);
        issueRememberToken($pdo, (int) $row['id']);
    } else {
        clearRememberCookie();
    }
}

function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: unauthorized.php');
        exit;
    }
}
