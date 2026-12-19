<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 10 - Homework 10 (Delete Contact with Confirmation)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    $pageTitle = 'Contact Not Found';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="card">
        <h1>Contact Not Found</h1>
        <p>The contact record you tried to delete does not exist.</p>
        <a href="index.php" class="btn">&larr; Back to Contacts</a>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
    $delete->execute(['id' => $id]);
    setFlash('success', 'Contact deleted successfully!');
    header('Location: index.php');
    exit;
}

$pageTitle = 'Delete Contact';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Delete Contact</h1>
    <div class="confirm-box">
        <p style="margin-top: 0;"><strong>Are you sure you want to delete this contact?</strong> This action cannot be undone.</p>
        <p style="margin: 0;">
            <strong>Name:</strong> <?= e($contact['name']) ?><br>
            <strong>Email:</strong> <?= e($contact['email']) ?><br>
            <strong>Phone:</strong> <?= e($contact['phone'] ?: '—') ?><br>
            <strong>Group:</strong> <?= e($contact['group_name']) ?>
        </p>
    </div>

    <form method="post" action="delete.php?id=<?= (int) $id ?>" class="form-actions">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
