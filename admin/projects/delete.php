<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/projects.php';

requireAdminAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('/admin/projects/index.php');
}

if (!verifyCsrfToken($_POST['_csrf'] ?? null)) {
    flash('error', 'Invalid request token. Refresh and try again.');
    redirectTo('/admin/projects/index.php');
}

$projectId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$project = findProjectById($projectId);

if ($project === null) {
    flash('error', 'Project not found.');
    redirectTo('/admin/projects/index.php');
}

deleteProject($project);
flash('success', 'Project deleted successfully.');
redirectTo('/admin/projects/index.php');
