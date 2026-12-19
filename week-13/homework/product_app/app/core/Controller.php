<?php
namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = dirname(__DIR__) . "/views/{$view}.php";
        require dirname(__DIR__) . '/views/layout.php';
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function redirect(string $route, array $query = []): void
    {
        header('Location: ' . routeUrl($route, $query));
        exit;
    }
}
