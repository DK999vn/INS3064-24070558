<section class="card">
    <h1>Delete Contact</h1>
    <div class="confirm-box">
        <p style="margin-top:0;"><strong>Are you sure you want to delete this contact?</strong> This action cannot be undone.</p>
        <p style="margin:0;">
            <strong>Name:</strong> <?= e($contact['name']) ?><br>
            <strong>Email:</strong> <?= e($contact['email']) ?><br>
            <strong>Phone:</strong> <?= e($contact['phone'] ?: '—') ?><br>
            <strong>Group:</strong> <?= e($contact['group_name']) ?>
        </p>
    </div>

    <form method="post" action="<?= e(routeUrl('/delete')) ?>" class="form-actions">
        <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a href="<?= e(routeUrl('/')) ?>" class="btn btn-secondary">Cancel</a>
    </form>
</section>
