<?php $pageTitle = 'Manage Users — Halal Food Finder Admin'; ?>
<?php require_once 'app/views/partials/header.php'; ?>

<div class="admin-wrap">
    <?php $active = 'users'; require 'app/views/admin/_sidebar.php'; ?>

    <div class="admin-content">
        <div class="admin-page-header">
            <h1>All Users</h1>
            <p class="admin-sub">Manage registered users on the platform.</p>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Country</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><strong><?= e($u['name']) ?></strong></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['country'] ?? '—') ?></td>
                        <td>
                            <span class="status-badge <?= $u['role'] === 'admin' ? 'approved' : 'pending' ?>">
                                <?= ucfirst(e($u['role'])) ?>
                            </span>
                        </td>
                        <td class="text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if ($u['role'] !== 'admin'): ?>
                                <form method="post" action="<?= BASE_URL ?>admin/deleteUser/<?= (int) $u['id'] ?>" class="inline-form"
                                      onsubmit="return confirm('Delete this user and all their restaurants?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-delete">🗑 Delete</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="7" class="empty-td">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/partials/footer.php'; ?>
