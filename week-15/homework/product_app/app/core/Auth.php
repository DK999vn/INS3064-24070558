<?php
namespace App\Core;

use App\Models\UserModel;

class Auth
{
    public const REMEMBER_COOKIE = 'remember_me';

    private static function isHttps(): bool
    {
        return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    }

    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];

        if ($remember) {
            self::rememberMe((int) $user['id']);
        }
    }

    public static function logout(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $userModel = new UserModel();
            $userModel->setRememberToken((int) $_SESSION['user_id'], null);
        }
        self::clearRememberCookie();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            return true;
        }
        return self::validateRememberMe();
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        $userModel = new UserModel();
        return $userModel->findById((int) $_SESSION['user_id']);
    }

    public static function rememberMe(int $userId): void
    {
        $rawToken = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $rawToken);

        $userModel = new UserModel();
        $userModel->setRememberToken($userId, $hashedToken);

        setcookie(self::REMEMBER_COOKIE, $rawToken, [
            'expires' => time() + 86400 * 30,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function validateRememberMe(): bool
    {
        $rawCookie = (string) ($_COOKIE[self::REMEMBER_COOKIE] ?? '');
        if ($rawCookie === '') {
            return false;
        }

        $cookieHash = hash('sha256', $rawCookie);
        $userModel = new UserModel();
        $user = $userModel->findByRememberToken($cookieHash);

        if (!$user || !hash_equals((string) $user['remember_token'], $cookieHash)) {
            self::clearRememberCookie();
            return false;
        }

        // Rotate token on successful auto-login
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        self::rememberMe((int) $user['id']);
        return true;
    }

    public static function clearRememberCookie(): void
    {
        setcookie(self::REMEMBER_COOKIE, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
