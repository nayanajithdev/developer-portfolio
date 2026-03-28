<?php
declare(strict_types=1);

$siteTitle = 'D. Nayanajith | WordPress & eCommerce Developer';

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

$portfolioItems = [
    [
        'tag' => 'WordPress',
        'title' => 'Corporate Website Refresh',
        'summary' => 'A modern business website focused on clear service presentation, stronger trust, and a more professional online presence.',
        'slug' => 'corporate-website-refresh',
        'project_type' => 'Website',
        'technologies_used' => 'WordPress, PHP, CSS',
        'image_path' => null,
        'image_alt' => 'Corporate website preview',
    ],
    [
        'tag' => 'WooCommerce',
        'title' => 'Product Store Experience',
        'summary' => 'An online store layout designed for smoother browsing, clearer product pages, and a cleaner path to purchase.',
        'slug' => 'product-store-experience',
        'project_type' => 'Website',
        'technologies_used' => 'WooCommerce, PHP, JavaScript',
        'image_path' => null,
        'image_alt' => 'WooCommerce store preview',
    ],
    [
        'tag' => 'Shopify',
        'title' => 'Shopify Brand Store',
        'summary' => 'A polished storefront built around organized collections, product clarity, and a stronger visual brand experience.',
        'slug' => 'shopify-brand-store',
        'project_type' => 'Website',
        'technologies_used' => 'Shopify, Liquid, CSS',
        'image_path' => null,
        'image_alt' => 'Shopify project preview',
    ],
    [
        'tag' => 'Custom Build',
        'title' => 'Campaign Landing Page',
        'summary' => 'A focused landing page created to communicate a specific offer quickly and guide visitors toward action.',
        'slug' => 'campaign-landing-page',
        'project_type' => 'Website',
        'technologies_used' => 'PHP, HTML, CSS, JavaScript',
        'image_path' => null,
        'image_alt' => 'Landing page preview',
    ],
];

if (is_file(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';

    try {
        $statement = database()->query(
            'SELECT slug, project_type, title, summary, technologies_used, image_path, image_alt
             FROM projects
             WHERE is_published = 1
             ORDER BY sort_order ASC, id DESC'
        );

        $databaseProjects = $statement->fetchAll();

        if (is_array($databaseProjects) && $databaseProjects !== []) {
            $portfolioItems = array_map(
                static function (array $project): array {
                    return [
                        'tag' => (string) ($project['project_type'] ?? ''),
                        'title' => (string) ($project['title'] ?? ''),
                        'summary' => (string) ($project['summary'] ?? ''),
                        'slug' => (string) ($project['slug'] ?? ''),
                        'project_type' => (string) ($project['project_type'] ?? ''),
                        'technologies_used' => (string) ($project['technologies_used'] ?? ''),
                        'image_path' => $project['image_path'] ?? null,
                        'image_alt' => (string) ($project['image_alt'] ?? ($project['title'] ?? 'Project image')),
                    ];
                },
                $databaseProjects
            );
        }
    } catch (\Throwable $exception) {
        // Keep the static fallback content if the database is unavailable.
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $siteTitle; ?></title>
    <meta
        name="description"
        content="WordPress and eCommerce developer building professional websites, online stores, and custom solutions for growing businesses."
    >
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <div class="container header-inner">
                <a class="brand" href="#home">
                    <img class="brand-logo" src="assets/images/logo.png" alt="D. Nayanajith logo">
                </a>

                <nav class="main-nav" aria-label="Primary">
                    <a href="#home">Home</a>
                    <a href="#projects">Projects</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                </nav>

                <div class="primary-btn header-cta-wrap">
                    <a class="button button-primary header-cta" href="#contact">Let's Talk</a>
                </div>
            </div>
        </header>

        <main>
            <section class="hero-section" id="home">
                <div class="container hero-centered">
                    <div class="hero-content">
                        <h1>Turning Ideas Into Reliable Digital Experiences</h1>

                        <p class="hero-text">
                            I help businesses establish a strong and professional online presence with websites
                            designed to communicate clearly, build trust, and support steady growth.
                        </p>

                        <div class="hero-actions">
                            <div class="primary-btn">
                                <a class="button button-primary" href="#projects">View Projects</a>
                            </div>
                            <div class="secondary-btn">
                                <a class="button button-secondary" href="#contact">Contact Me</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="portfolio-section" id="projects">
                <div class="container">
                    <div class="portfolio-header">
                        <div class="portfolio-heading">
                            <p class="section-label">Portfolio</p>
                            <h2>Selected work built for <br>real business goals.</h2>
                        </div>

                        <p class="portfolio-intro">
                            A few examples of the kinds of websites, stores, and focused pages I can build and refine.
                        </p>
                    </div>

                    <div class="portfolio-slider" data-portfolio-slider>
                        <div class="portfolio-slider-frame">
                            <div class="portfolio-track" data-portfolio-track>
                                <?php foreach ($portfolioItems as $index => $item): ?>
                                    <article class="portfolio-slide" data-portfolio-slide>
                                        <div class="portfolio-card">
                                            <div class="portfolio-media">
                                                <?php if (!empty($item['image_path'])): ?>
                                                    <a class="portfolio-image-link" href="<?php echo htmlspecialchars('projects/' . (string) $item['slug']); ?>">
                                                        <div class="portfolio-image">
                                                            <img
                                                                src="<?php echo htmlspecialchars((string) $item['image_path']); ?>"
                                                                alt="<?php echo htmlspecialchars((string) $item['image_alt']); ?>"
                                                            >
                                                        </div>
                                                    </a>
                                                <?php else: ?>
                                                    <a class="portfolio-image-link" href="<?php echo htmlspecialchars('projects/' . (string) $item['slug']); ?>">
                                                        <div class="portfolio-image portfolio-image-<?php echo $index + 1; ?>"></div>
                                                    </a>
                                                <?php endif; ?>
                                            </div>

                                            <div class="portfolio-details">
                                                <div class="portfolio-details-top">
                                                    <span class="portfolio-tag">
                                                        <?php foreach (projectTypeList((string) $item['tag']) as $typeIndex => $type): ?>
                                                            <?php if ($typeIndex > 0): ?>
                                                                <span class="type-separator" aria-hidden="true">•</span>
                                                            <?php endif; ?>
                                                            <span><?php echo htmlspecialchars($type); ?></span>
                                                        <?php endforeach; ?>
                                                    </span>
                                                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                                    <a class="portfolio-project-link" href="<?php echo htmlspecialchars('projects/' . (string) $item['slug']); ?>">
                                                        <span>View Project</span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M7 7h10v10"></path>
                                                            <path d="M7 17 17 7"></path>
                                                        </svg>
                                                    </a>
                                                </div>

                                                <div class="portfolio-details-bottom">
                                                    <p><?php echo htmlspecialchars($item['summary']); ?></p>

                                                    <div class="portfolio-meta">
                                                        <?php foreach (array_slice(preg_split('/[\r\n,]+/', (string) ($item['technologies_used'] ?? '')) ?: [], 0, 4) as $technology): ?>
                                                            <?php $technology = trim((string) $technology); ?>
                                                            <?php if ($technology !== ''): ?>
                                                                <span><?php echo htmlspecialchars($technology); ?></span>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="portfolio-controls">
                            <button class="portfolio-nav" type="button" data-portfolio-prev aria-label="Previous project">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6"></path>
                                </svg>
                            </button>
                            <button class="portfolio-nav portfolio-nav-next" type="button" data-portfolio-next aria-label="Next project">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="about-section" id="about">
                <div class="container about-grid">
                    <div class="about-copy">
                        <p class="section-label">About Me</p>
                        <h2>I’m <span class="about-highlight about-highlight-blue">Damitha Nayanajith</span>, working with businesses to improve their digital presence.</h2>
                        <p class="about-text">
                            I work on building new platforms, improving existing systems, and managing ongoing
                            updates to keep everything running <span class="about-highlight about-highlight-green">smoothly</span>, efficiently, and in line with <span class="about-highlight about-highlight-orange">business requirements</span>.
                        </p>
                        <p class="about-text">
                            My approach is built on <span class="about-highlight about-highlight-green">clear communication</span>, practical execution, and a strong focus on
                            delivering solutions that genuinely support <span class="about-highlight about-highlight-orange">business goals</span> without unnecessary complexity.
                        </p>
                    </div>

                    <div class="about-media">
                        <div class="about-media-frame">
                            <img src="assets/images/me-without-bg.png" alt="Damitha Nayanajith portrait">
                        </div>
                    </div>
                </div>
            </section>
            <section class="contact-section" id="contact">
                <div class="container">
                    <div class="contact-layout">
                        <div class="contact-copy">
                            <p class="section-label">Contact</p>
                            <h2>Let&rsquo;s discuss your next project.</h2>
                            <p class="contact-intro">
                                For project inquiries, system improvements, or ongoing support, feel free to get in
                                touch.
                            </p>

                            <div class="contact-methods">
                                <a class="contact-method" href="https://wa.me/94715294871" target="_blank" rel="noopener">
                                    <span class="contact-method-text">WhatsApp</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 7h10v10"></path>
                                        <path d="M7 17 17 7"></path>
                                    </svg>
                                </a>

                                <a class="contact-method" href="mailto:hello@ddnayanajith.online">
                                    <span class="contact-method-text">Send an Email</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 7h10v10"></path>
                                        <path d="M7 17 17 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="contact-form-card">
                            <form class="contact-form">
                                <div class="contact-form-grid">
                                    <label class="contact-field">
                                        <span>Name</span>
                                        <input type="text" name="name" placeholder="Your name">
                                    </label>

                                    <label class="contact-field">
                                        <span>Email</span>
                                        <input type="email" name="email" placeholder="Your email">
                                    </label>
                                </div>

                                <div class="contact-field">
                                    <span>How can we help you</span>
                                    <div class="contact-select" data-contact-select>
                                        <input type="hidden" name="service_type" value="">
                                        <button class="contact-select-trigger" type="button" data-contact-select-trigger aria-expanded="false">
                                            <span data-contact-select-value>Select a service</span>
                                            <span class="contact-select-arrow" aria-hidden="true"></span>
                                        </button>

                                        <div class="contact-select-menu" data-contact-select-menu hidden>
                                            <button class="contact-select-option" type="button" data-value="website">Website</button>
                                            <button class="contact-select-option" type="button" data-value="system">System</button>
                                            <button class="contact-select-option" type="button" data-value="bug_fix">Bug Fix</button>
                                            <button class="contact-select-option" type="button" data-value="redesign">Redesign</button>
                                            <button class="contact-select-option" type="button" data-value="other">Other</button>
                                        </div>
                                    </div>
                                </div>

                                <label class="contact-field">
                                    <span>Budget Range</span>
                                    <input type="text" name="budget_range" placeholder="$50 - $2000">
                                </label>

                                <label class="contact-field">
                                    <span>Message</span>
                                    <textarea name="message" rows="6" placeholder="Tell me about your project"></textarea>
                                </label>

                                <fieldset class="contact-field contact-choice-group">
                                    <label class="contact-choice">
                                        <input type="checkbox" name="inquiry_type" value="freelance_project" data-single-checkbox>
                                        <span class="contact-choice-box" aria-hidden="true"></span>
                                        <span class="contact-choice-text">Freelance project</span>
                                    </label>

                                    <label class="contact-choice">
                                        <input type="checkbox" name="inquiry_type" value="job_contract" data-single-checkbox>
                                        <span class="contact-choice-box" aria-hidden="true"></span>
                                        <span class="contact-choice-text">Job/contract</span>
                                    </label>

                                    <label class="contact-choice">
                                        <input type="checkbox" name="inquiry_type" value="other" data-single-checkbox>
                                        <span class="contact-choice-box" aria-hidden="true"></span>
                                        <span class="contact-choice-text">Other</span>
                                    </label>
                                </fieldset>

                                <div class="secondary-btn contact-form-action">
                                    <button class="button button-secondary" type="button">
                                        <span>Send Inquiry</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path>
                                            <path d="m21.854 2.147-10.94 10.939"></path>
                                        </svg>
                                    </button>
                                </div>

                                <p class="contact-note">
                                    Prefer a faster reply? <a href="https://wa.me/94715294871" target="_blank" rel="noopener">Message me on WhatsApp</a>.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="container footer-inner">
                <div class="footer-brand">
                    <img class="footer-logo" src="assets/images/logo.png" alt="D. Nayanajith logo">
                    <p>WordPress and eCommerce developer building reliable digital experiences for businesses.</p>
                </div>

                <div class="footer-links">
                    <div class="footer-column">
                        <span class="footer-title">Navigation</span>
                        <a href="#home">Home</a>
                        <a href="#projects">Projects</a>
                        <a href="#about">About</a>
                        <a href="#contact">Contact</a>
                    </div>

                    <div class="footer-column">
                        <span class="footer-title">Connect</span>
                        <a href="tel:0715294871">071 529 4871</a>
                        <a href="https://wa.me/94715294871" target="_blank" rel="noopener">WhatsApp</a>
                        <a href="https://www.linkedin.com/in/ddnayanajith/" target="_blank" rel="noopener">LinkedIn</a>
                        <a href="https://www.instagram.com/dami._winchester/" target="_blank" rel="noopener">Instagram</a>
                    </div>
                </div>
            </div>

            <div class="container footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> D. Nayanajith. All rights reserved.</p>
            </div>
        </footer>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>

