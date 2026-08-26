<?php $pageTitle = 'Edit Restaurant — Halal Food Finder Admin'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="admin-wrap">
    <?php $active = 'restaurants'; require 'app/views/admin/_sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-page-header">
            <a href="<?= BASE_URL ?>admin/restaurants" class="btn-back edit-back">← Back to Restaurants</a>
            <h1>Edit Restaurant</h1>
            <p class="admin-sub">Editing: <strong><?= e($restaurant['name']) ?></strong></p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><span class="alert-icon">⚠️</span><?= e($error) ?></div>
        <?php endif; ?>

        <div class="edit-grid">
            <!-- Form -->
            <div class="table-wrap edit-panel">
                <form method="POST" action="" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Restaurant Name <span class="req">*</span></label>
                            <input type="text" name="name" required
                                   value="<?= e($restaurant['name']) ?>" placeholder="e.g. Al-Noor Restaurant">
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone"
                                   value="<?= e($restaurant['phone'] ?? '') ?>" placeholder="+1 234 567 8900">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Full Address <span class="req">*</span></label>
                        <input type="text" name="address" required
                               value="<?= e($restaurant['address']) ?>" placeholder="Street address, neighbourhood">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>City <span class="req">*</span></label>
                            <input type="text" name="city" required
                                   value="<?= e($restaurant['city']) ?>" placeholder="e.g. London">
                        </div>
                        <div class="form-group">
                            <label>Country <span class="req">*</span></label>
                            <input type="text" name="country" required
                                   value="<?= e($restaurant['country']) ?>" placeholder="e.g. United Kingdom">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Cuisine Type</label>
                            <input type="text" name="cuisine"
                                   value="<?= e($restaurant['cuisine'] ?? '') ?>" placeholder="e.g. Turkish">
                        </div>
                        <div class="form-group">
                            <label>Status <span class="req">*</span></label>
                            <select name="status">
                                <option value="pending"  <?= $restaurant['status'] === 'pending'  ? 'selected' : '' ?>>⏳ Pending</option>
                                <option value="approved" <?= $restaurant['status'] === 'approved' ? 'selected' : '' ?>>✅ Approved</option>
                                <option value="rejected" <?= $restaurant['status'] === 'rejected' ? 'selected' : '' ?>>❌ Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5"
                                  placeholder="Tell us about this restaurant..."><?= e($restaurant['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Replace Photo <span class="form-hint hint-inline">(leave empty to keep current)</span></label>
                        <div class="file-input-wrap" onclick="document.getElementById('imageInput').click()">
                            <div class="file-icon">📷</div>
                            <p>Click to upload a new photo</p>
                            <p class="file-name-display" id="fileName">JPG, PNG or WEBP — max 5MB</p>
                            <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>

                    <div class="edit-actions">
                        <button type="submit" class="btn-full btn-inline-save">💾 Save Changes</button>
                        <a href="<?= BASE_URL ?>admin/restaurants" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>

            <!-- Preview panel -->
            <div class="edit-side">
                <div class="table-wrap edit-side-card">
                    <p class="panel-label">Current Photo</p>
                    <?php if ($restaurant['image']): ?>
                        <img src="<?= BASE_URL ?>uploads/restaurants/<?= e($restaurant['image']) ?>"
                             alt="Current photo" id="previewImg" class="edit-preview-img">
                    <?php else: ?>
                        <div id="previewImg" class="edit-preview-placeholder">🍽</div>
                    <?php endif; ?>
                </div>

                <div class="table-wrap edit-side-card">
                    <p class="panel-label">Restaurant Info</p>
                    <div class="info-list">
                        <div class="info-row"><span>🆔</span><span>ID: <strong>#<?= (int) $restaurant['id'] ?></strong></span></div>
                        <div class="info-row"><span>🙋</span><span>By: <strong><?= e($restaurant['added_by']) ?></strong></span></div>
                        <div class="info-row"><span>📅</span><span>Listed: <strong><?= date('d M Y', strtotime($restaurant['created_at'])) ?></strong></span></div>
                        <div class="info-row"><span>🔖</span><span>Status: <span class="status-badge <?= e($restaurant['status']) ?>"><?= ucfirst(e($restaurant['status'])) ?></span></span></div>
                    </div>
                </div>

                <div class="danger-zone">
                    <p class="panel-label danger-label">⚠️ Danger Zone</p>
                    <form method="post" action="<?= BASE_URL ?>admin/deleteRestaurant/<?= (int) $restaurant['id'] ?>"
                          onsubmit="return confirm('Permanently delete this restaurant? This cannot be undone.')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-delete btn-delete-full">🗑 Delete Restaurant</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Live image preview on file select
document.getElementById('imageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        const file = this.files[0];
        const size = (file.size / 1024 / 1024).toFixed(1);

        if (file.size > 5 * 1024 * 1024) {
            document.getElementById('fileName').textContent = '⚠️ Too large! Max 5MB.';
            document.getElementById('fileName').style.color = '#dc2626';
            this.value = '';
            return;
        }

        document.getElementById('fileName').textContent = file.name + ' (' + size + ' MB)';
        document.getElementById('fileName').style.color = 'var(--green)';

        const reader = new FileReader();
        reader.onload = function (ev) {
            const preview = document.getElementById('previewImg');
            if (preview.tagName === 'IMG') {
                preview.src = ev.target.result;
            } else {
                const img = document.createElement('img');
                img.id = 'previewImg';
                img.src = ev.target.result;
                img.className = 'edit-preview-img';
                preview.replaceWith(img);
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php require_once 'app/views/partials/footer.php'; ?>
