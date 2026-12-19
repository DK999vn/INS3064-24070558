<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../views/ProductListView.php';
require_once __DIR__ . '/../views/ProductDetailView.php';
require_once __DIR__ . '/../views/ErrorView.php';

class ProductController
{
    private Product $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Product($pdo);
    }

    public function list(): void
    {
        $products = $this->model->getAll();
        $view = new ProductListView();
        echo $view->render(['products' => $products]);
    }

    public function detail(int $id): void
    {
        $product = $this->model->getById($id);
        if (!$product) {
            http_response_code(404);
        }
        $view = new ProductDetailView();
        echo $view->render(['product' => $product]);
    }

    public function notFound(string $message = 'Page not found.'): void
    {
        http_response_code(404);
        $view = new ErrorView();
        echo $view->render(['code' => 404, 'message' => $message]);
    }
}
