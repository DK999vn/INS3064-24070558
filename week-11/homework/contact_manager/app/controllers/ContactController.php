<?php
namespace App\Controllers;

use App\Models\ContactModel;

/**
 * Handles CRUD requests for the Contact Manager MVC application.
 */
class ContactController
{
    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = dirname(__DIR__) . "/views/{$view}.php";
        require dirname(__DIR__) . '/views/layout.php';
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    private function redirect(string $route): void
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? 'index.php';
        header('Location: ' . $script . '?route=' . $route);
        exit;
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'name');
        $dir = strtolower((string) ($_GET['dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';

        $allowedSorts = ['name', 'email', 'phone', 'group_name', 'created_at'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        $contacts = $this->model->getAll($search, $sort, $dir);
        $this->render('contacts/index', [
            'pageTitle' => 'All Contacts',
            'contacts' => $contacts,
            'search' => $search,
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function create(): void
    {
        $this->render('contacts/create', [
            'pageTitle' => 'Add Contact',
            'groups' => ContactModel::groups(),
            'errors' => [],
            'form' => ['name' => '', 'email' => '', 'phone' => '', 'group_name' => 'General', 'notes' => ''],
        ]);
    }

    public function store(): void
    {
        $form = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'group_name' => (string) ($_POST['group_name'] ?? 'General'),
            'notes' => trim((string) ($_POST['notes'] ?? '')),
        ];

        $errors = $this->model->validate($form);
        if (!empty($errors)) {
            $this->render('contacts/create', [
                'pageTitle' => 'Add Contact',
                'groups' => ContactModel::groups(),
                'errors' => $errors,
                'form' => $form,
            ]);
            return;
        }

        $this->model->create($form);
        $this->setFlash('success', 'Contact added successfully!');
        $this->redirect('/');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $contact = $this->model->findById($id);
        if (!$contact) {
            http_response_code(404);
            $this->render('errors/404', [
                'pageTitle' => 'Contact Not Found',
                'title' => 'Contact Not Found',
                'message' => 'The contact you requested does not exist.',
            ]);
            return;
        }

        $this->render('contacts/edit', [
            'pageTitle' => 'Edit Contact',
            'groups' => ContactModel::groups(),
            'errors' => [],
            'form' => $contact,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->model->findById($id);
        if (!$existing) {
            http_response_code(404);
            $this->setFlash('error', 'Contact not found.');
            $this->redirect('/');
        }

        $form = [
            'id' => $id,
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'group_name' => (string) ($_POST['group_name'] ?? 'General'),
            'notes' => trim((string) ($_POST['notes'] ?? '')),
        ];

        $errors = $this->model->validate($form, $id);
        if (!empty($errors)) {
            $this->render('contacts/edit', [
                'pageTitle' => 'Edit Contact',
                'groups' => ContactModel::groups(),
                'errors' => $errors,
                'form' => $form,
            ]);
            return;
        }

        $this->model->update($id, $form);
        $this->setFlash('success', 'Contact updated successfully!');
        $this->redirect('/');
    }

    public function delete(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $id = (int) ($method === 'POST' ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
        $contact = $this->model->findById($id);

        if (!$contact) {
            http_response_code(404);
            $this->render('errors/404', [
                'pageTitle' => 'Contact Not Found',
                'title' => 'Contact Not Found',
                'message' => 'The contact you tried to delete does not exist.',
            ]);
            return;
        }

        if ($method === 'POST') {
            $this->model->delete($id);
            $this->setFlash('success', 'Contact deleted successfully!');
            $this->redirect('/');
        }

        $this->render('contacts/delete', [
            'pageTitle' => 'Delete Contact',
            'contact' => $contact,
        ]);
    }
}
