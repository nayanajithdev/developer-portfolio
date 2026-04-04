<?php

declare(strict_types=1);

$testimonial = array_merge(testimonialDefaults(), $testimonial ?? []);
$errors = $errors ?? [];
$submitLabel = $submitLabel ?? 'Save Testimonial';
$formAction = $formAction ?? '';
$isEditMode = !empty($testimonial['id']);
$starOptions = testimonialStarOptions();
$selectedStars = rtrim(rtrim(number_format((float) $testimonial['stars'], 1), '0'), '.');
?>
<?php if (!empty($errors)): ?>
    <div class="admin-message admin-message-error">Please fix the highlighted fields and try again.</div>
<?php endif; ?>

<form class="admin-form admin-form-wide" method="post" action="<?php echo htmlspecialchars($formAction); ?>" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">

    <div class="admin-form-grid">
        <div class="admin-field">
            <label for="client_name">Client Name</label>
            <input id="client_name" type="text" name="client_name" value="<?php echo htmlspecialchars((string) $testimonial['client_name']); ?>" required>
            <?php if (isset($errors['client_name'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['client_name']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="client_location">Client Location</label>
            <input id="client_location" type="text" name="client_location" value="<?php echo htmlspecialchars((string) $testimonial['client_location']); ?>" placeholder="United States" required>
            <?php if (isset($errors['client_location'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['client_location']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="stars">Stars</label>
            <select id="stars" name="stars" required>
                <?php foreach ($starOptions as $value => $label): ?>
                    <option value="<?php echo htmlspecialchars((string) $value); ?>" <?php echo ($selectedStars === (string) $value) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars((string) $label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['stars'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['stars']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="sort_order">Sort Order</label>
            <input id="sort_order" type="number" name="sort_order" min="0" value="<?php echo htmlspecialchars((string) $testimonial['sort_order']); ?>">
        </div>

        <div class="admin-field">
            <label for="source_text">Source Text</label>
            <input id="source_text" type="text" name="source_text" value="<?php echo htmlspecialchars((string) $testimonial['source_text']); ?>" placeholder="Fiverr" required>
            <?php if (isset($errors['source_text'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['source_text']); ?></small><?php endif; ?>
        </div>

        <div class="admin-field">
            <label for="source_link">Source Link</label>
            <input id="source_link" type="text" name="source_link" value="<?php echo htmlspecialchars((string) $testimonial['source_link']); ?>" placeholder="fiverr.com/dami871" required>
            <small class="admin-field-note">You can enter a full URL or just the domain. `https://` will be added automatically.</small>
            <?php if (isset($errors['source_link'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['source_link']); ?></small><?php endif; ?>
        </div>
    </div>

    <div class="admin-field">
        <label for="review_text">Review Text</label>
        <textarea id="review_text" name="review_text" rows="6" required><?php echo htmlspecialchars((string) $testimonial['review_text']); ?></textarea>
        <?php if (isset($errors['review_text'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['review_text']); ?></small><?php endif; ?>
    </div>

    <div class="admin-field">
        <label for="profile_icon">Profile Icon</label>
        <input id="profile_icon" type="file" name="profile_icon" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
        <?php if (isset($errors['profile_icon'])): ?><small class="admin-field-error"><?php echo htmlspecialchars($errors['profile_icon']); ?></small><?php endif; ?>
        <?php if ($isEditMode && !empty($testimonial['profile_icon_path'])): ?>
            <div class="admin-image-preview admin-image-preview-avatar">
                <img src="<?php echo htmlspecialchars(appUrl('/' . ltrim((string) $testimonial['profile_icon_path'], '/'))); ?>" alt="<?php echo htmlspecialchars((string) $testimonial['client_name']); ?>">
            </div>
            <label class="admin-checkbox admin-inline-checkbox">
                <input type="checkbox" name="remove_profile_icon" value="1" <?php echo ((int) $testimonial['remove_profile_icon'] === 1) ? 'checked' : ''; ?>>
                <span>Remove current icon</span>
            </label>
        <?php endif; ?>
    </div>

    <div class="admin-checkboxes">
        <label class="admin-checkbox">
            <input type="checkbox" name="is_published" value="1" <?php echo ((int) $testimonial['is_published'] === 1) ? 'checked' : ''; ?>>
            <span>Published</span>
        </label>
    </div>

    <div class="admin-actions">
        <button class="admin-button" type="submit"><?php echo htmlspecialchars($submitLabel); ?></button>
    </div>
</form>
