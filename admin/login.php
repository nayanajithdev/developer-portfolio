<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (!adminExists()) {
    redirectTo('/admin/setup.php');
}

requireGuestAdmin();

$error = flash('error');
$success = flash('success');
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim((string) ($_POST['identity'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($identity === '' || $password === '') {
        $error = 'Enter your username or email and password.';
    } elseif (!attemptAdminLogin($identity, $password)) {
        $error = 'Invalid login details.';
    } else {
        redirectTo('/admin/index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.css')); ?>">
</head>
<body>
    <main class="admin-page">
        <section class="admin-card">
            <h1>Admin Login</h1>
            <p>Use your admin account to manage portfolio projects and site content.</p>

            <?php if ($error !== null): ?>
                <div class="admin-message admin-message-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success !== null): ?>
                <div class="admin-message admin-message-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form class="admin-form" method="post" action="">
                <div class="admin-field">
                    <label for="identity">Username or Email</label>
                    <input id="identity" type="text" name="identity" value="<?php echo htmlspecialchars($identity); ?>" required>
                </div>

                <div class="admin-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <button class="admin-button" type="submit">Log In</button>
            </form>
        </section>
    </main>
</body>
</html>
