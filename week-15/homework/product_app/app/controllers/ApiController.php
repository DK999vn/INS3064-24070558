<?php
namespace App\Controllers;

use App\Core\ImageUploader;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use Throwable;

class ApiController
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

    private function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($payload);
        exit;
    }

    public function categories(): void
    {
        try {
            $categories = $this->categoryModel->getAll();
            $this->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Categories loaded successfully.',
            ]);
        } catch (Throwable $ex) {
            error_log('API categories error: ' . $ex->getMessage());
            $this->json([
                'success' => false,
                'errors' => [],
                'message' => 'Unable to load categories.',
            ], 500);
        }
    }

    public function products(): void
    {
        try {
            $search = trim((string) ($_GET['search'] ?? ''));
            $catRaw = trim((string) ($_GET['category_id'] ?? ''));
            $categoryId = ($catRaw !== '' && ctype_digit($catRaw)) ? (int) $catRaw : null;
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $perPage = 50;

            $result = $this->productModel->paginate($search, $categoryId, $page, $perPage);
            foreach ($result['items'] as &$item) {
                $item['image_url'] = !empty($item['image']) ? uploadUrl($item['image']) : '';
                $item['show_url'] = routeUrl('/products/show', ['id' => (int) $item['id']]);
                $item['edit_url'] = routeUrl('/products/edit', ['id' => (int) $item['id']]);
            }
            unset($item);

            $this->json([
                'success' => true,
                'data' => $result['items'],
                'meta' => [
                    'total' => $result['total'],
                    'page' => $result['page'],
                    'total_pages' => $result['total_pages'],
                ],
                'message' => 'Products loaded successfully.',
            ]);
        } catch (Throwable $ex) {
            error_log('API list products error: ' . $ex->getMessage());
            $this->json([
                'success' => false,
                'errors' => [],
                'message' => 'Unable to load products.',
            ], 500);
        }
    }

    public function storeProduct(): void
    {
        try {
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
                $this->json([
                    'success' => false,
                    'errors' => $errors,
                    'message' => 'Validation failed',
                ], 422);
            }

            $form['image'] = $imageName;
            $newId = $this->productModel->create($form);
            $product = $this->productModel->findById($newId);
            if ($product) {
                $product['image_url'] = !empty($product['image']) ? uploadUrl($product['image']) : '';
                $product['show_url'] = routeUrl('/products/show', ['id' => (int) $product['id']]);
                $product['edit_url'] = routeUrl('/products/edit', ['id' => (int) $product['id']]);
            }

            $this->json([
                'success' => true,
                'data' => $product,
                'message' => 'Product created successfully',
            ], 201);
        } catch (Throwable $ex) {
            error_log('API create product error: ' . $ex->getMessage());
            $this->json([
                'success' => false,
                'errors' => [],
                'message' => 'Failed to create product.',
            ], 500);
        }
    }

    public function deleteProduct(int $id): void
    {
        try {
            if ($id <= 0) {
                $this->json([
                    'success' => false,
                    'errors' => ['id' => 'Invalid product ID.'],
                    'message' => 'Invalid product ID.',
                ], 400);
            }

            $product = $this->productModel->findById($id);
            if (!$product) {
                $this->json([
                    'success' => false,
                    'errors' => [],
                    'message' => 'Product not found.',
                ], 404);
            }

            $this->productModel->delete($id);
            if (!empty($product['image'])) {
                $this->uploader->delete($product['image']);
            }

            $this->json([
                'success' => true,
                'data' => ['id' => $id],
                'message' => 'Product deleted successfully',
            ]);
        } catch (Throwable $ex) {
            error_log('API delete product error: ' . $ex->getMessage());
            $this->json([
                'success' => false,
                'errors' => [],
                'message' => 'Failed to delete product.',
            ], 500);
        }
    }
}
