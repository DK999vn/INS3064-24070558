<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 09 - Exercise B (Custom Exceptions)
 * Date: 2026-12-19
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Custom exception for field-level validation failures.
 */
class ValidationException extends Exception
{
    private array $errors;

    public function __construct(array $errors, string $message = 'Validation failed.', int $code = 422)
    {
        parent::__construct($message, $code);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

/**
 * Custom exception representing a database query failure.
 */
class DatabaseException extends Exception
{
    private string $query;

    public function __construct(string $message, string $query = '', int $code = 500)
    {
        parent::__construct($message, $code);
        $this->query = $query;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

/**
 * Simulated registration controller using custom exceptions.
 */
class UserRegistrationController
{
    public function validate(array $data): void
    {
        $errors = [];
        $username = trim((string) ($data['username'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $errors['username'] = 'Username must be at least 3 characters.';
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email format is invalid.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function saveToDatabase(array $data): void
    {
        $username = trim((string) ($data['username'] ?? ''));
        if (strpos($username, 'db_error_') === 0) {
            $fakeQuery = 'INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :hash)';
            throw new DatabaseException('Simulated database write failure.', $fakeQuery);
        }
    }

    public function register(array $data): string
    {
        $this->validate($data);
        $this->saveToDatabase($data);
        $username = trim((string) $data['username']);
        return "User '{$username}' registered successfully.";
    }
}

$username = '';
$email = '';
$resultType = '';
$resultMessage = '';
$fieldErrors = [];
$failedQuery = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $controller = new UserRegistrationController();

    try {
        $resultMessage = $controller->register($_POST);
        $resultType = 'success';
    } catch (ValidationException $ex) {
        $resultType = 'validation';
        $resultMessage = $ex->getMessage();
        $fieldErrors = $ex->getErrors();
    } catch (DatabaseException $ex) {
        $resultType = 'database';
        $resultMessage = $ex->getMessage();
        $failedQuery = $ex->getQuery();
    } catch (Exception $ex) {
        $resultType = 'error';
        $resultMessage = 'An unexpected error occurred. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise B — Custom Exceptions</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f4f6fb; color: #1e293b; margin: 0; padding: 36px 20px; }
        .card { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; color: #0f4c81; }
        .group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { width: 100%; background: #0f4c81; color: #fff; border: none; padding: 11px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .alert { border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-validation { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .alert-database, .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        code { background: rgba(0,0,0,0.06); padding: 2px 6px; border-radius: 4px; font-size: 0.88rem; }
        .hint { font-size: 0.85rem; color: #64748b; margin-top: 12px; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Custom Exception Handling</h1>

        <?php if ($resultMessage !== ''): ?>
            <div class="alert alert-<?= e($resultType) ?>">
                <strong><?= e(strtoupper($resultType)) ?>:</strong> <?= e($resultMessage) ?>
                <?php if (!empty($fieldErrors)): ?>
                    <ul>
                        <?php foreach ($fieldErrors as $field => $err): ?>
                            <li><strong><?= e($field) ?>:</strong> <?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($failedQuery !== ''): ?>
                    <p style="margin: 8px 0 0;"><strong>Query reference:</strong> <code><?= e($failedQuery) ?></code></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="custom_exceptions.php" novalidate>
            <div class="group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>">
            </div>
            <div class="group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>">
            </div>
            <div class="group">
                <label for="password">Password (min 8 chars)</label>
                <input type="password" id="password" name="password">
            </div>
            <button type="submit">Submit Registration</button>
        </form>

        <p class="hint">Submit empty fields for <code>ValidationException</code> or username <code>db_error_test</code> for <code>DatabaseException</code>.</p>
    </main>
</body>
</html>
