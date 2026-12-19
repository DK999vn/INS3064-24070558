<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 11 - Homework 11 (Front Controller & Autoloader)
 * Date: 2026-12-19
 */

session_start();

// Namespace-to-directory autoloader (App\Core\* -> app/core/, etc.)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $parts = explode('\\', $relative);
    $className = array_pop($parts);
    $subDir = strtolower(implode('/', $parts));
    $file = dirname(__DIR__) . '/app/' . ($subDir !== '' ? $subDir . '/' : '') . $className . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// View escaping helper
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function routeUrl(string $route, array $query = []): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? 'index.php';
    $params = array_merge(['route' => $route], $query);
    return $script . '?' . http_build_query($params);
}

use App\Controllers\ContactController;
use App\Core\Router;

$router = new Router();
$controller = new ContactController();

$router->get('/', [$controller, 'index']);
$router->get('/create', [$controller, 'create']);
$router->post('/store', [$controller, 'store']);
$router->get('/edit', [$controller, 'edit']);
$router->post('/update', [$controller, 'update']);
$router->get('/delete', [$controller, 'delete']);
$router->post('/delete', [$controller, 'delete']);

$router->dispatch();
