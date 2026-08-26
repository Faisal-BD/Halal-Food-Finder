<?php $pageTitle = 'Halal Food Finder — Find Halal Restaurants Worldwide'; ?>
<?php $pageDesc = 'Discover verified halal restaurants near you and around the world. Community-driven, always up to date.'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-content">
            <div class="hero-badge">🌍 Available in Every Country</div>
            <h1>Find <span class="highlight">Halal Food</span><br>Anywhere in the World</h1>
            <p class="hero-sub">A community-driven platform where Muslims worldwide share and discover certified halal restaurants in every country.</p>

            <form action="<?= BASE_URL ?>restaurant" method="GET" class="hero-search">
                <input type="text" name="search" placeholder="🔍 Restaurant or cuisine..." autocomplete="off">
                <input type="text" name="country" placeholder="🌍 Country" autocomplete="off">
                <input type="text" name="city" placeholder="📍 City" autocomplete="off">
                <button type="submit" class="hero-search-btn">Search</button>
            </form>
        </div>

        <div class="hero-visual">
            <div class="hero-globe">
                <div class="globe-outer"></div>
                <div class="globe-inner"></div>
                <div class="globe-emoji">☪</div>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <strong><?= (int) $stats['restaurants'] ?>+</strong>
                    <span>Restaurants</span>
                </div>
                <div class="hero-stat">
                    <strong><?= (int) $stats['countries'] ?>+</strong>
                    <span>Countries</span>
                </div>
                <div class="hero-stat">
                    <strong>100%</strong>
                    <span>Halal</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
    <div class="trust-bar-inner">
        <div class="trust-item">
            <strong class="stat-num"><?= (int) $stats['restaurants'] ?></strong>
            <span>Halal Restaurants</span>
        </div>
        <div class="trust-item">
            <strong class="stat-num"><?= (int) $stats['countries'] ?></strong>
            <span>Countries Covered</span>
        </div>
        <div class="trust-item">
            <strong>100%</strong>
            <span>Community Verified</span>
        </div>
    </div>
</div>

<!-- FEATURE STRIP -->
<div class="feature-strip">
    <div class="feature-strip-inner">
        <div class="feature-item fade-up">
            <div class="feature-icon">🔍</div>
            <div>
                <h4>Easy to Search</h4>
                <p>Search by name, city, or country to find halal options wherever you are.</p>
            </div>
        </div>
        <div class="feature-item fade-up" style="transition-delay:0.1s">
            <div class="feature-icon">🤝</div>
            <div>
                <h4>Community Driven</h4>
                <p>Every listing is added and reviewed by members of the Muslim community.</p>
            </div>
        </div>
        <div class="feature-item fade-up" style="transition-delay:0.2s">
            <div class="feature-icon">✅</div>
            <div>
                <h4>Admin Verified</h4>
                <p>All submissions go through an admin review before going live on the platform.</p>
            </div>
        </div>
    </div>
</div>

<!-- RECENTLY ADDED -->
<section class="section">
    <div class="section-header">
        <h2>Recently Added <span>Restaurants</span></h2>
        <a href="<?= BASE_URL ?>restaurant" class="see-all">View All →</a>
    </div>

    <div class="card-grid">
        <?php foreach ($featured as $r): ?>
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

        <?php if (empty($featured)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🕌</div>
            <h3>No restaurants yet</h3>
            <p>Be the first to contribute to our global halal directory.</p>
            <a href="<?= BASE_URL ?>restaurant/add">Add a Restaurant →</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="cta-inner">
        <h2>Know a Halal Restaurant?</h2>
        <p>Help fellow Muslims around the world by adding it to our community directory.</p>
        <a href="<?= BASE_URL ?>restaurant/add" class="btn-primary">
            🕌 Add a Restaurant
        </a>
    </div>
</section>

<?php require_once 'app/views/partials/footer.php'; ?>
