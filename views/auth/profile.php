<h2>My Profile</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="<?= BASE_URL ?>/index.php?url=auth/profile">
        <div class="form-row">
            <div>
                <label>Full Name</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($user['name']) ?>">
            </div>
            <div>
                <label>Email (cannot be changed)</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <div>
                <label>Blood Group</label>
                <select name="blood_group">
                    <option value="">-- Select --</option>
                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                        <option value="<?= $bg ?>" <?= $user['blood_group'] === $bg ? 'selected' : '' ?>><?= $bg ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>

<div class="card">
    <h3>Change Password</h3>
    <a href="<?= BASE_URL ?>/index.php?url=auth/changePassword" class="btn btn-secondary">Change Password</a>
</div>
