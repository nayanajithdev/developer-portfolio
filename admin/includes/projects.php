<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function projectDefaults(): array
{
    return [
        'id' => null,
        'title' => '',
        'slug' => '',
        'client_name' => '',
        'project_year' => '',
        'project_type' => '',
        'summary' => '',
        'description' => '',
        'technologies_used' => '',
        'image_path' => '',
        'image_alt' => '',
        'live_url' => '',
        'sort_order' => 0,
        'is_featured' => 1,
        'is_published' => 1,
    ];
}

function allProjects(): array
{
    $statement = database()->query(
        'SELECT *
         FROM projects
         ORDER BY sort_order ASC, id DESC'
    );

    return $statement->fetchAll();
}

function findProjectById(int $id): ?array
{
    $statement = database()->prepare(
        'SELECT *
         FROM projects
         WHERE id = :id
         LIMIT 1'
    );

    $statement->execute([
        'id' => $id,
    ]);

    $project = $statement->fetch();

    return is_array($project) ? $project : null;
}

function findPublishedProjectBySlug(string $slug): ?array
{
    $statement = database()->prepare(
        'SELECT *
         FROM projects
         WHERE slug = :slug
           AND is_published = 1
         LIMIT 1'
    );

    $statement->execute([
        'slug' => $slug,
    ]);

    $project = $statement->fetch();

    return is_array($project) ? $project : null;
}

function publishedProjects(): array
{
    $statement = database()->query(
        'SELECT *
         FROM projects
         WHERE is_published = 1
         ORDER BY sort_order ASC, id DESC'
    );

    return $statement->fetchAll();
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/i', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? $value : 'project';
}

function uniqueProjectSlug(string $slugOrTitle, ?int $ignoreId = null): string
{
    $baseSlug = slugify($slugOrTitle);
    $slug = $baseSlug;
    $suffix = 1;

    while (projectSlugExists($slug, $ignoreId)) {
        $suffix++;
        $slug = $baseSlug . '-' . $suffix;
    }

    return $slug;
}

function projectSlugExists(string $slug, ?int $ignoreId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM projects WHERE slug = :slug';
    $params = ['slug' => $slug];

    if ($ignoreId !== null) {
        $sql .= ' AND id != :id';
        $params['id'] = $ignoreId;
    }

    $statement = database()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function normalizeProjectLiveUrl(string $value): string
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

function validateProjectInput(array $input, ?array $file = null, ?int $ignoreId = null): array
{
    $data = projectDefaults();
    $data['title'] = trim((string) ($input['title'] ?? ''));
    $data['slug'] = trim((string) ($input['slug'] ?? ''));
    $data['client_name'] = trim((string) ($input['client_name'] ?? ''));
    $data['project_year'] = trim((string) ($input['project_year'] ?? ''));
    $data['project_type'] = trim((string) ($input['project_type'] ?? ''));
    $data['summary'] = trim((string) ($input['summary'] ?? ''));
    $data['description'] = sanitizeProjectDescription((string) ($input['description'] ?? ''));
    $data['technologies_used'] = trim((string) ($input['technologies_used'] ?? ''));
    $data['image_alt'] = trim((string) ($input['image_alt'] ?? ''));
    $data['live_url'] = normalizeProjectLiveUrl((string) ($input['live_url'] ?? ''));
    $data['sort_order'] = max(0, (int) ($input['sort_order'] ?? 0));
    $data['is_featured'] = isset($input['is_featured']) ? 1 : 0;
    $data['is_published'] = isset($input['is_published']) ? 1 : 0;

    $errors = [];

    if ($data['title'] === '') {
        $errors['title'] = 'Title is required.';
    }

    if ($data['project_type'] === '') {
        $errors['project_type'] = 'Project type is required.';
    }

    if ($data['summary'] === '') {
        $errors['summary'] = 'Summary is required.';
    }

    if ($data['slug'] === '') {
        $data['slug'] = slugify($data['title']);
    } else {
        $data['slug'] = slugify($data['slug']);
    }

    if ($data['slug'] === '') {
        $errors['slug'] = 'URL slug is required.';
    } elseif (projectSlugExists($data['slug'], $ignoreId)) {
        $errors['slug'] = 'This URL slug is already in use.';
    }

    if ($data['live_url'] !== '' && filter_var($data['live_url'], FILTER_VALIDATE_URL) === false) {
        $errors['live_url'] = 'Enter a valid live URL.';
    }

    if ($data['project_year'] !== '') {
        $year = (int) $data['project_year'];
        $currentYear = (int) date('Y') + 1;

        if (!preg_match('/^\d{4}$/', $data['project_year']) || $year < 1900 || $year > $currentYear) {
            $errors['project_year'] = 'Enter a valid 4-digit year.';
        } else {
            $data['project_year'] = (string) $year;
        }
    }

    if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $uploadError = validateProjectImageUpload($file);

        if ($uploadError !== null) {
            $errors['image'] = $uploadError;
        }
    }

    return [$data, $errors];
}

function sanitizeProjectDescription(string $html): string
{
    $html = trim($html);

    if ($html === '') {
        return '';
    }

    $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html) ?? $html;
    $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html) ?? $html;
    $html = preg_replace('/\son\w+=(["\']).*?\1/iu', '', $html) ?? $html;
    $html = preg_replace('/\son\w+=([^\s>]+)/iu', '', $html) ?? $html;
    $html = preg_replace('/\sstyle=(["\']).*?\1/iu', '', $html) ?? $html;
    $html = preg_replace('/\sstyle=([^\s>]+)/iu', '', $html) ?? $html;
    $html = preg_replace('/href=(["\'])\s*javascript:.*?\1/iu', 'href="#"', $html) ?? $html;
    $html = preg_replace('/href=([\"\'])?\s*data:.*?([\"\'])?/iu', 'href="#"', $html) ?? $html;
    $html = strip_tags($html, '<p><br><strong><em><u><s><a><ul><ol><li><blockquote><h2><h3><h4>');

    return trim($html);
}

function validateProjectImageUpload(array $file): ?string
{
    $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

    if ($errorCode === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($errorCode !== UPLOAD_ERR_OK) {
        return 'Image upload failed.';
    }

    $maxSize = 5 * 1024 * 1024;
    $size = (int) ($file['size'] ?? 0);

    if ($size <= 0 || $size > $maxSize) {
        return 'Image must be smaller than 5 MB.';
    }

    $temporaryPath = (string) ($file['tmp_name'] ?? '');

    if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
        return 'Invalid upload source.';
    }

    $imageInfo = @getimagesize($temporaryPath);

    if ($imageInfo === false) {
        return 'Only image files are allowed.';
    }

    $mime = $imageInfo['mime'] ?? '';
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    if (!isset($allowedMimes[$mime])) {
        return 'Allowed image types: JPG, PNG, WEBP, GIF.';
    }

    return null;
}

function uploadProjectImage(array $file): string
{
    $temporaryPath = (string) $file['tmp_name'];
    $imageInfo = getimagesize($temporaryPath);
    $mime = $imageInfo['mime'] ?? '';
    $extensionMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    $extension = $extensionMap[$mime] ?? 'jpg';
    $uploadDirectory = dirname(__DIR__, 2) . '/uploads/projects';

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
        throw new \RuntimeException('Could not create the upload directory.');
    }

    $filename = 'project-' . bin2hex(random_bytes(10)) . '.' . $extension;
    $destination = $uploadDirectory . '/' . $filename;

    if (!move_uploaded_file($temporaryPath, $destination)) {
        throw new \RuntimeException('Could not move the uploaded image.');
    }

    return 'uploads/projects/' . $filename;
}

function deleteProjectImageFile(?string $relativePath): void
{
    if ($relativePath === null || $relativePath === '') {
        return;
    }

    $normalized = str_replace(['..\\', '../'], '', $relativePath);
    $fullPath = dirname(__DIR__, 2) . '/' . ltrim(str_replace('\\', '/', $normalized), '/');

    $projectUploadsRoot = str_replace('\\', '/', realpath(dirname(__DIR__, 2) . '/uploads/projects') ?: '');
    $resolvedPath = str_replace('\\', '/', realpath($fullPath) ?: $fullPath);

    if ($projectUploadsRoot !== '' && str_starts_with($resolvedPath, $projectUploadsRoot) && is_file($fullPath)) {
        unlink($fullPath);
    }
}
function createProject(array $data, ?array $file = null): int
{
    $imagePath = null;

    if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $imagePath = uploadProjectImage($file);
    }

    $statement = database()->prepare(
        'INSERT INTO projects (
            title, slug, client_name, project_year, project_type, summary, description, technologies_used,
            image_path, image_alt, live_url, sort_order, is_featured, is_published
         ) VALUES (
            :title, :slug, :client_name, :project_year, :project_type, :summary, :description, :technologies_used,
            :image_path, :image_alt, :live_url, :sort_order, :is_featured, :is_published
         )'
    );

    $statement->execute([
        'title' => $data['title'],
        'slug' => uniqueProjectSlug($data['slug']),
        'client_name' => $data['client_name'] !== '' ? $data['client_name'] : null,
        'project_year' => $data['project_year'] !== '' ? (int) $data['project_year'] : null,
        'project_type' => $data['project_type'],
        'summary' => $data['summary'],
        'description' => $data['description'] !== '' ? $data['description'] : null,
        'technologies_used' => $data['technologies_used'] !== '' ? $data['technologies_used'] : null,
        'image_path' => $imagePath,
        'image_alt' => $data['image_alt'] !== '' ? $data['image_alt'] : null,
        'live_url' => $data['live_url'] !== '' ? $data['live_url'] : null,
        'sort_order' => $data['sort_order'],
        'is_featured' => $data['is_featured'],
        'is_published' => $data['is_published'],
    ]);

    return (int) database()->lastInsertId();
}

function updateProject(array $project, array $data, ?array $file = null): void
{
    $imagePath = $project['image_path'] ?? null;

    if ($file !== null && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $newImagePath = uploadProjectImage($file);
        deleteProjectImageFile(is_string($imagePath) ? $imagePath : null);
        $imagePath = $newImagePath;
    }

    $statement = database()->prepare(
        'UPDATE projects
         SET
            title = :title,
            slug = :slug,
            client_name = :client_name,
            project_year = :project_year,
            project_type = :project_type,
            summary = :summary,
            description = :description,
            technologies_used = :technologies_used,
            image_path = :image_path,
            image_alt = :image_alt,
            live_url = :live_url,
            sort_order = :sort_order,
            is_featured = :is_featured,
            is_published = :is_published
         WHERE id = :id'
    );

    $statement->execute([
        'id' => (int) $project['id'],
        'title' => $data['title'],
        'slug' => uniqueProjectSlug($data['slug'], (int) $project['id']),
        'client_name' => $data['client_name'] !== '' ? $data['client_name'] : null,
        'project_year' => $data['project_year'] !== '' ? (int) $data['project_year'] : null,
        'project_type' => $data['project_type'],
        'summary' => $data['summary'],
        'description' => $data['description'] !== '' ? $data['description'] : null,
        'technologies_used' => $data['technologies_used'] !== '' ? $data['technologies_used'] : null,
        'image_path' => $imagePath,
        'image_alt' => $data['image_alt'] !== '' ? $data['image_alt'] : null,
        'live_url' => $data['live_url'] !== '' ? $data['live_url'] : null,
        'sort_order' => $data['sort_order'],
        'is_featured' => $data['is_featured'],
        'is_published' => $data['is_published'],
    ]);
}

function deleteProject(array $project): void
{
    $statement = database()->prepare('DELETE FROM projects WHERE id = :id');
    $statement->execute([
        'id' => (int) $project['id'],
    ]);

    deleteProjectImageFile(isset($project['image_path']) ? (string) $project['image_path'] : null);
}

function projectTechnologiesList(?string $technologies): array
{
    if ($technologies === null || trim($technologies) === '') {
        return [];
    }

    $parts = preg_split('/[\r\n,]+/', $technologies) ?: [];
    $parts = array_map(static fn(string $item): string => trim($item), $parts);
    $parts = array_filter($parts, static fn(string $item): bool => $item !== '');

    return array_values(array_unique($parts));
}
