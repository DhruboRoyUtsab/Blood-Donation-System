<h2>My Donation History</h2>

<div class="card">
    <?php if (empty($myDonations)): ?>
        <p class="muted">You haven't pledged any donations yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Patient</th><th>Blood Group</th><th>Hospital</th><th>Urgency</th><th>Pledge Date</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($myDonations as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['patient_name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($d['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($d['hospital']) ?></td>
                    <td><span class="urgency urgency-<?= $d['urgency'] ?>"><?= ucfirst($d['urgency']) ?></span></td>
                    <td><?= htmlspecialchars($d['created_at']) ?></td>
                    <td><span class="badge"><?= ucfirst($d['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
