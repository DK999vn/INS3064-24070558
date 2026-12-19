<?php
require_once __DIR__ . '/config.php';

if (!empty($_COOKIE['remember_me'])) {
    $hash = hash('sha256', (string) $_COOKIE['remember_me']);
    $del = $pdo->prepare('DELETE FROM remember_tokens WHERE token_hash = :hash');
    $del->execute(['hash' => $hash]);
}
clearRememberCookie();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

header('Location: login.php');
exit;
