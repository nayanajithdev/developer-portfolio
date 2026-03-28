<?php
declare(strict_types=1);

$slug = trim((string) ($_GET['slug'] ?? ''));

function projectTypeList(?string $projectType): array
{
    if ($projectType === null || trim($projectType) === '') {
        return [];
    }

    $parts = preg_split('/\s*,\s*/', trim($projectType)) ?: [];
    $parts = array_map(static fn(string $item): string => trim($item), $parts);
    $parts = array_filter($parts, static fn(string $item): bool => $item !== '');

    return array_values(array_unique($parts));
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/admin/includes/projects.php';

$project = null;

try {
    $project = $slug !== '' ? findPublishedProjectBySlug($slug) : null;
} catch (\Throwable $exception) {
    $project = null;
}

if ($project === null) {
    http_response_code(404);
    $siteTitle = 'Project Not Found | D. Nayanajith';
} else {
    $siteTitle = (string) $project['title'] . ' | D. Nayanajith';
}

$technologies = $project !== null ? projectTechnologiesList($project['technologies_used'] ?? null) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars((string) ($project['summary'] ?? 'Project details from D. Nayanajith.')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header is-scrolled">
            <div class="container header-inner">
                <a class="brand" href="index.php#home">
                    <img class="brand-logo" src="assets/images/logo.png" alt="D. Nayanajith logo">
                </a>

                <nav class="main-nav" aria-label="Primary">
                    <a href="index.php#home">Home</a>
                    <a href="index.php#projects">Projects</a>
                    <a href="index.php#about">About</a>
                    <a href="index.php#contact">Contact</a>
                </nav>

                <div class="primary-btn header-cta-wrap">
                    <a class="button button-primary header-cta" href="index.php#contact">Let's Talk</a>
                </div>
            </div>
        </header>

        <main>
            <section class="project-page">
                <div class="container">
                    <?php if ($project === null): ?>
                        <div class="project-not-found">
                            <p class="section-label">Project</p>
                            <h1>Project not found.</h1>
                            <p>The project you requested is unavailable or not published.</p>
                            <div class="primary-btn">
                                <a class="button button-primary" href="index.php#projects">Back to Portfolio</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="project-hero">
                            <div class="project-copy">
                                <p class="section-label">Project Details</p>
                                <span class="project-type">
                                    <?php foreach (projectTypeList((string) $project['project_type']) as $typeIndex => $type): ?>
                                        <?php if ($typeIndex > 0): ?>
                                            <span class="type-separator" aria-hidden="true">•</span>
                                        <?php endif; ?>
                                        <span><?php echo htmlspecialchars($type); ?></span>
                                    <?php endforeach; ?>
                                </span>
                                <h1><?php echo htmlspecialchars((string) $project['title']); ?></h1>
                                <p class="project-summary"><?php echo htmlspecialchars((string) $project['summary']); ?></p>

                                <div class="project-actions">
                                    <?php if (!empty($project['live_url'])): ?>
                                        <div class="primary-btn">
                                            <a class="button button-primary" href="<?php echo htmlspecialchars((string) $project['live_url']); ?>" target="_blank" rel="noopener">Visit Live Project</a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="secondary-btn">
                                        <a class="button button-secondary" href="index.php#projects">Back to Portfolio</a>
                                    </div>
                                </div>
                            </div>

                            <div class="project-media">
                                <?php if (!empty($project['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars((string) $project['image_path']); ?>" alt="<?php echo htmlspecialchars((string) ($project['image_alt'] ?: $project['title'])); ?>">
                                <?php else: ?>
                                    <div class="project-media-placeholder"></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="project-content-grid">
                            <section class="project-content-panel">
                                <h2>Description</h2>
                                <div class="project-description">
                                    <?php
                                    $description = trim((string) ($project['description'] ?? ''));
                                    if ($description === '') {
                                        $description = (string) $project['summary'];
                                    }

                                    foreach (preg_split('/\R{2,}/', $description) ?: [] as $paragraph):
                                    ?>
                                        <p><?php echo nl2br(htmlspecialchars(trim($paragraph))); ?></p>
                                    <?php endforeach; ?>
                                </div>
                            </section>

                            <aside class="project-sidebar">
                                <div class="project-side-card">
                                    <h3>Project URL</h3>
                                    <p>/projects/<?php echo htmlspecialchars((string) $project['slug']); ?></p>
                                </div>

                                <div class="project-side-card">
                                    <h3>Project Type</h3>
                                    <p class="project-type-text">
                                        <?php foreach (projectTypeList((string) $project['project_type']) as $typeIndex => $type): ?>
                                            <?php if ($typeIndex > 0): ?>
                                                <span class="type-separator" aria-hidden="true">•</span>
                                            <?php endif; ?>
                                            <span><?php echo htmlspecialchars($type); ?></span>
                                        <?php endforeach; ?>
                                    </p>
                                </div>

                                <div class="project-side-card">
                                    <h3>Technologies Used</h3>
                                    <?php if ($technologies !== []): ?>
                                        <div class="project-tech-list">
                                            <?php foreach ($technologies as $technology): ?>
                                                <span><?php echo htmlspecialchars($technology); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <p>No technologies listed yet.</p>
                                    <?php endif; ?>
                                </div>
                            </aside>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>
