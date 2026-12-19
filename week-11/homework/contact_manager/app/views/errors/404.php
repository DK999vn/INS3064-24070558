<section class="card">
    <h1 style="color:#dc2626;"><?= htmlspecialchars((string) ($title ?? '404 Not Found'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars((string) ($message ?? 'The requested page could not be found.'), ENT_QUOTES, 'UTF-8') ?></p>
    <a href="<?= htmlspecialchars((string) (($_SERVER['SCRIPT_NAME'] ?? 'index.php') . '?route=/'), ENT_QUOTES, 'UTF-8') ?>" class="btn">&larr; Back to Contacts</a>
</section>
