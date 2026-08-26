<?php $pageTitle = 'Manage Restaurants — Halal Food Finder Admin'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="admin-wrap">
    <?php $active = 'restaurants'; require 'app/views/admin/_sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-page-header">
            <h1>All Restaurants</h1>
            <p class="admin-sub">Manage, approve, edit or remove restaurant listings.</p>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Added By</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($restaurants as $i => $r): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><strong><?= e($r['name']) ?></strong></td>
                        <td><?= e($r['city']) ?></td>
                        <td><?= e($r['country']) ?></td>
                        <td><?= e($r['added_by']) ?></td>
                        <td><span class="status-badge <?= e($r['status']) ?>"><?= ucfirst(e($r['status'])) ?></span></td>
                        <td class="text-muted"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="<?= BASE_URL ?>admin/editRestaurant/<?= (int) $r['id'] ?>" class="btn-view">✏️ Edit</a>
                                <?php if ($r['status'] !== 'approved'): ?>
                                    <form method="post" action="<?= BASE_URL ?>admin/approve/<?= (int) $r['id'] ?>" class="inline-form">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-approve">✓ Approve</button>
                                    </form>
                                <?php endif; ?>
                                <?php if ($r['status'] !== 'rejected'): ?>
                                    <form method="post" action="<?= BASE_URL ?>admin/reject/<?= (int) $r['id'] ?>" class="inline-form">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-reject">✗ Reject</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="<?= BASE_URL ?>admin/deleteRestaurant/<?= (int) $r['id'] ?>" class="inline-form"
                                      onsubmit="return confirm('Delete this restaurant permanently?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($restaurants)): ?>
                        <tr><td colspan="8" class="empty-td">No restaurants found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
