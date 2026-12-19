<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\ImageUploader;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends Controller
{
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private ImageUploader $uploader;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->uploader = new ImageUploader();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $catRaw = trim((string) ($_GET['category_id'] ?? ''));
        $categoryId = ($catRaw !== '' && ctype_digit($catRaw)) ? (int) $catRaw : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->productModel->paginate($search, $categoryId, $page);
        $categories = $this->categoryModel->getAll();

        $this->render('products/index', [
            'pageTitle' => 'Products',
            'products' => $result['items'],
            'total' => $result['total'],
            'page' => $result['page'],
            'totalPages' => $result['total_pages'],
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);
        if (!$product) {
            http_response_code(404);
            $this->render('errors/404', [
                'pageTitle' => 'Product Not Found',
                'title' => 'Product Not Found',
                'message' => 'The product you requested does not exist.',
            ]);
            return;
        }
        $this->render('products/show', [
            'pageTitle' => $product['name'],
            'product' => $product,
        ]);
    }

    public function create(): void
    {
        $this->render('products/create', [
            'pageTitle' => 'Add Product',
            'categories' => $this->categoryModel->getAll(),
            'errors' => [],
            'form' => ['name' => '', 'description' => '', 'price' => '', 'category_id' => ''],
        ]);
    }

    public function store(): void
    {
        $categories = $this->categoryModel->getAll();
        $validCatIds = array_map('intval', array_column($categories, 'id'));
        $form = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'category_id' => trim((string) ($_POST['category_id'] ?? '')),
        ];

        $errors = $this->productModel->validate($form, $validCatIds);
        $uploadError = null;
        $imageName = isset($_FILES['image']) ? $this->uploader->upload($_FILES['image'], $uploadError) : null;
        if ($uploadError !== null) {
            $errors['image'] = $uploadError;
        }

        if (!empty($errors)) {
            if ($imageName !== null) {
                $this->uploader->delete($imageName);
            }
            $this->render('products/create', [
                'pageTitle' => 'Add Product',
                'categories' => $categories,
                'errors' => $errors,
                'form' => $form,
            ]);
            return;
        }

        $form['image'] = $imageName;
        $this->productModel->create($form);
        $this->setFlash('success', 'Product created successfully.');
        $this->redirect('/products');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->findById($id);
        if (!$product) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('/products');
        }
        $this->render('products/edit', [
            'pageTitle' => 'Edit Product',
            'categories' => $this->categoryModel->getAll(),
            'errors' => [],
            'form' => $product,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->productModel->findById($id);
        if (!$existing) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('/products');
        }

        $categories = $this->categoryModel->getAll();
        $validCatIds = array_map('intval', array_column($categories, 'id'));
        $form = [
            'id' => $id,
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'category_id' => trim((string) ($_POST['category_id'] ?? '')),
            'image' => $existing['image'],
        ];

        $errors = $this->productModel->validate($form, $validCatIds);
        $uploadError = null;
        $newImage = isset($_FILES['image']) ? $this->uploader->upload($_FILES['image'], $uploadError) : null;
        if ($uploadError !== null) {
            $errors['image'] = $uploadError;
        }

        if (!empty($errors)) {
            if ($newImage !== null) {
                $this->uploader->delete($newImage);
            }
            $this->render('products/edit', [
                'pageTitle' => 'Edit Product',
                'categories' => $categories,
                'errors' => $errors,
                'form' => $form,
            ]);
            return;
        }

        $form['image'] = $newImage ?? $existing['image'];
        $this->productModel->update($id, $form);
        if ($newImage !== null && !empty($existing['image'])) {
            $this->uploader->delete($existing['image']);
        }
        $this->setFlash('success', 'Product updated successfully.');
        $this->redirect('/products');
    }

    public function delete(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $id = (int) ($method === 'POST' ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
        $product = $this->productModel->findById($id);
        if (!$product) {
            $this->setFlash('error', 'Product not found.');
            $this->redirect('/products');
        }

        if ($method === 'POST') {
            $this->productModel->delete($id);
            if (!empty($product['image'])) {
                $this->uploader->delete($product['image']);
            }
            $this->setFlash('success', 'Product deleted successfully.');
            $this->redirect('/products');
        }

        $this->render('products/delete', [
            'pageTitle' => 'Delete Product',
            'product' => $product,
        ]);
    }
}
