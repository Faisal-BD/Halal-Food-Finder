<?php $pageTitle = 'Admin Dashboard — Halal Food Finder'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="admin-wrap">
    <?php $active = 'dashboard'; require 'app/views/admin/_sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-page-header">
            <h1>Dashboard</h1>
            <p class="admin-sub">Welcome back, <strong><?= e($_SESSION['user_name']) ?></strong>! Here's an overview.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card green">
                <div class="stat-card-bar"></div>
                <span class="stat-num"><?= (int) $counts['approved'] ?></span>
                <span class="stat-label">Approved Restaurants</span>
            </div>
            <div class="stat-card orange">
                <div class="stat-card-bar"></div>
                <span class="stat-num"><?= (int) $counts['pending'] ?></span>
                <span class="stat-label">Pending Approval</span>
            </div>
            <div class="stat-card blue">
                <div class="stat-card-bar"></div>
                <span class="stat-num"><?= (int) $counts['total'] ?></span>
                <span class="stat-label">Total Restaurants</span>
            </div>
            <div class="stat-card purple">
                <div class="stat-card-bar"></div>
                <span class="stat-num"><?= (int) $counts['users'] ?></span>
                <span class="stat-label">Registered Users</span>
            </div>
        </div>

        <h2 class="section-title">⏳ Pending Restaurants</h2>
        <?php if (empty($pending)): ?>
            <div class="alert alert-success"><span class="alert-icon">✅</span> No pending restaurants — all caught up!</div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Restaurant</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Submitted By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending as $r): ?>
                    <tr>
                        <td><strong><?= e($r['name']) ?></strong></td>
                        <td><?= e($r['city']) ?></td>
                        <td><?= e($r['country']) ?></td>
                        <td><?= e($r['added_by']) ?></td>
                        <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <form method="post" action="<?= BASE_URL ?>admin/approve/<?= (int) $r['id'] ?>" class="inline-form">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-approve">✓ Approve</button>
                                </form>
                                <form method="post" action="<?= BASE_URL ?>admin/reject/<?= (int) $r['id'] ?>" class="inline-form">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-reject">✗ Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
