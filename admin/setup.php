<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (adminExists()) {
    if (isAdminLoggedIn()) {
        redirectTo('/admin/index.php');
    }

    redirectTo('/admin/login.php');
}

$error = null;
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
        $error = 'Use 3 to 50 characters for the username. Letters, numbers, dots, dashes, and underscores only.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Use at least 8 characters for the password.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password confirmation does not match.';
    } else {
        try {
            $user = createAdminUser($username, $email, $password);
            loginAdminUser($user);
            flash('success', 'Admin account created successfully.');
            redirectTo('/admin/index.php');
        } catch (\PDOException $exception) {
            $error = 'Could not create the admin account. The username or email may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initial Admin Setup</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.css')); ?>">
</head>
<body>
    <main class="admin-page">
        <section class="admin-card">
            <h1>Create First Admin</h1>
            <p>This page is only available until the first admin account exists.</p>

            <?php if ($error !== null): ?>
                <div class="admin-message admin-message-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form class="admin-form" method="post" action="">
                <div class="admin-field">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>

                <div class="admin-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <div class="admin-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <div class="admin-field">
                    <label for="confirm_password">Confirm Password</label>
                    <input id="confirm_password" type="password" name="confirm_password" required>
                </div>

                <button class="admin-button" type="submit">Create Admin</button>
            </form>
        </section>
    </main>
</body>
</html>
