<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/testimonials.php';

requireAdminAuth();

$testimonial = testimonialDefaults();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
        $errors['csrf'] = 'Invalid request token. Refresh and try again.';
    } else {
        [$testimonial, $errors] = validateTestimonialInput($_POST, $_FILES['profile_icon'] ?? null);

        if ($errors === []) {
            try {
                createTestimonial($testimonial, $_FILES['profile_icon'] ?? null);
                flash('success', 'Testimonial created successfully.');
                redirectTo('/admin/testimonials/index.php');
            } catch (\Throwable $exception) {
                $errors['general'] = $exception->getMessage();
            }
        }
    }
}

$pageTitle = 'Add Testimonial';
$submitLabel = 'Create Testimonial';
$formAction = appUrl('/admin/testimonials/create.php');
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
    <link rel="stylesheet" href="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.css')); ?>">
</head>
<body>
    <main class="admin-shell">
        <header class="admin-topbar">
            <div>
                <h1>Add Testimonial</h1>
                <p>Create a new testimonial for the homepage reviews section.</p>
            </div>
            <div class="admin-topbar-actions">
                <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/testimonials/index.php')); ?>">Back to Testimonials</a>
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
</body>
</html>
