<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Blood Donation Coordination System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="auth-body">
<div class="auth-card auth-card-wide">
    <h1>🩸 BloodConnect</h1>
    <h2>Create an account</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/index.php?url=auth/register">
        <div class="form-row">
            <div>
                <label>Full Name</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            <div>
                <label>Email Address</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div>
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>I want to register as</label>
                <select name="role" required>
                    <option value="donor">Donor</option>
                    <option value="requester">Requester (need blood)</option>
                </select>
            </div>
            <div>
                <label>Blood Group</label>
                <select name="blood_group">
                    <option value="">-- Select --</option>
                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                        <option value="<?= $bg ?>"><?= $bg ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
            <div>
                <label>Address</label>
                <input type="text" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <p class="switch-link">Already have an account?
        <a href="<?= BASE_URL ?>/index.php?url=auth/login">Login here</a>
    </p>
</div>
</body>
</html>
