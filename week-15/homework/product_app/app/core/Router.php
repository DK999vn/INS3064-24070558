<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->addRoute('GET', $path, $handler, $access);
    }

    public function post(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->addRoute('POST', $path, $handler, $access);
    }

    public function delete(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->addRoute('DELETE', $path, $handler, $access);
    }

    private function addRoute(string $method, string $path, callable $handler, string $access): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $this->normalize($path),
            'handler' => $handler,
            'access' => $access,
        ];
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

    private function isApiOrAjax(string $route): bool
    {
        if (strpos($route, '/api/') === 0) {
            return true;
        }
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }

    private function sendJsonError(string $message, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'errors' => [],
            'message' => $message,
        ]);
        exit;
    }

    public function dispatch(): void
    {
        Security::sendHeaders();

        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        // Support POST with _method=DELETE override
        if ($method === 'POST' && isset($_POST['_method']) && strtoupper((string) $_POST['_method']) === 'DELETE') {
            $method = 'DELETE';
        }

        $route = $this->resolveRoute();
        $isAjax = $this->isApiOrAjax($route);

        $matched = null;
        $params = [];

        foreach ($this->routes as $entry) {
            if ($entry['method'] !== $method) {
                continue;
            }
            $pattern = preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#', '([0-9]+)', $entry['path']);
            if (preg_match('#^' . $pattern . '$#', $route, $matches)) {
                $matched = $entry;
                array_shift($matches);
                $params = array_map('intval', $matches);
                break;
            }
        }

        if ($matched === null) {
            if ($isAjax) {
                $this->sendJsonError("Endpoint '{$route}' not found.", 404);
            }
            http_response_code(404);
            $pageTitle = '404 Not Found';
            $title = '404 Page Not Found';
            $message = "Route '{$route}' does not exist.";
            $viewFile = dirname(__DIR__) . '/views/errors/404.php';
            require dirname(__DIR__) . '/views/layout.php';
            return;
        }

        // Enforce CSRF token on all mutating requests (POST / DELETE)
        if ($method === 'POST' || $method === 'DELETE') {
            $submittedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? null);
            if (!Csrf::validate($submittedToken)) {
                if ($isAjax) {
                    $this->sendJsonError('Invalid or missing CSRF token.', 403);
                }
                http_response_code(403);
                $pageTitle = '403 Forbidden';
                $title = '403 Forbidden — Invalid CSRF Token';
                $message = 'Your request could not be verified. Please refresh the page and try again.';
                $viewFile = dirname(__DIR__) . '/views/errors/404.php';
                require dirname(__DIR__) . '/views/layout.php';
                return;
            }
        }

        $access = $matched['access'];
        if ($access === 'auth' && !Auth::check()) {
            if ($isAjax) {
                $this->sendJsonError('Authentication required.', 401);
            }
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please sign in to access this page.'];
            header('Location: ' . routeUrl('/login'));
            exit;
        }

        if ($access === 'guest' && Auth::check()) {
            header('Location: ' . routeUrl('/products'));
            exit;
        }

        call_user_func_array($matched['handler'], $params);
    }
}
