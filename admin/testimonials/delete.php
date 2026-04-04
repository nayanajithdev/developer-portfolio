<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/testimonials.php';

requireAdminAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('/admin/testimonials/index.php');
}

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    flash('error', 'Invalid request token. Refresh and try again.');
    redirectTo('/admin/testimonials/index.php');
}

$testimonialId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$testimonial = findTestimonialById($testimonialId);

if ($testimonial === null) {
    flash('error', 'Testimonial not found.');
    redirectTo('/admin/testimonials/index.php');
}

deleteTestimonial($testimonial);
flash('success', 'Testimonial deleted successfully.');
redirectTo('/admin/testimonials/index.php');
