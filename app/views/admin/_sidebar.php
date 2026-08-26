<?php /** @var string $active  one of: dashboard | restaurants | users */ ?>
<div class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-name">☪ Halal Food Finder</div>
        <div class="sidebar-brand-role">Admin Panel</div>
    </div>
    <div class="sidebar-section">
        <span class="sidebar-section-label">Navigation</span>
        <a href="<?= BASE_URL ?>admin" class="sidebar-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">
            <span class="sidebar-icon">📊</span> Dashboard
        </a>
        <a href="<?= BASE_URL ?>admin/restaurants" class="sidebar-link <?= ($active ?? '') === 'restaurants' ? 'active' : '' ?>">
            <span class="sidebar-icon">🕌</span> Restaurants
        </a>
        <a href="<?= BASE_URL ?>admin/users" class="sidebar-link <?= ($active ?? '') === 'users' ? 'active' : '' ?>">
            <span class="sidebar-icon">👥</span> Users
        </a>
        <a href="<?= BASE_URL ?>home" class="sidebar-link">
            <span class="sidebar-icon">🌍</span> View Site
        </a>
    </div>
    <div class="sidebar-spacer"></div>
    <div class="sidebar-bottom">
        <form method="post" action="<?= BASE_URL ?>auth/logout">
            <?= csrf_field() ?>
            <button type="submit" class="sidebar-link logout">
                <span class="sidebar-icon">🚪</span> Logout
            </button>
        </form>
    </div>
</div>
