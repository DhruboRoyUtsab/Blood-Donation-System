<h2>Requester Dashboard</h2>

<div class="card">
    <a href="<?= BASE_URL ?>/index.php?url=requester/createRequest" class="btn btn-primary">+ Post a New Blood Request</a>
    <a href="<?= BASE_URL ?>/index.php?url=requester/searchDonors" class="btn btn-secondary">Search Donor Directory</a>
</div>

<div class="card">
    <h3>My Blood Requests</h3>
    <?php if (empty($myRequests)): ?>
        <p class="muted">You haven't posted any requests yet.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Patient</th><th>Blood Group</th><th>Hospital</th><th>Urgency</th><th>Status</th><th>Posted On</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($myRequests as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['patient_name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($r['hospital']) ?></td>
                    <td><span class="urgency urgency-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
                    <td><span class="badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                    <td><?= htmlspecialchars($r['created_at']) ?></td>
                    <td><a href="<?= BASE_URL ?>/index.php?url=requester/viewRequest/<?= $r['id'] ?>" class="btn btn-small btn-secondary">View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
