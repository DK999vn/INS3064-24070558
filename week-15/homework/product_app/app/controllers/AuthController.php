<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\RateLimiter;
use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $users;
    private RateLimiter $rateLimiter;

    public function __construct()
    {
        $this->users = new UserModel();
        $this->rateLimiter = new RateLimiter();
    }

    private function clientIp(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    }

    public function showLogin(): void
    {
        $this->render('auth/login', [
            'pageTitle' => 'Sign In',
            'errors' => [],
            'identifier' => '',
        ]);
    }

    public function login(): void
    {
        $ip = $this->clientIp();
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember_me']);

        $waitMinutes = $this->rateLimiter->getLockoutMinutes($ip);
        if ($waitMinutes > 0) {
            http_response_code(429);
            $this->render('auth/login', [
                'pageTitle' => 'Sign In',
                'errors' => ["Too many login attempts. Please try again in {$waitMinutes} minute(s)."],
                'identifier' => $identifier,
            ]);
            return;
        }

        $user = $this->users->findByUsernameOrEmail($identifier);
        if (!$user || !password_verify($password, $user['password'])) {
            $lockMinutes = $this->rateLimiter->recordFailure($ip);
            if ($lockMinutes > 0) {
                http_response_code(429);
                $msg = "Too many login attempts. Please try again in {$lockMinutes} minute(s).";
            } else {
                $msg = 'Invalid username/email or password.';
            }
            $this->render('auth/login', [
                'pageTitle' => 'Sign In',
                'errors' => [$msg],
                'identifier' => $identifier,
            ]);
            return;
        }

        $this->rateLimiter->clear($ip);
        Auth::login($user, $remember);
        Csrf::regenerate();
        $this->setFlash('success', 'Welcome back, ' . $user['username'] . '!');
        $this->redirect('/products');
    }

    public function showRegister(): void
    {
        $this->render('auth/register', [
            'pageTitle' => 'Create Account',
            'errors' => [],
            'form' => ['username' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            $errors[] = 'Username must be 3–50 characters (letters, numbers, underscore only).';
        } elseif ($this->users->existsUsername($username)) {
            $errors[] = 'Username is already taken.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->users->existsEmail($email)) {
            $errors[] = 'Email address is already registered.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            $this->render('auth/register', [
                'pageTitle' => 'Create Account',
                'errors' => $errors,
                'form' => ['username' => $username, 'email' => $email],
            ]);
            return;
        }

        $this->users->create($username, $email, $password);
        $this->setFlash('success', 'Registration successful! Please sign in.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        Csrf::regenerate();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'You have been signed out.'];
        $this->redirect('/login');
    }
}
