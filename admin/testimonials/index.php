<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/testimonials.php';

requireAdminAuth();

$success = flash('success');
$error = flash('error');
$testimonials = allTestimonials();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Testimonials</title>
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
                <h1>Testimonials</h1>
                <p>Add, edit, reorder, publish, and remove review cards.</p>
            </div>

            <div class="admin-topbar-actions">
                <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/index.php')); ?>">Dashboard</a>
                <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/testimonials/create.php')); ?>">Add Testimonial</a>
            </div>
        </header>

        <?php if ($success !== null): ?>
            <div class="admin-message admin-message-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error !== null): ?>
            <div class="admin-message admin-message-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($testimonials === []): ?>
            <section class="admin-panel">
                <h2>No Testimonials Yet</h2>
                <p>Create your first testimonial so it can appear in the homepage reviews section.</p>
                <div class="admin-panel-actions">
                    <a class="admin-link" href="<?php echo htmlspecialchars(appUrl('/admin/testimonials/create.php')); ?>">Create First Testimonial</a>
                </div>
            </section>
        <?php else: ?>
            <section class="admin-table-wrap">
                <div class="admin-table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Stars</th>
                                <th>Source</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($testimonials as $testimonial): ?>
                                <tr>
                                    <td>
                                        <div class="admin-project-cell">
                                            <?php if (!empty($testimonial['profile_icon_path'])): ?>
                                                <img class="admin-thumb admin-thumb-avatar" src="<?php echo htmlspecialchars(appUrl('/' . ltrim((string) $testimonial['profile_icon_path'], '/'))); ?>" alt="<?php echo htmlspecialchars((string) $testimonial['client_name']); ?>">
                                            <?php else: ?>
                                                <div class="admin-thumb admin-thumb-placeholder admin-thumb-avatar">
                                                    <?php echo htmlspecialchars(mb_strtoupper(mb_substr(trim((string) $testimonial['client_name']), 0, 1) ?: 'C')); ?>
                                                </div>
                                            <?php endif; ?>

                                            <div>
                                                <strong><?php echo htmlspecialchars((string) $testimonial['client_name']); ?></strong>
                                                <code class="admin-code admin-project-slug"><?php echo htmlspecialchars((string) $testimonial['client_location']); ?></code>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars(rtrim(rtrim(number_format((float) $testimonial['stars'], 1), '0'), '.')); ?></td>
                                    <td>
                                        <?php if (!empty($testimonial['source_link'])): ?>
                                            <a href="<?php echo htmlspecialchars((string) $testimonial['source_link']); ?>" target="_blank" rel="noopener">
                                                <?php echo htmlspecialchars((string) ($testimonial['source_text'] !== '' ? $testimonial['source_text'] : 'Source')); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="admin-muted">No source</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="admin-statuses">
                                            <span class="admin-badge <?php echo ((int) $testimonial['is_published'] === 1) ? 'admin-badge-success' : 'admin-badge-muted'; ?>">
                                                <?php echo ((int) $testimonial['is_published'] === 1) ? 'Published' : 'Draft'; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td><?php echo (int) $testimonial['sort_order']; ?></td>
                                    <td>
                                        <div class="admin-actions-menu">
                                            <button class="admin-actions-toggle" type="button" data-actions-toggle aria-expanded="false" aria-controls="testimonial-actions-<?php echo (int) $testimonial['id']; ?>">
                                                <span>Actions</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m6 9 6 6 6-6"></path>
                                                </svg>
                                            </button>

                                            <div class="admin-actions-list" id="testimonial-actions-<?php echo (int) $testimonial['id']; ?>" hidden>
                                                <?php if (!empty($testimonial['source_link'])): ?>
                                                    <a class="admin-actions-item" href="<?php echo htmlspecialchars((string) $testimonial['source_link']); ?>" target="_blank" rel="noopener">View Source</a>
                                                <?php endif; ?>
                                                <a class="admin-actions-item" href="<?php echo htmlspecialchars(appUrl('/admin/testimonials/edit.php?id=' . (int) $testimonial['id'])); ?>">Edit</a>
                                                <form class="admin-actions-form" method="post" action="<?php echo htmlspecialchars(appUrl('/admin/testimonials/delete.php')); ?>" onsubmit="return confirm('Delete this testimonial?');">
                                                    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                                                    <input type="hidden" name="id" value="<?php echo (int) $testimonial['id']; ?>">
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
