<?php
declare(strict_types=1);

$slug = trim((string) ($_GET['slug'] ?? ''));

function projectAppUrl(string $path = ''): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $basePath = rtrim(dirname($scriptName), '/');

    if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
        $basePath = '';
    }

    return $basePath . '/' . ltrim($path, '/');
}

function technologyColorClass(string $technology): string
{
    $normalized = strtolower(trim($technology));

    return match ($normalized) {
        'wordpress' => 'tech-pill--wordpress',
        'elementor' => 'tech-pill--elementor',
        'php' => 'tech-pill--php',
        'html', 'htm' => 'tech-pill--html',
        'css' => 'tech-pill--css',
        'mysql' => 'tech-pill--mysql',
        'javascript', 'js' => 'tech-pill--javascript',
        default => 'tech-pill--default',
    };
}

function displayProjectUrl(string $url): string
{
    $display = preg_replace('#^https?://#i', '', trim($url)) ?? trim($url);
    return rtrim($display, '/');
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
}

$technologyItems = $project !== null ? projectTechnologiesList((string) ($project['technologies_used'] ?? '')) : [];

$siteTitle = $project !== null
    ? ((string) $project['title'] . ' | D. Nayanajith')
    : 'Project | D. Nayanajith';
$siteDescription = $project !== null && trim((string) ($project['summary'] ?? '')) !== ''
    ? (string) $project['summary']
    : 'Project page from D. Nayanajith.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($siteDescription); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.21/dist/lenis.css">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(projectAppUrl('assets/css/style.css')); ?>">
</head>
<body>
    <div class="page-shell">
        <header class="site-header is-scrolled">
            <div class="container header-inner">
                <a class="brand" href="<?php echo htmlspecialchars(projectAppUrl('index.php#home')); ?>">
                    <img class="brand-logo" src="<?php echo htmlspecialchars(projectAppUrl('assets/images/logo.png')); ?>" alt="D. Nayanajith logo">
                </a>

                <nav class="main-nav" aria-label="Primary">
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#home')); ?>">Home</a>
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#projects')); ?>">Projects</a>
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#about')); ?>">About</a>
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#contact')); ?>">Contact</a>
                </nav>

                <div class="header-actions">
                    <a class="github-button" href="https://github.com/ddnayanajith" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M7.99992 1.33331C7.12444 1.33331 6.25753 1.50575 5.4487 1.84078C4.63986 2.17581 3.90493 2.66688 3.28587 3.28593C2.03563 4.53618 1.33325 6.23187 1.33325 7.99998C1.33325 10.9466 3.24659 13.4466 5.89325 14.3333C6.22659 14.3866 6.33325 14.18 6.33325 14C6.33325 13.8466 6.33325 13.4266 6.33325 12.8733C4.48659 13.2733 4.09325 11.98 4.09325 11.98C3.78659 11.2066 3.35325 11 3.35325 11C2.74659 10.5866 3.39992 10.6 3.39992 10.6C4.06659 10.6466 4.41992 11.2866 4.41992 11.2866C4.99992 12.3 5.97992 12 6.35992 11.84C6.41992 11.4066 6.59325 11.1133 6.77992 10.9466C5.29992 10.78 3.74659 10.2066 3.74659 7.66665C3.74659 6.92665 3.99992 6.33331 4.43325 5.85998C4.36659 5.69331 4.13325 4.99998 4.49992 4.09998C4.49992 4.09998 5.05992 3.91998 6.33325 4.77998C6.85992 4.63331 7.43325 4.55998 7.99992 4.55998C8.56659 4.55998 9.13992 4.63331 9.66659 4.77998C10.9399 3.91998 11.4999 4.09998 11.4999 4.09998C11.8666 4.99998 11.6333 5.69331 11.5666 5.85998C11.9999 6.33331 12.2533 6.92665 12.2533 7.66665C12.2533 10.2133 10.6933 10.7733 9.20659 10.94C9.44659 11.1466 9.66659 11.5533 9.66659 12.1733C9.66659 13.0666 9.66659 13.7866 9.66659 14C9.66659 14.18 9.77325 14.3933 10.1133 14.3333C12.7599 13.44 14.6666 10.9466 14.6666 7.99998C14.6666 7.1245 14.4941 6.25759 14.1591 5.44876C13.8241 4.63992 13.333 3.90499 12.714 3.28593C12.0949 2.66688 11.36 2.17581 10.5511 1.84078C9.7423 1.50575 8.8754 1.33331 7.99992 1.33331V1.33331Z" fill="currentColor"></path>
                        </svg>
                        <span>GitHub</span>
                    </a>

                    <div class="primary-btn header-cta-wrap">
                        <a class="button button-primary header-cta" href="<?php echo htmlspecialchars(projectAppUrl('index.php#contact')); ?>">Let's Talk</a>
                    </div>
                </div>

                <button class="mobile-nav-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav-panel" data-mobile-nav-toggle>
                    <span class="mobile-nav-toggle-icon" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
        </header>

        <div class="mobile-nav-panel" id="mobile-nav-panel" data-mobile-nav-panel hidden>
            <div class="mobile-nav-backdrop" data-mobile-nav-close></div>

            <div class="mobile-nav-sheet">
                <nav class="mobile-nav-links" aria-label="Mobile">
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#home')); ?>" data-mobile-nav-link>Home</a>
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#projects')); ?>" data-mobile-nav-link>Projects</a>
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#about')); ?>" data-mobile-nav-link>About</a>
                    <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#contact')); ?>" data-mobile-nav-link>Contact</a>
                </nav>

                <div class="mobile-nav-socials" aria-label="Social links">
                    <a href="https://github.com/ddnayanajith" target="_blank" rel="noopener">GitHub</a>
                    <a href="https://www.linkedin.com/in/ddnayanajith/" target="_blank" rel="noopener">LinkedIn</a>
                    <a href="https://www.instagram.com/dami._winchester/" target="_blank" rel="noopener">Instagram</a>
                    <a href="https://wa.me/94715294871" target="_blank" rel="noopener">WhatsApp</a>
                </div>

                <div class="mobile-nav-footer">
                    <div class="primary-btn mobile-nav-cta">
                        <a class="button button-primary" href="<?php echo htmlspecialchars(projectAppUrl('index.php#contact')); ?>" data-mobile-nav-link>Let's Talk</a>
                    </div>
                </div>
            </div>
        </div>

        <main class="project-page">
            <div class="container">
                <?php if ($project === null): ?>
                    <div class="project-not-found">
                        <p class="section-label">Project</p>
                        <h1>Project not found.</h1>
                        <p>The project you requested is unavailable or not published.</p>
                    </div>
                <?php else: ?>
                    <section class="project-gallery-section">
                        <div class="project-gallery-heading-copy">
                            <h1><?php echo htmlspecialchars((string) $project['title']); ?></h1>
                        </div>

                        <div class="project-layout">
                            <div class="project-layout-main">
                                <?php if (!empty($project['image_path'])): ?>
                                    <div class="project-gallery">
                                        <div class="project-gallery-main">
                                            <img
                                                src="<?php echo htmlspecialchars(projectAppUrl((string) $project['image_path'])); ?>"
                                                alt="<?php echo htmlspecialchars((string) ($project['image_alt'] ?: $project['title'])); ?>"
                                            >
                                        </div>
                                    </div>

                                <?php else: ?>
                                    <div class="project-gallery">
                                        <div class="project-gallery-main project-gallery-main-empty"></div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($project['description'])): ?>
                                    <div class="project-description-block">
                                        <div class="project-description">
                                            <?php echo (string) $project['description']; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <aside class="project-layout-side">
                                <div class="project-meta-list">
                                    <?php if (!empty($project['client_name'])): ?>
                                        <div class="project-meta-item">
                                            <span class="project-meta-label">Client</span>
                                            <p class="project-meta-value"><?php echo htmlspecialchars((string) $project['client_name']); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($project['project_year'])): ?>
                                        <div class="project-meta-item">
                                            <span class="project-meta-label">Year</span>
                                            <p class="project-meta-value"><?php echo htmlspecialchars((string) $project['project_year']); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($project['project_type'])): ?>
                                        <div class="project-meta-item">
                                            <span class="project-meta-label">Project Type</span>
                                            <p class="project-meta-value"><?php echo htmlspecialchars((string) $project['project_type']); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($technologyItems !== []): ?>
                                        <div class="project-meta-item">
                                            <span class="project-meta-label">Technologies Used</span>
                                            <div class="project-tech-pills">
                                                <?php foreach ($technologyItems as $technology): ?>
                                                    <span class="<?php echo htmlspecialchars(technologyColorClass($technology)); ?>"><?php echo htmlspecialchars($technology); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($project['live_url'])): ?>
                                        <div class="project-meta-item">
                                            <div class="secondary-btn project-meta-action">
                                                <a class="button button-secondary" href="<?php echo htmlspecialchars((string) $project['live_url']); ?>" target="_blank" rel="noopener">
                                                    <span>View Live Site</span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M7 7h10v10"></path>
                                                        <path d="M7 17 17 7"></path>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </aside>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        </main>

        <footer class="site-footer">
            <div class="container footer-inner">
                <div class="footer-brand">
                    <img class="footer-logo" src="<?php echo htmlspecialchars(projectAppUrl('assets/images/logo.png')); ?>" alt="D. Nayanajith logo">
                    <p>WordPress and eCommerce developer building reliable digital experiences for businesses.</p>
                </div>

                <div class="footer-links">
                    <div class="footer-column">
                        <span class="footer-title">Navigation</span>
                        <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#home')); ?>">Home</a>
                        <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#projects')); ?>">Projects</a>
                        <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#about')); ?>">About</a>
                        <a href="<?php echo htmlspecialchars(projectAppUrl('index.php#contact')); ?>">Contact</a>
                    </div>

                    <div class="footer-column">
                        <span class="footer-title">Connect</span>
                        <a class="footer-external-link" href="https://github.com/ddnayanajith" target="_blank" rel="noopener">
                            <span>GitHub</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 7h10v10"></path>
                                <path d="M7 17 17 7"></path>
                            </svg>
                        </a>
                        <a class="footer-external-link" href="https://wa.me/94715294871" target="_blank" rel="noopener">
                            <span>WhatsApp</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 7h10v10"></path>
                                <path d="M7 17 17 7"></path>
                            </svg>
                        </a>
                        <a class="footer-external-link" href="https://www.linkedin.com/in/ddnayanajith/" target="_blank" rel="noopener">
                            <span>LinkedIn</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 7h10v10"></path>
                                <path d="M7 17 17 7"></path>
                            </svg>
                        </a>
                        <a class="footer-external-link" href="https://www.instagram.com/dami._winchester/" target="_blank" rel="noopener">
                            <span>Instagram</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 7h10v10"></path>
                                <path d="M7 17 17 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="container footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> D. Nayanajith. All rights reserved.</p>
            </div>
        </footer>
    </div>
    <script src="https://unpkg.com/lenis@1.3.21/dist/lenis.min.js"></script>
    <script src="<?php echo htmlspecialchars(projectAppUrl('assets/js/main.js')); ?>"></script>
</body>
</html>
