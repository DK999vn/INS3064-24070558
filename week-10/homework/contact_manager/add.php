<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 10 - Homework 10 (Add Contact)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/config.php';

$groups = getContactGroups();
$errors = [];
$form = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'group_name' => 'General',
    'notes' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim((string) ($_POST['name'] ?? ''));
    $form['email'] = trim((string) ($_POST['email'] ?? ''));
    $form['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $form['group_name'] = (string) ($_POST['group_name'] ?? 'General');
    $form['notes'] = trim((string) ($_POST['notes'] ?? ''));

    if ($form['name'] === '') {
        $errors[] = 'Name is required.';
    }
    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    } else {
        $check = $pdo->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
        $check->execute(['email' => $form['email']]);
        if ($check->fetch()) {
            $errors[] = 'This email address already exists in your contacts.';
        }
    }
    if (!in_array($form['group_name'], $groups, true)) {
        $errors[] = 'Please choose a valid group.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('
            INSERT INTO contacts (name, email, phone, group_name, notes)
            VALUES (:name, :email, :phone, :group_name, :notes)
        ');
        $stmt->execute($form);
        setFlash('success', 'Contact added successfully!');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Add Contact';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Add New Contact</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="add.php" novalidate>
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= e($form['email']) ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= e($form['phone']) ?>">
        </div>
        <div class="form-group">
            <label for="group_name">Group</label>
            <select id="group_name" name="group_name">
                <?php foreach ($groups as $group): ?>
                    <option value="<?= e($group) ?>" <?= $form['group_name'] === $group ? 'selected' : '' ?>>
                        <?= e($group) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="3"><?= e($form['notes']) ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save Contact</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
