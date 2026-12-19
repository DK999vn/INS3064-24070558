<?php
require_once __DIR__ . '/config.php';
http_response_code(403);
$pageTitle = '403 Forbidden';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1 style="color:#dc2626;">403 Forbidden</h1>
    <p>You do not have permission to access this page. Administrator privileges are required.</p>
    <a href="dashboard.php" class="btn">&larr; Back to Dashboard</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
