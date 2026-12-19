<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Exercise A (Contact Form)
 * Date: 2026-12-19
 */

function escapeHtml($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$submitted = false;
$name = '';
$email = '';
$phone = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    // Full name: required, at least 2 characters
    if ($name === '') {
        $errors[] = 'Full Name is required.';
    } elseif (mb_strlen($name) < 2) {
        $errors[] = 'Full Name must be at least 2 characters.';
    }

    // Email: required, valid format via filter_var
    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Phone: required, 10 to 11 digits only (Vietnamese format)
    if ($phone === '') {
        $errors[] = 'Phone Number is required.';
    } elseif (!preg_match('/^\d{10,11}$/', $phone)) {
        $errors[] = 'Phone Number must contain 10 to 11 digits only.';
    }

    // Message: required, at least 10 characters
    if ($message === '') {
        $errors[] = 'Message is required.';
    } elseif (mb_strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters.';
    }

    if (empty($errors)) {
        $submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .card {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 { margin-top: 0; color: #0f4c81; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.98rem;
            font-family: inherit;
        }
        textarea { min-height: 110px; resize: vertical; }
        button {
            background: #0f4c81;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #1d6fa5; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }
        .alert-error ul { margin: 6px 0 0; padding-left: 20px; }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 18px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Contact Us</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= escapeHtml($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($submitted): ?>
            <div class="alert-success">
                <strong>Thank you! Your message has been received.</strong><br>
                <strong>Full Name:</strong> <?= escapeHtml($name) ?><br>
                <strong>Email:</strong> <?= escapeHtml($email) ?><br>
                <strong>Phone:</strong> <?= escapeHtml($phone) ?><br>
                <strong>Message:</strong> <?= nl2br(escapeHtml($message)) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= escapeHtml($_SERVER['PHP_SELF'] ?? 'contact.php') ?>" novalidate>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?= escapeHtml($name) ?>" placeholder="Enter your full name">
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= escapeHtml($email) ?>" placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label for="phone">Phone Number (10–11 digits)</label>
                <input type="text" id="phone" name="phone" value="<?= escapeHtml($phone) ?>" placeholder="0912345678">
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Write at least 10 characters..."><?= escapeHtml($message) ?></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </main>
</body>
</html>
