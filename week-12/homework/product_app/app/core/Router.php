<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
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
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $route = $this->resolveRoute();

        if (isset($this->routes[$method][$route])) {
            call_user_func($this->routes[$method][$route]);
            return;
        }

        http_response_code(404);
        $pageTitle = '404 Not Found';
        $title = '404 Page Not Found';
        $message = "Route '{$route}' does not exist.";
        $viewFile = dirname(__DIR__) . '/views/errors/404.php';
        require dirname(__DIR__) . '/views/layout.php';
    }
}
