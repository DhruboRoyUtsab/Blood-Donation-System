<h2>Donor Dashboard</h2>

<div class="stats-row">
    <div class="stat-card">
        <span class="stat-number"><?= htmlspecialchars($user['blood_group'] ?? 'N/A') ?></span>
        <span class="stat-label">Your Blood Group</span>
    </div>
    <div class="stat-card">
        <span class="stat-number"><?= $completedCount ?></span>
        <span class="stat-label">Completed Donations</span>
    </div>
    <div class="stat-card">
        <span class="stat-number"><?= count($openRequests) ?></span>
        <span class="stat-label">Matching Open Requests</span>
    </div>
</div>

<div class="card">
    <h3>Availability Status</h3>
    <p>
        You are currently:
        <strong class="<?= $user['is_available'] ? 'text-green' : 'text-red' ?>">
            <?= $user['is_available'] ? 'AVAILABLE to donate' : 'NOT AVAILABLE' ?>
        </strong>
    </p>
    <form method="POST" action="<?= BASE_URL ?>/index.php?url=donor/toggleAvailability">
        <button type="submit" class="btn <?= $user['is_available'] ? 'btn-secondary' : 'btn-primary' ?>">
            <?= $user['is_available'] ? 'Mark as Unavailable' : 'Mark as Available' ?>
        </button>
    </form>
</div>

<div class="card">
    <h3>Open Requests Matching Your Blood Group (<?= htmlspecialchars($user['blood_group'] ?? '') ?>)</h3>
    <?php if (empty($openRequests)): ?>
        <p class="muted">No matching requests right now. Check back later!</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Patient</th><th>Blood Group</th><th>Hospital</th><th>Urgency</th><th>Units</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php foreach ($openRequests as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['patient_name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($r['hospital']) ?></td>
                    <td><span class="urgency urgency-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
                    <td><?= (int) $r['units_needed'] ?></td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?url=donor/pledge/<?= $r['id'] ?>">
                            <button type="submit" class="btn btn-small btn-primary">Pledge to Donate</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/index.php?url=donor/browseRequests" class="btn btn-secondary">Browse All Requests</a>
</div>

<div class="card">
    <h3>Your Recent Donation Activity</h3>
    <?php if (empty($myDonations)): ?>
        <p class="muted">You haven't pledged any donations yet.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Patient</th><th>Blood Group</th><th>Hospital</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach (array_slice($myDonations, 0, 5) as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['patient_name']) ?></td>
                    <td><?= htmlspecialchars($d['blood_group']) ?></td>
                    <td><?= htmlspecialchars($d['hospital']) ?></td>
                    <td><span class="badge"><?= ucfirst($d['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <a href="<?= BASE_URL ?>/index.php?url=donor/history" class="btn btn-secondary">View Full History</a>
    <?php endif; ?>
</div>
