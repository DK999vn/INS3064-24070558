<section class="card" style="max-width:520px; margin:0 auto;">
    <h1>Change Password</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e(routeUrl('/change-password')) ?>">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" required>
        </div>
        <div class="form-group">
            <label for="new_password">New Password (min 8 characters)</label>
            <input type="password" id="new_password" name="new_password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save Password</button>
            <a href="<?= e(routeUrl('/profile')) ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
