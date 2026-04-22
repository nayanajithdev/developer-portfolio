<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/projects.php';

requireAdminAuth();

$project = projectDefaults();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
        $errors['csrf'] = 'Invalid request token. Refresh and try again.';
    } else {
        [$project, $errors] = validateProjectInput($_POST, $_FILES['image'] ?? null, null);

        if ($errors === []) {
            try {
                createProject($project, $_FILES['image'] ?? null);
                flash('success', 'Project created successfully.');
                redirectTo('/admin/projects/index.php');
            } catch (\Throwable $exception) {
                $errors['general'] = $exception->getMessage();
            }
        }
    }
}

$pageTitle = 'Add Project';
$submitLabel = 'Create Project';
$formAction = appUrl('/admin/projects/create.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.css')); ?>">
</head>
<body>
    <main class="admin-shell">
        <header class="admin-topbar">
            <div>
                <h1>Add Project</h1>
                <p>Create a new portfolio item for the website slider.</p>
            </div>
            <div class="admin-topbar-actions">
                <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/projects/index.php')); ?>">Back to Projects</a>
            </div>
        </header>

        <?php if (isset($errors['general'])): ?>
            <div class="admin-message admin-message-error"><?php echo htmlspecialchars($errors['general']); ?></div>
        <?php endif; ?>

        <?php if (isset($errors['csrf'])): ?>
            <div class="admin-message admin-message-error"><?php echo htmlspecialchars($errors['csrf']); ?></div>
        <?php endif; ?>

        <section class="admin-panel">
            <?php require __DIR__ . '/form.php'; ?>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script src="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.js')); ?>"></script>
</body>
</html>
