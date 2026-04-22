<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/projects.php';

requireAdminAuth();

$success = flash('success');
$error = flash('error');
$projects = allProjects();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.css')); ?>">
    <script src="<?php echo htmlspecialchars(appUrl('/admin/assets/admin.js')); ?>" defer></script>
</head>
<body>
    <main class="admin-shell">
        <header class="admin-topbar">
            <div>
                <h1>Projects</h1>
                <p>Add, edit, reorder, publish, and remove portfolio items.</p>
            </div>

            <div class="admin-topbar-actions">
                <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/index.php')); ?>">Dashboard</a>
                <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/projects/create.php')); ?>">Add Project</a>
            </div>
        </header>

        <?php if ($success !== null): ?>
            <div class="admin-message admin-message-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error !== null): ?>
            <div class="admin-message admin-message-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($projects === []): ?>
            <section class="admin-panel">
                <h2>No Projects Yet</h2>
                <p>Create your first project so it can appear in the portfolio slider.</p>
                <div class="admin-panel-actions">
                    <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/projects/create.php')); ?>">Create First Project</a>
                </div>
            </section>
        <?php else: ?>
            <section class="admin-table-wrap">
                <div class="admin-table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td>
                                        <div class="admin-project-cell">
                                            <?php if (!empty($project['image_path'])): ?>
                                                <img class="admin-thumb" src="<?php echo htmlspecialchars(appUrl('/' . ltrim((string) $project['image_path'], '/'))); ?>" alt="<?php echo htmlspecialchars((string) ($project['image_alt'] ?: $project['title'])); ?>">
                                            <?php else: ?>
                                                <div class="admin-thumb admin-thumb-placeholder">No Image</div>
                                            <?php endif; ?>

                                            <div>
                                                <strong><?php echo htmlspecialchars((string) $project['title']); ?></strong>
                                                <code class="admin-code admin-project-slug">/<?php echo htmlspecialchars((string) $project['slug']); ?></code>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars((string) $project['project_type']); ?></td>
                                    <td>
                                        <div class="admin-statuses">
                                            <span class="admin-badge <?php echo ((int) $project['is_published'] === 1) ? 'admin-badge-success' : 'admin-badge-muted'; ?>">
                                                <?php echo ((int) $project['is_published'] === 1) ? 'Published' : 'Draft'; ?>
                                            </span>
                                            <?php if ((int) $project['is_featured'] === 1): ?>
                                                <span class="admin-badge admin-badge-info">Featured</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><?php echo (int) $project['sort_order']; ?></td>
                                    <td>
                                        <div class="admin-actions-menu">
                                            <button class="admin-actions-toggle" type="button" data-actions-toggle aria-expanded="false" aria-controls="project-actions-<?php echo (int) $project['id']; ?>">
                                                <span>Actions</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m6 9 6 6 6-6"></path>
                                                </svg>
                                            </button>

                                            <div class="admin-actions-list" id="project-actions-<?php echo (int) $project['id']; ?>" hidden>
                                                <a class="admin-actions-item" href="<?php echo htmlspecialchars(appUrl('/projects/' . (string) $project['slug'])); ?>" target="_blank" rel="noopener">View</a>
                                                <a class="admin-actions-item" href="<?php echo htmlspecialchars(appUrl('/admin/projects/edit.php?id=' . (int) $project['id'])); ?>">Edit</a>

                                                <form class="admin-actions-form" method="post" action="<?php echo htmlspecialchars(appUrl('/admin/projects/delete.php')); ?>" onsubmit="return confirm('Delete this project?');">
                                                    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                                                    <input type="hidden" name="id" value="<?php echo (int) $project['id']; ?>">
                                                    <button class="admin-actions-item admin-actions-item-danger" type="submit">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
