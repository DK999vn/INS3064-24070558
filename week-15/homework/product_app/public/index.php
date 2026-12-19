<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 15 - Homework 15 (Product App + AJAX Front Controller)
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

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\UserController;
use App\Core\Router;

$router = new Router();
$auth = new AuthController();
$user = new UserController();
$products = new ProductController();
$categories = new CategoryController();
$api = new ApiController();

// Guest auth routes
$router->get('/login', [$auth, 'showLogin'], 'guest');
$router->post('/login', [$auth, 'login'], 'guest');
$router->get('/register', [$auth, 'showRegister'], 'guest');
$router->post('/register', [$auth, 'register'], 'guest');
$router->post('/logout', [$auth, 'logout'], 'auth');

// Protected user routes
$router->get('/profile', [$user, 'profile'], 'auth');
$router->post('/profile', [$user, 'updateProfile'], 'auth');
$router->get('/change-password', [$user, 'showChangePassword'], 'auth');
$router->post('/change-password', [$user, 'changePassword'], 'auth');

// Protected web routes (progressive enhancement fallback)
$router->get('/', [$products, 'index'], 'auth');
$router->get('/products', [$products, 'index'], 'auth');
$router->get('/products/show', [$products, 'show'], 'auth');
$router->get('/products/create', [$products, 'create'], 'auth');
$router->post('/products/store', [$products, 'store'], 'auth');
$router->get('/products/edit', [$products, 'edit'], 'auth');
$router->post('/products/update', [$products, 'update'], 'auth');
$router->get('/products/delete', [$products, 'delete'], 'auth');
$router->post('/products/delete', [$products, 'delete'], 'auth');

$router->get('/categories', [$categories, 'index'], 'auth');
$router->get('/categories/create', [$categories, 'create'], 'auth');
$router->post('/categories/store', [$categories, 'store'], 'auth');
$router->get('/categories/edit', [$categories, 'edit'], 'auth');
$router->post('/categories/update', [$categories, 'update'], 'auth');
$router->get('/categories/delete', [$categories, 'delete'], 'auth');
$router->post('/categories/delete', [$categories, 'delete'], 'auth');

// Protected REST-style JSON API endpoints
$router->get('/api/products', [$api, 'products'], 'auth');
$router->post('/api/products', [$api, 'storeProduct'], 'auth');
$router->delete('/api/products/{id}', [$api, 'deleteProduct'], 'auth');
$router->get('/api/categories', [$api, 'categories'], 'auth');

$router->dispatch();
