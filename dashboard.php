<?php
require __DIR__ . '/includes/utils.php';
require_auth();

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>InstaLite Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <div class="nav">
        <div style="color:white;font-weight:700;">InstaLite Dashboard</div>
        <div>
            <span style="color:white;margin-right:1rem;">Hi, <?= htmlspecialchars($user['username']) ?></span>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="split">
        <div class="card" style="background:white;">
            <h2>Quick actions</h2>
            <p>Access your CRUD sandbox and manage sample posts.</p>
            <a class="btn btn-primary" href="crud.php">Open InstaLite CRUD</a>
        </div>
        <div class="card" style="background:white;">
            <h2>Session info</h2>
            <ul>
                <li>Username: <?= htmlspecialchars($user['username']) ?></li>
                <li>Email: <?= htmlspecialchars($user['email'] ?? 'google mock') ?></li>
                <li>Signed in via: <?= isset($user['google_mock']) ? 'Google mock' : 'Password' ?></li>
            </ul>
        </div>
    </div>
</div>
</body>
</html>

