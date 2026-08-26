<?php $pageTitle = 'Login — Halal Food Finder'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">☪</div>
            <h2>Welcome Back</h2>
            <p class="auth-sub">Login to your Halal Food Finder account</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><span class="alert-icon">⚠️</span><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="you@example.com" autocomplete="email"
                       value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            <button type="submit" class="btn-full">🔑 Login</button>
        </form>

        <p class="auth-switch">Don't have an account? <a href="<?= BASE_URL ?>auth/register">Register free →</a></p>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
