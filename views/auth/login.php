<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Blood Donation Coordination System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="auth-body">
<div class="auth-card">
    <h1>🩸 BloodConnect</h1>
    <h2>Login to your account</h2>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/index.php?url=auth/login">
        <label>Email Address</label>
        <input type="email" name="email" required autofocus value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label>Password</label>
        <input type="password" name="password" required>

        <label class="checkbox-label">
            <input type="checkbox" name="remember" value="1"> Remember me on this device
        </label>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="switch-link">Don't have an account?
        <a href="<?= BASE_URL ?>/index.php?url=auth/register">Register here</a>
    </p>

    <p class="hint">Demo admin: admin@blooddonation.com / password</p>
</div>
</body>
</html>
