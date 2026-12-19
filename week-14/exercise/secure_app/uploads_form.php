<?php
require_once __DIR__ . '/config.php';
requireLogin();

$flash = $_SESSION['upload_flash'] ?? null;
unset($_SESSION['upload_flash']);

$stmt = $pdo->prepare('SELECT id, original_name, mime_type, file_size, uploaded_at FROM uploaded_files WHERE user_id = :uid ORDER BY id DESC');
$stmt->execute(['uid' => (int) $_SESSION['user_id']]);
$files = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Upload — Week 14</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="dashboard.php" class="brand">Secure App</a>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="uploads_form.php">Secure Upload</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <section class="card">
            <h1>Secure Product Image Upload</h1>
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
            <form method="post" action="uploads_handler.php" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="form-group">
                    <label for="product_image">Select Image (JPEG, PNG, GIF, WebP — max 2 MB)</label>
                    <input type="file" id="product_image" name="product_image" accept="image/jpeg,image/png,image/gif,image/webp" required>
                </div>
                <button type="submit" class="btn">Upload Securely</button>
            </form>
        </section>

        <section class="card">
            <h2>Your Uploaded Files</h2>
            <?php if (empty($files)): ?>
                <p>No files uploaded yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Original Name</th>
                            <th>MIME Type</th>
                            <th>Size (bytes)</th>
                            <th>Uploaded At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $f): ?>
                            <tr>
                                <td><?= e($f['original_name']) ?></td>
                                <td><?= e($f['mime_type']) ?></td>
                                <td><?= number_format((int) $f['file_size']) ?></td>
                                <td><?= e($f['uploaded_at']) ?></td>
                                <td><a class="btn" href="view_file.php?id=<?= (int) $f['id'] ?>">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
    <footer>INS3064 &middot; Week 14 Secure File Upload &middot; Dam Trung Kien (24070558)</footer>
</body>
</html>
