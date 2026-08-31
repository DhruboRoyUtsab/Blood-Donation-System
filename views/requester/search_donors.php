<h2>Donor Directory</h2>

<div class="card">
    <form method="GET" action="<?= BASE_URL ?>/index.php" class="filter-form">
        <input type="hidden" name="url" value="requester/searchDonors">
        <label>Filter by Blood Group:</label>
        <select name="blood_group" onchange="this.form.submit()">
            <option value="">All Groups</option>
            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                <option value="<?= $bg ?>" <?= $bloodGroup === $bg ? 'selected' : '' ?>><?= $bg ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="card">
    <?php if (empty($donors)): ?>
        <p class="muted">No available donors found for this blood group.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Name</th><th>Blood Group</th><th>Phone</th><th>Address</th></tr></thead>
            <tbody>
            <?php foreach ($donors as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['name']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($d['blood_group']) ?></span></td>
                    <td><?= htmlspecialchars($d['phone'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($d['address'] ?? 'N/A') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
