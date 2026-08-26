<?php $pageTitle = 'Browse Halal Restaurants — Halal Food Finder'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="page-header">
    <div class="page-header-inner">
        <h1>🕌 Browse Halal Restaurants</h1>
        <p>Find verified halal restaurants across the globe</p>
    </div>
</div>

<div class="search-bar-wrap">
    <form method="GET" action="" class="search-bar-form">
        <input type="text" name="search" placeholder="🔍 Name, cuisine or dish..." value="<?= e($_GET['search'] ?? '') ?>" autocomplete="off">
        <select name="country">
            <option value="">🌍 All Countries</option>
            <?php foreach ($countries as $c): ?>
                <option value="<?= e($c['country']) ?>" <?= (($_GET['country'] ?? '') === $c['country']) ? 'selected' : '' ?>>
                    <?= e($c['country']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="cuisine">
            <option value="">🍽 All Cuisines</option>
            <?php foreach ($cuisines as $c): ?>
                <option value="<?= e($c['cuisine']) ?>" <?= (($_GET['cuisine'] ?? '') === $c['cuisine']) ? 'selected' : '' ?>>
                    <?= e($c['cuisine']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="city" placeholder="📍 City" value="<?= e($_GET['city'] ?? '') ?>" autocomplete="off">
        <button type="submit" class="btn-search">Search</button>
        <?php if (!empty($_GET['search']) || !empty($_GET['country']) || !empty($_GET['city']) || !empty($_GET['cuisine'])): ?>
            <a href="<?= BASE_URL ?>restaurant" class="btn-clear">✕ Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="container">
    <div class="results-bar">
        <p class="result-count">
            <strong><?= count($restaurants) ?></strong> restaurant<?= count($restaurants) !== 1 ? 's' : '' ?> found
            <?php if (!empty($_GET['search']) || !empty($_GET['country']) || !empty($_GET['city']) || !empty($_GET['cuisine'])): ?>
                <span class="muted-note"> — filtered results</span>
            <?php endif; ?>
        </p>
    </div>

    <div class="card-grid">
        <?php foreach ($restaurants as $r): ?>
        <a href="<?= BASE_URL ?>restaurant/details/<?= (int) $r['id'] ?>" class="card fade-up">
            <div class="card-img">
                <?php if ($r['image']): ?>
                    <img src="<?= BASE_URL ?>uploads/restaurants/<?= e($r['image']) ?>"
                         alt="<?= e($r['name']) ?>"
                         loading="lazy">
                <?php else: ?>
                    <div class="card-img-placeholder">🍽</div>
                <?php endif; ?>
                <span class="badge-halal">HALAL ✓</span>
                <?php if (!empty($r['cuisine'])): ?>
                    <span class="badge-cuisine"><?= e($r['cuisine']) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h3 class="card-title"><?= e($r['name']) ?></h3>
                <p class="card-location">📍 <?= e($r['city']) ?>, <?= e($r['country']) ?></p>
                <p class="card-desc"><?= e($r['description'] ? mb_substr($r['description'], 0, 100) : 'Halal restaurant') ?></p>
                <div class="card-footer">
                    <span class="card-by">By <strong><?= e($r['added_by']) ?></strong></span>
                    <span class="card-arrow">→</span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>

        <?php if (empty($restaurants)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">😔</div>
            <h3>No restaurants found</h3>
            <p>Try adjusting your search filters, or be the first to add one!</p>
            <a href="<?= BASE_URL ?>restaurant/add">Add a Restaurant →</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
