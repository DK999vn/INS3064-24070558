<section class="card" style="max-width:460px; margin:0 auto;">
    <h1>Sign In</h1>
    <p class="muted" style="margin-bottom:16px;">Access the Product Management System.</p>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?= e(routeUrl('/login')) ?>">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-group">
            <label for="identifier">Username or Email</label>
            <input type="text" id="identifier" name="identifier" value="<?= e($identifier ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label style="display:inline-flex; align-items:center; gap:8px; font-weight:500;">
                <input type="checkbox" name="remember_me" value="1">
                Remember me (30 days)
            </label>
        </div>
        <button type="submit" class="btn" style="width:100%;">Login</button>
    </form>
    <p class="muted" style="margin-top:16px; font-size:0.9rem;">
        No account yet? <a href="<?= e(routeUrl('/register')) ?>">Create one</a>.<br>
        Demo account: <code>demo</code> / <code>Demo@12345</code>
    </p>
</section>
