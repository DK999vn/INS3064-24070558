<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryModel;

class CategoryController extends Controller
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index(): void
    {
        $this->render('categories/index', [
            'pageTitle' => 'Categories',
            'categories' => $this->model->getAll(),
        ]);
    }

    public function create(): void
    {
        $this->render('categories/create', [
            'pageTitle' => 'Add Category',
            'errors' => [],
            'form' => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        $form = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
        $errors = $this->model->validate($form);

        if (!empty($errors)) {
            $this->render('categories/create', [
                'pageTitle' => 'Add Category',
                'errors' => $errors,
                'form' => $form,
            ]);
            return;
        }

        $this->model->create($form);
        $this->setFlash('success', 'Category created successfully.');
        $this->redirect('/categories');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $category = $this->model->findById($id);
        if (!$category) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('/categories');
        }
        $this->render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'errors' => [],
            'form' => $category,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->model->findById($id);
        if (!$existing) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('/categories');
        }

        $form = [
            'id' => $id,
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
        $errors = $this->model->validate($form);

        if (!empty($errors)) {
            $this->render('categories/edit', [
                'pageTitle' => 'Edit Category',
                'errors' => $errors,
                'form' => $form,
            ]);
            return;
        }

        $this->model->update($id, $form);
        $this->setFlash('success', 'Category updated successfully.');
        $this->redirect('/categories');
    }

    public function delete(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $id = (int) ($method === 'POST' ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
        $category = $this->model->findById($id);
        if (!$category) {
            $this->setFlash('error', 'Category not found.');
            $this->redirect('/categories');
        }

        if ($method === 'POST') {
            $this->model->delete($id);
            $this->setFlash('success', 'Category deleted. Any linked products were kept as Uncategorized.');
            $this->redirect('/categories');
        }

        $this->render('categories/delete', [
            'pageTitle' => 'Delete Category',
            'category' => $category,
        ]);
    }
}
