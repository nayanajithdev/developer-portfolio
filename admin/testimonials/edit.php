<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/testimonials.php';

requireAdminAuth();

$testimonialId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$testimonial = findTestimonialById($testimonialId);

if ($testimonial === null) {
    flash('error', 'Testimonial not found.');
    redirectTo('/admin/testimonials/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
        $errors['csrf'] = 'Invalid request token. Refresh and try again.';
    } else {
        [$validatedTestimonial, $errors] = validateTestimonialInput($_POST, $_FILES['profile_icon'] ?? null);
        $testimonial = array_merge($testimonial, $validatedTestimonial);

        if ($errors === []) {
            try {
                updateTestimonial(findTestimonialById($testimonialId) ?? $testimonial, $validatedTestimonial, $_FILES['profile_icon'] ?? null);
                flash('success', 'Testimonial updated successfully.');
                redirectTo('/admin/testimonials/index.php');
            } catch (\Throwable $exception) {
                $errors['general'] = $exception->getMessage();
            }
        }
    }
}

$pageTitle = 'Edit Testimonial';
$submitLabel = 'Update Testimonial';
$formAction = appUrl('/admin/testimonials/edit.php?id=' . $testimonialId);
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
                <h1>Edit Testimonial</h1>
                <p>Update review details, source, rating, icon, status, and order.</p>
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
