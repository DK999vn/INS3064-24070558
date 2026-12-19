<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 08 - Optional Midterm Practice (Exercise A)
 * Date: 2026-12-19
 */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$submittedData = null;
$name = '';
$email = '';
$age = '';
$gender = '';
$allowedGenders = ['male', 'female', 'other'];

if (isset($_POST['register'])) {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $age = trim((string) ($_POST['age'] ?? ''));
    $gender = (string) ($_POST['gender'] ?? '');

    if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 50 || !preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $errors[] = 'Name is required (2–50 characters, letters and spaces only).';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($age === '' || !ctype_digit($age) || (int) $age < 18 || (int) $age > 100) {
        $errors[] = 'Age must be an integer between 18 and 100.';
    }
    if (!in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Gender must be male, female, or other.';
    }

    if (empty($errors)) {
        $submittedData = [
            'name' => $name,
            'email' => $email,
            'age' => (int) $age,
            'gender' => ucfirst($gender),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 08 Midterm Review — Registration Form</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f4f6fb; margin: 0; padding: 36px 20px; color: #1e293b; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px 32px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; color: #0f4c81; }
        .group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="email"], input[type="number"], select { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { width: 100%; background: #0f4c81; color: #fff; border: none; padding: 11px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .errors { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .success { background: #dcfce7; color: #166534; border: 1px solid #86efac; border-radius: 8px; padding: 14px 18px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Midterm Review: Registration</h1>
        <?php if (!empty($errors)): ?>
            <div class="errors">
                <strong>Validation errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if ($submittedData): ?>
            <div class="success">
                <strong>Registration successful!</strong><br>
                Name: <?= e($submittedData['name']) ?><br>
                Email: <?= e($submittedData['email']) ?><br>
                Age: <?= (int) $submittedData['age'] ?><br>
                Gender: <?= e($submittedData['gender']) ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="" novalidate>
            <div class="group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?= e($name) ?>">
            </div>
            <div class="group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>">
            </div>
            <div class="group">
                <label for="age">Age (18–100)</label>
                <input type="number" id="age" name="age" value="<?= e($age) ?>">
            </div>
            <div class="group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender">
                    <option value="">-- Select gender --</option>
                    <?php foreach ($allowedGenders as $g): ?>
                        <option value="<?= e($g) ?>" <?= $gender === $g ? 'selected' : '' ?>><?= e(ucfirst($g)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="register" value="1">Register</button>
        </form>
    </main>
</body>
</html>
