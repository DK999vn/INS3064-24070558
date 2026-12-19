<?php
session_start();
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Homework 03 (Page 1: Registration Form)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/helpers.php';

$genders = genderOptions();
$errors = [];

// Pre-fill sticky values from previous session data if returning to edit
$existing = $_SESSION['registration'] ?? [];
$fullName = $existing['full_name'] ?? '';
$email = $existing['email'] ?? '';
$age = isset($existing['age']) ? (string) $existing['age'] : '';
$gender = $existing['gender'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $age = trim((string) ($_POST['age'] ?? ''));
    $gender = (string) ($_POST['gender'] ?? '');

    if ($fullName === '') {
        $errors['full_name'] = 'Full Name is required.';
    }

    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'Confirm Password must match Password.';
    }

    if ($age === '' || !ctype_digit($age)) {
        $errors['age'] = 'Age must be a whole number between 10 and 100.';
    } else {
        $ageInt = (int) $age;
        if ($ageInt < 10 || $ageInt > 100) {
            $errors['age'] = 'Age must be between 10 and 100.';
        }
    }

    if (!in_array($gender, $genders, true)) {
        $errors['gender'] = 'Please select a gender option.';
    }

    if (empty($errors)) {
        // Store validated registration data in session (hash password instead of keeping plaintext)
        $_SESSION['registration'] = [
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'age' => (int) $age,
            'gender' => $gender,
        ];
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="steps">
            <div class="step active">1. Registration</div>
            <div class="step">2. Survey</div>
            <div class="step">3. Summary</div>
        </div>

        <h1>Registration Form</h1>
        <p class="subtitle">Please create your profile to continue to the short developer survey.</p>

        <form method="post" action="register.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       class="<?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                       value="<?= e($fullName) ?>" placeholder="e.g. Dam Trung Kien" required>
                <?php if (isset($errors['full_name'])): ?>
                    <span class="error-text"><?= e($errors['full_name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       value="<?= e($email) ?>" placeholder="name@example.com" required>
                <?php if (isset($errors['email'])): ?>
                    <span class="error-text"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="password">Password (min 6 characters)</label>
                <input type="password" id="password" name="password"
                       class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       minlength="6" required>
                <?php if (isset($errors['password'])): ?>
                    <span class="error-text"><?= e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                       minlength="6" required>
                <?php if (isset($errors['confirm_password'])): ?>
                    <span class="error-text"><?= e($errors['confirm_password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="age">Age (10–100)</label>
                <input type="number" id="age" name="age" min="10" max="100"
                       class="<?= isset($errors['age']) ? 'is-invalid' : '' ?>"
                       value="<?= e($age) ?>" required>
                <?php if (isset($errors['age'])): ?>
                    <span class="error-text"><?= e($errors['age']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Gender</span>
                <div class="inline-options">
                    <?php foreach ($genders as $option): ?>
                        <label class="option-item">
                            <input type="radio" name="gender" value="<?= e($option) ?>"
                                   <?= $gender === $option ? 'checked' : '' ?>>
                            <?= e($option) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <span class="error-text"><?= e($errors['gender']) ?></span>
                <?php endif; ?>
            </div>

            <div class="btn-row">
                <span></span>
                <button type="submit" class="btn">Next: Survey &rarr;</button>
            </div>
        </form>
    </main>
</body>
</html>
