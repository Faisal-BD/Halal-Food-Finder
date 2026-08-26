<?php $pageTitle = 'Register — Halal Food Finder'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">☪</div>
            <h2>Join Halal Food Finder</h2>
            <p class="auth-sub">Create your account and help the Ummah</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><span class="alert-icon">⚠️</span><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Full Name <span class="req">*</span></label>
                <input type="text" name="name" required placeholder="Your full name" autocomplete="name"
                       value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Email Address <span class="req">*</span></label>
                <input type="email" name="email" required placeholder="you@example.com" autocomplete="email"
                       value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password <span class="req">*</span></label>
                <input type="password" name="password" required placeholder="Minimum 8 characters" autocomplete="new-password">
                <p class="form-hint">At least 8 characters</p>
            </div>
            <div class="form-group">
                <label>Your Country</label>
                <input type="text" name="country" placeholder="e.g. Bangladesh" autocomplete="country-name"
                       value="<?= e($_POST['country'] ?? '') ?>">
            </div>
            <button type="submit" class="btn-full">✨ Create Account</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="<?= BASE_URL ?>auth/login">Login →</a></p>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
