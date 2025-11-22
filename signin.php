<?php
require __DIR__ . '/includes/utils.php';

$errors = [];
$flash = get_flash();
$values = ['identifier' => ''];

if (isset($_GET['mock_google'])) {
    $_SESSION['user'] = [
        'id' => 'google_'.uniqid(),
        'username' => 'google.friend',
        'email' => 'mock-user@gmail.com',
        'google_mock' => true
    ];
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['identifier'] = sanitize($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($values['identifier'] === '' || $password === '') {
        $errors['form'] = 'Please fill in both fields.';
    } else {
        $user = find_user($values['identifier']);
        if (!$user) {
            $errors['form'] = 'Account not found.';
        } elseif (!password_verify($password, $user['password'])) {
            $errors['form'] = 'Wrong password.';
        } else {
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>InstaLite Sign In</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <div class="split">
        <div class="card" style="background:rgba(255,255,255,0.9);">
            <div class="logo">InstaLite</div>
            <?php if ($flash): ?>
                <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>
            <?php if (isset($errors['form'])): ?>
                <div class="alert alert-error"><?= $errors['form'] ?></div>
            <?php endif; ?>
            <form method="post" novalidate>
                <div>
                    <label for="identifier">Username or Email</label>
                    <input type="text" id="identifier" name="identifier" value="<?= $values['identifier'] ?>">
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
                <button class="btn btn-primary" type="submit">Log In</button>
            </form>
            <button class="google-btn" type="button" style="margin-top:1rem;" onclick="window.location='signin.php?mock_google=1'">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="">
                Login with Google
            </button>
            <p class="text-center" style="margin-top:1rem;">Don't have an account?
                <a class="link" href="signup.php">Create one</a>
            </p>
        </div>
        <div class="hero-copy">
            <h1>Welcome back 👋</h1>
            <p>Jump into your InstaLite dashboard to manage posts, curate your gallery, and keep the vibe going. We kept the login flow intentionally familiar.</p>
            <p class="text-muted">Need help? Reach us at help@instalite.fake.</p>
        </div>
    </div>
</div>
</body>
</html>

