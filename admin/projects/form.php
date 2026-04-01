<?php

declare(strict_types=1);

$project = array_merge(projectDefaults(), $project ?? []);
$errors = $errors ?? [];
$submitLabel = $submitLabel ?? 'Save Project';
$formAction = $formAction ?? '';
$isEditMode = !empty($project['id']);
?>
<?php if (!empty($errors)): ?>
    <div class="admin-message admin-message-error">Please fix the highlighted fields and try again.</div>
<?php endif; ?>

<form class="admin-form admin-form-wide" method="post" action="<?php echo htmlspecialchars($formAction); ?>" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">

    <div class="admin-form-grid">
        <div class="admin-field">
            <label for="title">Project Title</label>
            <input id="title" type="text" name="title" value="<?php echo htmlspecialchars((string) $project['title']); ?>" required>
            <?php if (isset($errors['title'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['title']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="project_type">Project Type</label>
            <input id="project_type" type="text" name="project_type" value="<?php echo htmlspecialchars((string) $project['project_type']); ?>" placeholder="Website / CRM / HRM" required>
            <?php if (isset($errors['project_type'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['project_type']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="client_name">Client</label>
            <input id="client_name" type="text" name="client_name" value="<?php echo htmlspecialchars((string) $project['client_name']); ?>" placeholder="Client name">
        </div>

        <div class="admin-field">
            <label for="project_year">Year</label>
            <input id="project_year" type="text" name="project_year" value="<?php echo htmlspecialchars((string) $project['project_year']); ?>" placeholder="2026" inputmode="numeric">
            <?php if (isset($errors['project_year'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['project_year']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="slug">Project URL Slug</label>
            <input id="slug" type="text" name="slug" value="<?php echo htmlspecialchars((string) $project['slug']); ?>" placeholder="project-name">
            <small class="admin-field-note">This becomes the project URL. Example: `/projects/project-name`</small>
            <?php if (isset($errors['slug'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['slug']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="sort_order">Sort Order</label>
            <input id="sort_order" type="number" name="sort_order" min="0" value="<?php echo htmlspecialchars((string) $project['sort_order']); ?>">
        </div>

        <div class="admin-field">
            <label for="live_url">Live URL</label>
            <input id="live_url" type="text" name="live_url" value="<?php echo htmlspecialchars((string) $project['live_url']); ?>" placeholder="example.com">
            <small class="admin-field-note">You can enter a full URL or just the domain. `https://` will be added automatically.</small>
            <?php if (isset($errors['live_url'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['live_url']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="image_alt">Main Image Alt Text</label>
            <input id="image_alt" type="text" name="image_alt" value="<?php echo htmlspecialchars((string) $project['image_alt']); ?>" placeholder="Project preview image">
        </div>
    </div>

    <div class="admin-field">
        <label for="summary">Summary</label>
        <textarea id="summary" name="summary" rows="4" required><?php echo htmlspecialchars((string) $project['summary']); ?></textarea>
        <?php if (isset($errors['summary'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['summary']); ?></small><?php endif; ?>
    </div>

    <div class="admin-field">
        <label for="description">Description</label>
        <div class="admin-rich-text-shell" data-rich-text-shell>
            <textarea id="description" class="admin-rich-text-input" name="description" rows="8" hidden data-rich-text-input><?php echo htmlspecialchars((string) $project['description']); ?></textarea>
            <div class="admin-rich-text-editor" data-rich-text-editor><?php echo (string) $project['description']; ?></div>
        </div>
    </div>

    <div class="admin-field">
        <label for="technologies_used">Technologies Used</label>
        <textarea id="technologies_used" name="technologies_used" rows="4" placeholder="WordPress, PHP, MySQL, JavaScript"><?php echo htmlspecialchars((string) $project['technologies_used']); ?></textarea>
        <small class="admin-field-note">Use commas or one technology per line.</small>
    </div>

    <div class="admin-field">
        <label for="image">Project Main Image</label>
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">
        <?php if (isset($errors['image'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['image']); ?></small><?php endif; ?>
        <?php if ($isEditMode && !empty($project['image_path'])): ?>
            <div class="admin-image-preview">
                <img src="<?php echo htmlspecialchars(appUrl('/' . ltrim((string) $project['image_path'], '/'))); ?>" alt="<?php echo htmlspecialchars((string) ($project['image_alt'] ?: $project['title'])); ?>">
            </div>
        <?php endif; ?>
    </div>

    <div class="admin-checkboxes">
        <label class="admin-checkbox">
            <input type="checkbox" name="is_featured" value="1" <?php echo ((int) $project['is_featured'] === 1) ? 'checked' : ''; ?>>
            <span>Featured project</span>
        </label>

        <label class="admin-checkbox">
            <input type="checkbox" name="is_published" value="1" <?php echo ((int) $project['is_published'] === 1) ? 'checked' : ''; ?>>
            <span>Published</span>
        </label>
    </div>

    <div class="admin-actions">
        <button class="admin-button" type="submit"><?php echo htmlspecialchars($submitLabel); ?></button>
    </div>
</form>
