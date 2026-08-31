<h2>Manage Users</h2>

<div class="card">
    <table class="table">
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Blood Group</th><th>Status</th><th>Joined</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge"><?= ucfirst($u['role']) ?></span></td>
                <td><?= htmlspecialchars($u['blood_group'] ?? '-') ?></td>
                <td><span class="badge status-<?= $u['status'] === 'active' ? 'fulfilled' : 'cancelled' ?>"><?= ucfirst($u['status']) ?></span></td>
                <td><?= htmlspecialchars($u['created_at']) ?></td>
                <td>
                    <?php if ($u['role'] !== 'admin'): ?>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?url=admin/toggleUserStatus/<?= $u['id'] ?>">
                            <button type="submit" class="btn btn-small <?= $u['status'] === 'active' ? 'btn-secondary' : 'btn-primary' ?>">
                                <?= $u['status'] === 'active' ? 'Block' : 'Unblock' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
