<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDesc ?? 'Find halal restaurants worldwide. A community-driven directory for Muslims everywhere.') ?>">
    <meta name="theme-color" content="#12876a">
    <title><?= e($pageTitle ?? 'Halal Food Finder — Find Halal Restaurants Worldwide') ?></title>

    <!-- Set the colour theme before paint to avoid a flash of the wrong theme -->
    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t !== 'light' && t !== 'dark') {
                    t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>
<body>

<a href="#main" class="skip-link">Skip to content</a>

<nav class="navbar" id="navbar">
    <a href="<?= BASE_URL ?>home" class="logo">
        <span class="logo-icon">☪</span>
        Halal Food Finder
    </a>

    <div class="nav-links">
        <a href="<?= BASE_URL ?>home">Home</a>
        <a href="<?= BASE_URL ?>restaurant">Restaurants</a>
        <?php if (is_logged_in()): ?>
            <a href="<?= BASE_URL ?>restaurant/add">+ Add Restaurant</a>
            <?php if (is_admin()): ?>
                <a href="<?= BASE_URL ?>admin">Admin Panel</a>
            <?php endif; ?>
            <span class="nav-user" title="Signed in">👋 <?= e($_SESSION['user_name']) ?></span>
            <form method="post" action="<?= BASE_URL ?>auth/logout" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn-nav">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= BASE_URL ?>auth/login" class="btn-nav-outline">Login</a>
            <a href="<?= BASE_URL ?>auth/register" class="btn-nav">Register</a>
        <?php endif; ?>

        <button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle dark mode" title="Toggle theme">
            <span class="theme-icon theme-icon-sun">☀️</span>
            <span class="theme-icon theme-icon-moon">🌙</span>
        </button>
    </div>

    <div class="nav-mobile-actions">
        <button class="theme-toggle" id="themeToggleMobile" type="button" aria-label="Toggle dark mode" title="Toggle theme">
            <span class="theme-icon theme-icon-sun">☀️</span>
            <span class="theme-icon theme-icon-moon">🌙</span>
        </button>
        <button class="hamburger" id="hamburgerBtn" aria-label="Open menu" aria-expanded="false">&#9776;</button>
    </div>
</nav>

<!-- Mobile Drawer -->
<div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Navigation menu">
    <div class="mobile-overlay" id="drawerOverlay"></div>
    <div class="mobile-panel">
        <a href="<?= BASE_URL ?>home">🏠 Home</a>
        <a href="<?= BASE_URL ?>restaurant">🕌 Restaurants</a>
        <?php if (is_logged_in()): ?>
            <a href="<?= BASE_URL ?>restaurant/add">➕ Add Restaurant</a>
            <?php if (is_admin()): ?>
                <a href="<?= BASE_URL ?>admin">⚙️ Admin Panel</a>
            <?php endif; ?>
            <div class="mobile-divider"></div>
            <span class="mobile-user">Signed in as <strong><?= e($_SESSION['user_name']) ?></strong></span>
            <form method="post" action="<?= BASE_URL ?>auth/logout">
                <?= csrf_field() ?>
                <button type="submit" class="mobile-logout">🚪 Logout</button>
            </form>
        <?php else: ?>
            <div class="mobile-divider"></div>
            <a href="<?= BASE_URL ?>auth/login">🔑 Login</a>
            <a href="<?= BASE_URL ?>auth/register" class="mobile-cta">✨ Register Free</a>
        <?php endif; ?>
    </div>
</div>

<?php $flashes = flash_take(); ?>
<?php if (!empty($flashes)): ?>
<div class="flash-stack">
    <?php foreach ($flashes as $f):
        $icon = ['success' => '✅', 'error' => '⚠️', 'info' => 'ℹ️'][$f['type']] ?? 'ℹ️'; ?>
        <div class="alert alert-<?= e($f['type']) ?>"><span class="alert-icon"><?= $icon ?></span><?= e($f['message']) ?></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<main id="main">
