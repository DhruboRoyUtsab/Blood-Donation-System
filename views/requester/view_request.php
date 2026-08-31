<h2>Request Details</h2>

<div class="card">
    <table class="detail-table">
        <tr><th>Patient Name</th><td><?= htmlspecialchars($request['patient_name']) ?></td></tr>
        <tr><th>Blood Group</th><td><span class="badge"><?= htmlspecialchars($request['blood_group']) ?></span></td></tr>
        <tr><th>Units Needed</th><td><?= (int) $request['units_needed'] ?></td></tr>
        <tr><th>Hospital</th><td><?= htmlspecialchars($request['hospital']) ?></td></tr>
        <tr><th>Urgency</th><td><span class="urgency urgency-<?= $request['urgency'] ?>"><?= ucfirst($request['urgency']) ?></span></td></tr>
        <tr><th>Additional Info</th><td><?= nl2br(htmlspecialchars($request['additional_info'])) ?></td></tr>
        <tr><th>Status</th><td><span class="badge status-<?= $request['status'] ?>"><?= ucfirst($request['status']) ?></span></td></tr>
        <tr><th>Posted On</th><td><?= htmlspecialchars($request['created_at']) ?></td></tr>
    </table>

    <?php if (!in_array($request['status'], ['fulfilled', 'cancelled'], true)): ?>
        <form method="POST" action="<?= BASE_URL ?>/index.php?url=requester/updateStatus/<?= $request['id'] ?>" class="inline-form">
            <button type="submit" name="status" value="fulfilled" class="btn btn-primary">Mark as Fulfilled</button>
            <button type="submit" name="status" value="cancelled" class="btn btn-secondary">Cancel Request</button>
        </form>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Donors Who Pledged</h3>
    <?php if (empty($pledges)): ?>
        <p class="muted">No donors have pledged yet.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Donor Name</th><th>Blood Group</th><th>Phone</th><th>Pledged On</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($pledges as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['donor_name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($p['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($p['donor_phone'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['created_at']) ?></td>
                    <td><span class="badge"><?= ucfirst($p['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
