<section class="card" style="max-width:480px; margin:0 auto;">
    <h1>Create Account</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e(routeUrl('/register')) ?>" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($form['username'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= e($form['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password (min 8 characters)</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn" style="width:100%;">Register</button>
    </form>
    <p class="muted" style="margin-top:16px; font-size:0.9rem;">
        Already registered? <a href="<?= e(routeUrl('/login')) ?>">Sign in</a>.
    </p>
</section>
