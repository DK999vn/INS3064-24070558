<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 11 - Exercises B & C (MVC Front Controller)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$pdo = getMvcStorePdo();
$controller = new ProductController($pdo);

$action = (string) ($_GET['action'] ?? 'list');

switch ($action) {
    case 'list':
        $controller->list();
        break;
    case 'detail':
        $controller->detail((int) ($_GET['id'] ?? 0));
        break;
    default:
        $controller->notFound("404 — Page not found for action '{$action}'.");
        break;
}
