<h2>Admin Dashboard</h2>

<div class="stats-row">
    <div class="stat-card">
        <span class="stat-number"><?= $stats['total_donors'] ?></span>
        <span class="stat-label">Total Donors</span>
    </div>
    <div class="stat-card">
        <span class="stat-number"><?= $stats['total_requesters'] ?></span>
        <span class="stat-label">Total Requesters</span>
    </div>
    <div class="stat-card">
        <span class="stat-number"><?= $stats['pending_requests'] ?></span>
        <span class="stat-label">Pending Requests</span>
    </div>
    <div class="stat-card">
        <span class="stat-number"><?= $stats['fulfilled_requests'] ?></span>
        <span class="stat-label">Fulfilled Requests</span>
    </div>
    <div class="stat-card">
        <span class="stat-number"><?= $stats['total_donations'] ?></span>
        <span class="stat-label">Total Pledges</span>
    </div>
</div>

<div class="card">
    <a href="<?= BASE_URL ?>/index.php?url=admin/manageUsers" class="btn btn-primary">Manage Users</a>
    <a href="<?= BASE_URL ?>/index.php?url=admin/manageRequests" class="btn btn-secondary">Manage Requests</a>
</div>

<div class="card">
    <h3>Recent Blood Requests</h3>
    <?php if (empty($recentRequests)): ?>
        <p class="muted">No requests posted yet.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Patient</th><th>Blood Group</th><th>Requested By</th><th>Status</th><th>Posted On</th></tr></thead>
            <tbody>
            <?php foreach ($recentRequests as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['patient_name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($r['requester_name']) ?></td>
                    <td><span class="badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                    <td><?= htmlspecialchars($r['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
