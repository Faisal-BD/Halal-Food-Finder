<?php $pageTitle = 'Add a Halal Restaurant — Halal Food Finder'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card wide">
        <div class="auth-header">
            <div class="auth-logo">🕌</div>
            <h2>Add a Halal Restaurant</h2>
            <p class="auth-sub">Your submission will be reviewed by our admin before going live.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><span class="alert-icon">⚠️</span><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" id="addForm">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Restaurant Name <span class="req">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Al-Noor Restaurant"
                           value="<?= e($_POST['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="+1 234 567 8900"
                           value="<?= e($_POST['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Full Address <span class="req">*</span></label>
                <input type="text" name="address" required placeholder="Street address, neighbourhood"
                       value="<?= e($_POST['address'] ?? '') ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>City <span class="req">*</span></label>
                    <input type="text" name="city" required placeholder="e.g. London"
                           value="<?= e($_POST['city'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Country <span class="req">*</span></label>
                    <input type="text" name="country" required placeholder="e.g. United Kingdom"
                           value="<?= e($_POST['country'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Cuisine Type</label>
                <input type="text" name="cuisine" list="cuisineList" placeholder="e.g. Turkish, Indian, Mediterranean..."
                       value="<?= e($_POST['cuisine'] ?? '') ?>">
                <datalist id="cuisineList">
                    <option>Middle Eastern</option><option>Turkish</option><option>Indian</option>
                    <option>Pakistani</option><option>Bengali</option><option>Mediterranean</option>
                    <option>Moroccan</option><option>Egyptian</option><option>Malay</option>
                    <option>Indonesian</option><option>Persian</option><option>Afghan</option>
                    <option>American</option><option>Fast Food</option><option>Seafood</option>
                </datalist>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" placeholder="Tell us about this restaurant — cuisine type, specialties, ambience..."><?= e($_POST['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Restaurant Photo</label>
                <div class="file-input-wrap" id="fileWrap" onclick="document.getElementById('imageInput').click()">
                    <div class="file-icon">📷</div>
                    <p>Click to upload a photo</p>
                    <p class="file-name-display" id="fileName">JPG, PNG or WEBP — max 5MB</p>
                    <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>

            <button type="submit" class="btn-full">🕌 Submit Restaurant</button>
        </form>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
