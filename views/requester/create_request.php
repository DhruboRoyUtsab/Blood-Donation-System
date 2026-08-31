<h2>Post a New Blood Request</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card card-narrow">
    <form method="POST" action="<?= BASE_URL ?>/index.php?url=requester/createRequest">
        <label>Patient Name</label>
        <input type="text" name="patient_name" required value="<?= htmlspecialchars($_POST['patient_name'] ?? '') ?>">

        <div class="form-row">
            <div>
                <label>Blood Group Needed</label>
                <select name="blood_group" required>
                    <option value="">-- Select --</option>
                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                        <option value="<?= $bg ?>"><?= $bg ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Units Needed</label>
                <input type="number" name="units_needed" min="1" value="<?= htmlspecialchars($_POST['units_needed'] ?? 1) ?>" required>
            </div>
        </div>

        <label>Hospital Name</label>
        <input type="text" name="hospital" required value="<?= htmlspecialchars($_POST['hospital'] ?? '') ?>">

        <label>Urgency</label>
        <select name="urgency" required>
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
            <option value="critical">Critical</option>
        </select>

        <label>Additional Information</label>
        <textarea name="additional_info" rows="3"><?= htmlspecialchars($_POST['additional_info'] ?? '') ?></textarea>

        <button type="submit" class="btn btn-primary">Post Request</button>
    </form>
</div>
