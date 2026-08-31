<h2>Browse Blood Requests</h2>

<div class="card">
    <form method="GET" action="<?= BASE_URL ?>/index.php" class="filter-form">
        <input type="hidden" name="url" value="donor/browseRequests">
        <label>Filter by Blood Group:</label>
        <select name="blood_group" onchange="this.form.submit()">
            <option value="">All Groups</option>
            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                <option value="<?= $bg ?>" <?= $filterGroup === $bg ? 'selected' : '' ?>><?= $bg ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="card">
    <?php if (empty($openRequests)): ?>
        <p class="muted">No open requests found.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Patient</th><th>Blood Group</th><th>Hospital</th><th>Urgency</th><th>Units</th><th>Requested By</th><th>Action</th></tr>
            </thead>
            <tbody>
            <?php foreach ($openRequests as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['patient_name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($r['hospital']) ?></td>
                    <td><span class="urgency urgency-<?= $r['urgency'] ?>"><?= ucfirst($r['urgency']) ?></span></td>
                    <td><?= (int) $r['units_needed'] ?></td>
                    <td><?= htmlspecialchars($r['requester_name']) ?></td>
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
</div>
