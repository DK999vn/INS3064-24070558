<section class="card" style="max-width:560px; margin:0 auto;">
    <h1>My Profile</h1>
    <p class="muted" style="margin-bottom:16px;">
        Username: <strong><?= e($user['username'] ?? '') ?></strong><br>
        Member since: <?= e($user['created_at'] ?? '') ?>
    </p>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e(routeUrl('/profile')) ?>">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= e($user['email'] ?? '') ?>" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Update Email</button>
            <a href="<?= e(routeUrl('/change-password')) ?>" class="btn btn-secondary">Change Password</a>
        </div>
    </form>
</section>
