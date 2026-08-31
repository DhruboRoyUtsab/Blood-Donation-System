<h2>Manage All Blood Requests</h2>

<div class="card">
    <table class="table">
        <thead>
            <tr><th>Patient</th><th>Blood Group</th><th>Hospital</th><th>Urgency</th><th>Requested By</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php foreach ($requests as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['patient_name']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                <td><?= htmlspecialchars($r['hospital']) ?></td>
                <td><span class="urgency urgency-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
                <td><?= htmlspecialchars($r['requester_name']) ?></td>
                <td><span class="badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                <td>
                    <?php if (!in_array($r['status'], ['fulfilled', 'cancelled'], true)): ?>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?url=admin/cancelRequest/<?= $r['id'] ?>">
                            <button type="submit" class="btn btn-small btn-secondary">Cancel</button>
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
