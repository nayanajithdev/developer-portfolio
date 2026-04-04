<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function testimonialDefaults(): array
{
    return [
        'id' => null,
        'stars' => '5',
        'source_text' => '',
        'source_link' => '',
        'review_text' => '',
        'profile_icon_path' => '',
        'remove_profile_icon' => 0,
        'client_name' => '',
        'client_location' => '',
        'sort_order' => 0,
        'is_published' => 1,
    ];
}

function testimonialStarOptions(): array
{
    return [
        '1' => '1',
        '1.5' => '1.5',
        '2' => '2',
        '2.5' => '2.5',
        '3' => '3',
        '3.5' => '3.5',
        '4' => '4',
        '4.5' => '4.5',
        '5' => '5',
    ];
}

function allTestimonials(): array
{
    $statement = database()->query(
        'SELECT *
         FROM testimonials
         ORDER BY sort_order ASC, id DESC'
    );

    return $statement->fetchAll();
}

function publishedTestimonials(): array
{
    $statement = database()->query(
        'SELECT *
         FROM testimonials
         WHERE is_published = 1
         ORDER BY sort_order ASC, id DESC'
    );

    return $statement->fetchAll();
}

function findTestimonialById(int $id): ?array
{
    $statement = database()->prepare(
        'SELECT *
         FROM testimonials
         WHERE id = :id
         LIMIT 1'
    );

    $statement->execute([
        'id' => $id,
    ]);

    $testimonial = $statement->fetch();

    return is_array($testimonial) ? $testimonial : null;
}

function normalizeTestimonialSourceLink(string $value): string
{
    $value = trim($value);

    if ($value === '') {
        return '';
    }

    if (!preg_match('/^[a-z][a-z0-9+\-.]*:\/\//i', $value)) {
        $value = 'https://' . ltrim($value, '/');
    }

    return $value;
}

function validateTestimonialInput(array $input, ?array $file = null): array
{
    $data = testimonialDefaults();
    $data['stars'] = trim((string) ($input['stars'] ?? '5'));
    $data['source_text'] = trim((string) ($input['source_text'] ?? ''));
    $data['source_link'] = normalizeTestimonialSourceLink((string) ($input['source_link'] ?? ''));
    $data['review_text'] = trim((string) ($input['review_text'] ?? ''));
    $data['client_name'] = trim((string) ($input['client_name'] ?? ''));
    $data['client_location'] = trim((string) ($input['client_location'] ?? ''));
    $data['sort_order'] = max(0, (int) ($input['sort_order'] ?? 0));
    $data['is_published'] = isset($input['is_published']) ? 1 : 0;
    $data['remove_profile_icon'] = isset($input['remove_profile_icon']) ? 1 : 0;

    $errors = [];
    $starOptions = testimonialStarOptions();

    if (!isset($starOptions[$data['stars']])) {
        $errors['stars'] = 'Select a valid star rating.';
    }

    if ($data['source_text'] === '') {
        $errors['source_text'] = 'Source text is required.';
    }

    if ($data['source_link'] === '') {
        $errors['source_link'] = 'Source link is required.';
    } elseif (filter_var($data['source_link'], FILTER_VALIDATE_URL) === false) {
        $errors['source_link'] = 'Enter a valid source link.';
    }

    if ($data['review_text'] === '') {
        $errors['review_text'] = 'Review text is required.';
    }

    if ($data['client_name'] === '') {
        $errors['client_name'] = 'Client name is required.';
    }

    if ($data['client_location'] === '') {
        $errors['client_location'] = 'Client location is required.';
    }

    if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $uploadError = validateTestimonialImageUpload($file);

        if ($uploadError !== null) {
            $errors['profile_icon'] = $uploadError;
        }
    }

    return [$data, $errors];
}

function validateTestimonialImageUpload(array $file): ?string
{
    $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($errorCode === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($errorCode !== UPLOAD_ERR_OK) {
        return 'Profile icon upload failed.';
    }

    $maxSize = 3 * 1024 * 1024;
    $size = (int) ($file['size'] ?? 0);

    if ($size <= 0 || $size > $maxSize) {
        return 'Profile icon must be smaller than 3 MB.';
    }

    $temporaryPath = (string) ($file['tmp_name'] ?? '');

    if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
        return 'Invalid upload source.';
    }

    $mime = testimonialUploadMimeType($temporaryPath);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    if (!isset($allowedMimes[$mime])) {
        return 'Allowed icon types: JPG, PNG, WEBP, GIF, SVG.';
    }

    return null;
}

function uploadTestimonialImage(array $file): string
{
    $temporaryPath = (string) $file['tmp_name'];
    $mime = testimonialUploadMimeType($temporaryPath);
    $extensionMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    $extension = $extensionMap[$mime] ?? 'png';
    $uploadDirectory = dirname(__DIR__, 2) . '/uploads/testimonials';

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
        throw new \RuntimeException('Could not create the testimonial upload directory.');
    }

    $filename = 'testimonial-' . bin2hex(random_bytes(10)) . '.' . $extension;
    $destination = $uploadDirectory . '/' . $filename;

    if (!move_uploaded_file($temporaryPath, $destination)) {
        throw new \RuntimeException('Could not move the uploaded profile icon.');
    }

    return 'uploads/testimonials/' . $filename;
}

function testimonialUploadMimeType(string $path): string
{
    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($path);

    if (!is_string($mime)) {
        return '';
    }

    if (in_array($mime, ['text/plain', 'text/xml', 'application/xml'], true) && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'svg') {
        return 'image/svg+xml';
    }

    return $mime;
}

function deleteTestimonialImageFile(?string $relativePath): void
{
    if ($relativePath === null || $relativePath === '') {
        return;
    }

    $normalized = str_replace(['..\\', '../'], '', $relativePath);
    $fullPath = dirname(__DIR__, 2) . '/' . ltrim(str_replace('\\', '/', $normalized), '/');

    $uploadsRoot = str_replace('\\', '/', realpath(dirname(__DIR__, 2) . '/uploads/testimonials') ?: '');
    $resolvedPath = str_replace('\\', '/', realpath($fullPath) ?: $fullPath);

    if ($uploadsRoot !== '' && str_starts_with($resolvedPath, $uploadsRoot) && is_file($fullPath)) {
        unlink($fullPath);
    }
}

function createTestimonial(array $data, ?array $file = null): int
{
    $profileIconPath = null;

    if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $profileIconPath = uploadTestimonialImage($file);
    }

    $statement = database()->prepare(
        'INSERT INTO testimonials (
            stars, source_text, source_link, review_text, profile_icon_path,
            client_name, client_location, sort_order, is_published
         ) VALUES (
            :stars, :source_text, :source_link, :review_text, :profile_icon_path,
            :client_name, :client_location, :sort_order, :is_published
         )'
    );

    $statement->execute([
        'stars' => (float) $data['stars'],
        'source_text' => $data['source_text'],
        'source_link' => $data['source_link'],
        'review_text' => $data['review_text'],
        'profile_icon_path' => $profileIconPath,
        'client_name' => $data['client_name'],
        'client_location' => $data['client_location'],
        'sort_order' => $data['sort_order'],
        'is_published' => $data['is_published'],
    ]);

    return (int) database()->lastInsertId();
}

function updateTestimonial(array $testimonial, array $data, ?array $file = null): void
{
    $profileIconPath = $testimonial['profile_icon_path'] ?? null;

    if ((int) ($data['remove_profile_icon'] ?? 0) === 1 && is_string($profileIconPath) && $profileIconPath !== '') {
        deleteTestimonialImageFile($profileIconPath);
        $profileIconPath = null;
    }

    if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $newProfileIconPath = uploadTestimonialImage($file);
        deleteTestimonialImageFile(is_string($profileIconPath) ? $profileIconPath : null);
        $profileIconPath = $newProfileIconPath;
    }

    $statement = database()->prepare(
        'UPDATE testimonials
         SET
            stars = :stars,
            source_text = :source_text,
            source_link = :source_link,
            review_text = :review_text,
            profile_icon_path = :profile_icon_path,
            client_name = :client_name,
            client_location = :client_location,
            sort_order = :sort_order,
            is_published = :is_published
         WHERE id = :id'
    );

    $statement->execute([
        'id' => (int) $testimonial['id'],
        'stars' => (float) $data['stars'],
        'source_text' => $data['source_text'],
        'source_link' => $data['source_link'],
        'review_text' => $data['review_text'],
        'profile_icon_path' => $profileIconPath,
        'client_name' => $data['client_name'],
        'client_location' => $data['client_location'],
        'sort_order' => $data['sort_order'],
        'is_published' => $data['is_published'],
    ]);
}

function deleteTestimonial(array $testimonial): void
{
    $statement = database()->prepare('DELETE FROM testimonials WHERE id = :id');
    $statement->execute([
        'id' => (int) $testimonial['id'],
    ]);

    deleteTestimonialImageFile(isset($testimonial['profile_icon_path']) ? (string) $testimonial['profile_icon_path'] : null);
}
