<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

requireAdminAuth();

$currentAdmin = adminUser();
$success = flash('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.css')); ?>">
</head>
<body>
    <main class="admin-shell">
        <header class="admin-topbar">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Signed in as <?php echo htmlspecialchars((string) ($currentAdmin['username'] ?? 'admin')); ?>.</p>
            </div>

            <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/logout.php')); ?>">Log Out</a>
        </header>

        <?php if ($success !== null): ?>
            <div class="admin-message admin-message-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <section class="admin-grid">
            <article class="admin-panel">
                <h2>Projects</h2>
                <p>Manage portfolio items, upload project images, control publish status, and set slider order.</p>
                <div class="admin-panel-actions">
                    <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/projects/index.php')); ?>">Manage Projects</a>
                </div>
            </article>

            <article class="admin-panel">
                <h2>Account Ready</h2>
                <p>Your admin authentication is working. The first admin account can now log in and access protected pages.</p>
            </article>

            <article class="admin-panel">
                <h2>Next Step</h2>
                <p>The frontend can now be connected to project records so uploaded items appear automatically in the portfolio slider.</p>
            </article>
        </section>
    </main>
</body>
</html>
