<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Coordination System</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="navbar-inner">
        <a class="brand" href="<?= BASE_URL ?>/index.php?url=auth/dashboard">🩸 BloodConnect</a>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="welcome">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>
                    <small>(<?= htmlspecialchars($_SESSION['user_role']) ?>)</small>
                </span>

                <?php if ($_SESSION['user_role'] === 'donor'): ?>
                    <a href="<?= BASE_URL ?>/index.php?url=donor/dashboard">Dashboard</a>
                    <a href="<?= BASE_URL ?>/index.php?url=donor/browseRequests">Browse Requests</a>
                    <a href="<?= BASE_URL ?>/index.php?url=donor/history">History</a>
                <?php elseif ($_SESSION['user_role'] === 'requester'): ?>
                    <a href="<?= BASE_URL ?>/index.php?url=requester/dashboard">Dashboard</a>
                    <a href="<?= BASE_URL ?>/index.php?url=requester/createRequest">New Request</a>
                    <a href="<?= BASE_URL ?>/index.php?url=requester/searchDonors">Find Donors</a>
                <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/index.php?url=admin/dashboard">Dashboard</a>
                    <a href="<?= BASE_URL ?>/index.php?url=admin/manageUsers">Manage Users</a>
                    <a href="<?= BASE_URL ?>/index.php?url=admin/manageRequests">Manage Requests</a>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>/index.php?url=auth/profile">Profile</a>
                <a href="<?= BASE_URL ?>/index.php?url=auth/logout" class="logout">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/index.php?url=auth/login">Login</a>
                <a href="<?= BASE_URL ?>/index.php?url=auth/register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>
