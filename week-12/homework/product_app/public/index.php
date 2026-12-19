<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 12 - Homework 12 (Product App Front Controller)
 * Date: 2026-12-19
 */

session_start();

require_once dirname(__DIR__) . '/app/core/helpers.php';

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

use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Core\Router;

$router = new Router();
$products = new ProductController();
$categories = new CategoryController();

$router->get('/', [$products, 'index']);
$router->get('/products', [$products, 'index']);
$router->get('/products/show', [$products, 'show']);
$router->get('/products/create', [$products, 'create']);
$router->post('/products/store', [$products, 'store']);
$router->get('/products/edit', [$products, 'edit']);
$router->post('/products/update', [$products, 'update']);
$router->get('/products/delete', [$products, 'delete']);
$router->post('/products/delete', [$products, 'delete']);

$router->get('/categories', [$categories, 'index']);
$router->get('/categories/create', [$categories, 'create']);
$router->post('/categories/store', [$categories, 'store']);
$router->get('/categories/edit', [$categories, 'edit']);
$router->post('/categories/update', [$categories, 'update']);
$router->get('/categories/delete', [$categories, 'delete']);
$router->post('/categories/delete', [$categories, 'delete']);

$router->dispatch();
