<?php
namespace App\Core;

/**
 * Minimal URL router supporting GET and POST routes via ?route= or PATH_INFO.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable $handler): void
    {
        $normalized = $this->normalizePath($path);
        $this->routes[$method][$normalized] = $handler;
    }

    private function normalizePath(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '//' ? '/' : $trimmed;
    }

    public function resolveRoute(): string
    {
        if (isset($_GET['route']) && $_GET['route'] !== '') {
            return $this->normalizePath((string) $_GET['route']);
        }
        if (!empty($_SERVER['PATH_INFO'])) {
            return $this->normalizePath((string) $_SERVER['PATH_INFO']);
        }
        return '/';
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $route = $this->resolveRoute();

        if (isset($this->routes[$method][$route])) {
            call_user_func($this->routes[$method][$route]);
            return;
        }

        // Return 405 if route exists for another HTTP verb
        foreach ($this->routes as $verb => $paths) {
            if ($verb !== $method && isset($paths[$route])) {
                http_response_code(405);
                $title = '405 Method Not Allowed';
                $pageTitle = $title;
                $message = "Method {$method} is not allowed for {$route}.";
                $viewFile = dirname(__DIR__) . '/views/errors/404.php';
                require dirname(__DIR__) . '/views/layout.php';
                return;
            }
        }

        http_response_code(404);
        $title = '404 Page Not Found';
        $pageTitle = $title;
        $message = "The requested route '{$route}' does not exist.";
        $viewFile = dirname(__DIR__) . '/views/errors/404.php';
        require dirname(__DIR__) . '/views/layout.php';
    }
}
