<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->routes['GET'][$this->normalize($path)] = ['handler' => $handler, 'access' => $access];
    }

    public function post(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->routes['POST'][$this->normalize($path)] = ['handler' => $handler, 'access' => $access];
    }

    private function normalize(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '//' ? '/' : $trimmed;
    }

    public function resolveRoute(): string
    {
        if (isset($_GET['route']) && $_GET['route'] !== '') {
            return $this->normalize((string) $_GET['route']);
        }
        if (!empty($_SERVER['PATH_INFO'])) {
            return $this->normalize((string) $_SERVER['PATH_INFO']);
        }
        return '/';
    }

    public function dispatch(): void
    {
        // Send all required security headers on every response
        Security::sendHeaders();

        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $route = $this->resolveRoute();

        if (!isset($this->routes[$method][$route])) {
            http_response_code(404);
            $pageTitle = '404 Not Found';
            $title = '404 Page Not Found';
            $message = "Route '{$route}' does not exist.";
            $viewFile = dirname(__DIR__) . '/views/errors/404.php';
            require dirname(__DIR__) . '/views/layout.php';
            return;
        }

        // Enforce CSRF token validation centrally on every POST request
        if ($method === 'POST') {
            $submittedToken = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
            if (!Csrf::validate($submittedToken)) {
                http_response_code(403);
                $pageTitle = '403 Forbidden';
                $title = '403 Forbidden — Invalid CSRF Token';
                $message = 'Your request could not be verified. Please refresh the page and try again.';
                $viewFile = dirname(__DIR__) . '/views/errors/404.php';
                require dirname(__DIR__) . '/views/layout.php';
                return;
            }
        }

        $entry = $this->routes[$method][$route];
        $access = $entry['access'];

        if ($access === 'auth' && !Auth::check()) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please sign in to access this page.'];
            header('Location: ' . routeUrl('/login'));
            exit;
        }

        if ($access === 'guest' && Auth::check()) {
            header('Location: ' . routeUrl('/products'));
            exit;
        }

        call_user_func($entry['handler']);
    }
}
