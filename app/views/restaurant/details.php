<?php $pageTitle = e($restaurant['name']) . ' — Halal Food Finder'; ?>
<?php $pageDesc = mb_substr($restaurant['description'] ?? '', 0, 155); ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="details-wrap">
    <div class="details-back">
        <a href="<?= BASE_URL ?>restaurant" class="btn-back">← Back to Restaurants</a>
    </div>

    <div class="details-grid">
        <!-- Image -->
        <div class="details-img-wrap">
            <?php if ($restaurant['image']): ?>
                <img src="<?= BASE_URL ?>uploads/restaurants/<?= e($restaurant['image']) ?>"
                     alt="<?= e($restaurant['name']) ?>">
            <?php else: ?>
                <div class="details-img-placeholder">🍽</div>
            <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="details-body">
            <div class="details-badges">
                <span class="badge-halal big">✓ HALAL VERIFIED</span>
                <?php if (!empty($restaurant['cuisine'])): ?>
                    <span class="badge-cuisine big"><?= e($restaurant['cuisine']) ?></span>
                <?php endif; ?>
            </div>
            <h1><?= e($restaurant['name']) ?></h1>

            <div class="details-info">
                <div class="details-info-item">
                    <span class="details-info-icon">📍</span>
                    <span><?= e($restaurant['address']) ?>, <?= e($restaurant['city']) ?>, <?= e($restaurant['country']) ?></span>
                </div>
                <?php if (!empty($restaurant['phone'])): ?>
                <div class="details-info-item">
                    <span class="details-info-icon">📞</span>
                    <a href="tel:<?= e($restaurant['phone']) ?>" class="details-phone">
                        <?= e($restaurant['phone']) ?>
                    </a>
                </div>
                <?php endif; ?>
                <div class="details-info-item">
                    <span class="details-info-icon">🌍</span>
                    <span><?= e($restaurant['country']) ?></span>
                </div>
            </div>

            <?php if (!empty($restaurant['description'])): ?>
            <div class="details-section">
                <h3>About This Restaurant</h3>
                <p class="details-desc-text"><?= nl2br(e($restaurant['description'])) ?></p>
            </div>
            <?php endif; ?>

            <div class="details-meta-card">
                <p>
                    <span class="details-info-icon">🙋</span>
                    Added by: <strong><?= e($restaurant['added_by']) ?></strong>
                </p>
                <p>
                    <span class="details-info-icon">📅</span>
                    Listed on: <strong><?= date('d F Y', strtotime($restaurant['created_at'])) ?></strong>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
