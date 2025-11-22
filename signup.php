<?php
require __DIR__ . '/includes/utils.php';

$errors = [];
$values = ['username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['username'] = sanitize($_POST['username'] ?? '');
    $values['email'] = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($values['username'] === '') {
        $errors['username'] = 'Username is required.';
    }
    if ($values['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }
    if ($confirm === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirm !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (find_user($values['username']) || find_user($values['email'])) {
        $errors['username'] = 'Username or email already exists.';
    }

    if (!$errors) {
        create_user(
            $values['username'],
            $values['email'],
            password_hash($password, PASSWORD_BCRYPT)
        );
        set_flash('success', 'Account created! Please sign in.');
        header('Location: signin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>InstaLite Sign Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <div class="split">
        <div class="hero-copy">
            <h1>Join InstaLite</h1>
            <p>Share your moments, follow your friends, and curate the vibe that matches you. Simple, secure, and unmistakably Insta-inspired.</p>
            <p>Already have an account? <a class="link" href="signin.php">Sign in</a></p>
        </div>
        <div class="card">
            <div class="logo">InstaLite</div>
            <form method="post" novalidate>
                <div>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= $values['username'] ?>">
                    <?php if (isset($errors['username'])): ?>
                        <p class="inline-error"><?= $errors['username'] ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= $values['email'] ?>">
                    <?php if (isset($errors['email'])): ?>
                        <p class="inline-error"><?= $errors['email'] ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <?php if (isset($errors['password'])): ?>
                        <p class="inline-error"><?= $errors['password'] ?></p>
                    <?php endif; ?>
                </div>
                <div>
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                    <?php if (isset($errors['confirm_password'])): ?>
                        <p class="inline-error"><?= $errors['confirm_password'] ?></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Create Account</button>
            </form>
            <p class="text-center" style="margin-top:1rem;">or</p>
            <button class="google-btn" type="button" onclick="window.location='signin.php?mock_google=1'">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="">
                Sign up with Google
            </button>
        </div>
    </div>
</div>
</body>
</html>

