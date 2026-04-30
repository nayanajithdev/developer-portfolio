<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

$contactFormDefaults = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'service_type' => '',
    'start_timeline' => '',
    'budget_range' => '',
    'message' => '',
    'inquiry_type' => '',
];

$contactServices = [
    'website' => 'Website',
    'system' => 'System',
    'bug_fix' => 'Bug Fix',
    'redesign' => 'Redesign',
    'other' => 'Other',
];

$contactStartTimelines = [
    'immediately' => 'Immediately',
    'interested' => 'Interested',
    'just_looking' => 'Just Looking',
];

$contactInquiryTypes = [
    'freelance_project' => 'Freelance project',
    'job_contract' => 'Job/contract',
    'other' => 'Other',
];

$testimonials = [
    [
        'stars' => 5.0,
        'source_text' => 'Fiverr',
        'source_link' => 'https://www.fiverr.com/dami871',
        'review_text' => 'Fast, efficient, and easy to recommend. The delivery process felt clear and dependable from start to finish.',
        'profile_icon_path' => null,
        'client_name' => 'Fiverr Client',
        'client_location' => 'France',
    ],
    [
        'stars' => 5.0,
        'source_text' => 'Fiverr',
        'source_link' => 'https://www.fiverr.com/dami871',
        'review_text' => 'Strong attention to detail, efficient delivery, and clear communication throughout the project.',
        'profile_icon_path' => null,
        'client_name' => 'Fiverr Client',
        'client_location' => 'United Kingdom',
    ],
    [
        'stars' => 5.0,
        'source_text' => 'Fiverr',
        'source_link' => 'https://www.fiverr.com/dami871',
        'review_text' => 'A highly recommended web developer with reliable delivery and a smooth working experience.',
        'profile_icon_path' => null,
        'client_name' => 'Fiverr Client',
        'client_location' => 'Bulgaria',
    ],
    [
        'stars' => 5.0,
        'source_text' => 'Fiverr',
        'source_link' => 'https://www.fiverr.com/dami871',
        'review_text' => 'Everything was set up clearly, with thorough explanations that made the process easy to follow.',
        'profile_icon_path' => null,
        'client_name' => 'Fiverr Client',
        'client_location' => 'United States',
    ],
];

function contactCsrfToken(): string
{
    if (!isset($_SESSION['contact_csrf_token']) || !is_string($_SESSION['contact_csrf_token'])) {
        $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['contact_csrf_token'];
}

function verifyContactCsrfToken(?string $token): bool
{
    if (!isset($_SESSION['contact_csrf_token']) || !is_string($_SESSION['contact_csrf_token'])) {
        return false;
    }

    if ($token === null || $token === '') {
        return false;
    }

    return hash_equals($_SESSION['contact_csrf_token'], $token);
}

function contactRedirect(string $fragment = '#contact'): void
{
    header('Location: ' . strtok($_SERVER['REQUEST_URI'] ?? '/', '?') . $fragment);
    exit;
}

function isAjaxRequest(): bool
{
    $requestedWith = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));

    return $requestedWith === 'xmlhttprequest' || str_contains($accept, 'application/json');
}

function contactJsonResponse(bool $success, string $message, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'csrf' => contactCsrfToken(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$siteTitle = 'D. Nayanajith | WordPress & eCommerce Developer';
$contactFormData = $contactFormDefaults;
$contactFormError = null;
$contactFormSuccess = null;

if (is_file(__DIR__ . '/config/contact.php')) {
    require_once __DIR__ . '/config/contact.php';
}

if (isset($_SESSION['contact_form_success']) && is_string($_SESSION['contact_form_success'])) {
    $contactFormSuccess = $_SESSION['contact_form_success'];
    unset($_SESSION['contact_form_success']);
}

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

function testimonialRatingDisplay(float $rating): string
{
    return rtrim(rtrim(number_format($rating, 1), '0'), '.');
}

function testimonialStarFillPercentages(float $rating): array
{
    $fills = [];

    for ($star = 0; $star < 5; $star++) {
        $fill = max(0, min(1, $rating - $star));
        $fills[] = (int) round($fill * 100);
    }

    return $fills;
}

function testimonialAvatarLetter(string $name): string
{
    $name = trim($name);

    if ($name === '') {
        return 'C';
    }

    return mb_strtoupper(mb_substr($name, 0, 1));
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

        $testimonialStatement = database()->query(
            'SELECT stars, source_text, source_link, review_text, profile_icon_path, client_name, client_location
             FROM testimonials
             WHERE is_published = 1
             ORDER BY sort_order ASC, id DESC'
        );

        $databaseTestimonials = $testimonialStatement->fetchAll();

        if (is_array($databaseTestimonials) && $databaseTestimonials !== []) {
            $testimonials = array_map(
                static function (array $testimonial): array {
                    return [
                        'stars' => (float) ($testimonial['stars'] ?? 5),
                        'source_text' => (string) ($testimonial['source_text'] ?? ''),
                        'source_link' => (string) ($testimonial['source_link'] ?? ''),
                        'review_text' => (string) ($testimonial['review_text'] ?? ''),
                        'profile_icon_path' => $testimonial['profile_icon_path'] ?? null,
                        'client_name' => (string) ($testimonial['client_name'] ?? ''),
                        'client_location' => (string) ($testimonial['client_location'] ?? ''),
                    ];
                },
                $databaseTestimonials
            );
        }
    } catch (\Throwable $exception) {
        // Keep the static fallback content if the database is unavailable.
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (string) ($_POST['form_type'] ?? '') === 'contact_inquiry') {
    $contactFormData = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'phone' => trim((string) ($_POST['phone'] ?? '')),
        'service_type' => trim((string) ($_POST['service_type'] ?? '')),
        'start_timeline' => trim((string) ($_POST['start_timeline'] ?? '')),
        'budget_range' => trim((string) ($_POST['budget_range'] ?? '')),
        'message' => trim((string) ($_POST['message'] ?? '')),
        'inquiry_type' => trim((string) ($_POST['inquiry_type'] ?? '')),
    ];

    $honeypot = trim((string) ($_POST['website'] ?? ''));

    if (!verifyContactCsrfToken($_POST['_csrf'] ?? null)) {
        $contactFormError = 'The form session expired. Please refresh the page and try again.';
    } elseif ($honeypot !== '') {
        $contactFormError = 'Could not send your inquiry. Please try again.';
    } elseif ($contactFormData['name'] === '' || mb_strlen($contactFormData['name']) < 2) {
        $contactFormError = 'Please enter your name.';
    } elseif (!filter_var($contactFormData['email'], FILTER_VALIDATE_EMAIL)) {
        $contactFormError = 'Please enter a valid email address.';
    } elseif (!isset($contactServices[$contactFormData['service_type']])) {
        $contactFormError = 'Please select how I can help you.';
    } elseif ($contactFormData['start_timeline'] !== '' && !isset($contactStartTimelines[$contactFormData['start_timeline']])) {
        $contactFormError = 'Please select a valid start timeline.';
    } elseif ($contactFormData['message'] === '' || mb_strlen($contactFormData['message']) < 10) {
        $contactFormError = 'Please enter a short message about your project.';
    } elseif ($contactFormData['inquiry_type'] !== '' && !isset($contactInquiryTypes[$contactFormData['inquiry_type']])) {
        $contactFormError = 'Please select a valid inquiry type.';
    } else {
        $contactSettings = function_exists('contactConfig') ? contactConfig() : [
            'to_email' => 'hello@ddnayanajith.online',
            'from_email' => 'hello@ddnayanajith.online',
            'from_name' => 'Portfolio Website',
        ];

        $recipientEmail = (string) ($contactSettings['to_email'] ?? 'hello@ddnayanajith.online');
        $fromEmail = (string) ($contactSettings['from_email'] ?? $recipientEmail);
        $fromName = (string) ($contactSettings['from_name'] ?? 'Portfolio Website');
        $serviceLabel = $contactServices[$contactFormData['service_type']];
        $timelineLabel = $contactFormData['start_timeline'] !== '' ? ($contactStartTimelines[$contactFormData['start_timeline']] ?? 'Not specified') : 'Not specified';
        $inquiryLabel = $contactFormData['inquiry_type'] !== '' ? ($contactInquiryTypes[$contactFormData['inquiry_type']] ?? 'Not specified') : 'Not specified';
        $budgetLabel = $contactFormData['budget_range'] !== '' ? $contactFormData['budget_range'] : 'Not specified';
        $phoneLabel = $contactFormData['phone'] !== '' ? $contactFormData['phone'] : 'Not specified';

        $subject = sprintf('New inquiry from %s', $contactFormData['name']);
        $bodyLines = [
            'New inquiry received from the portfolio website.',
            '',
            'Client Name: ' . $contactFormData['name'],
            'Client Email: ' . $contactFormData['email'],
            'Mobile Number: ' . $phoneLabel,
            'Requested Service: ' . $serviceLabel,
            'Start Timeline: ' . $timelineLabel,
            'Budget Range: ' . $budgetLabel,
            'Inquiry Type: ' . $inquiryLabel,
            '',
            'Message:',
            $contactFormData['message'],
        ];

        $mailSent = function_exists('sendContactMessage') && sendContactMessage(
            $contactSettings,
            $contactFormData['email'],
            $contactFormData['name'],
            $subject,
            implode(PHP_EOL, $bodyLines)
        );

        if ($mailSent) {
            $successMessage = 'Your inquiry was sent successfully. I will get back to you soon.';

            if (isAjaxRequest()) {
                $contactFormData = $contactFormDefaults;
                contactJsonResponse(true, $successMessage);
            }

            $_SESSION['contact_form_success'] = $successMessage;
            contactRedirect();
        }

        $contactFormError = 'Could not send your inquiry right now. Please try again or contact me directly by email or WhatsApp.';
    }

    if (isAjaxRequest()) {
        contactJsonResponse(false, $contactFormError ?? 'Could not send your inquiry right now.', 422);
    }
}

$selectedServiceLabel = $contactFormData['service_type'] !== '' && isset($contactServices[$contactFormData['service_type']])
    ? $contactServices[$contactFormData['service_type']]
    : 'How can we help you';
$selectedTimelineLabel = $contactFormData['start_timeline'] !== '' && isset($contactStartTimelines[$contactFormData['start_timeline']])
    ? $contactStartTimelines[$contactFormData['start_timeline']]
    : 'When are you ready to get started?';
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
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.21/dist/lenis.css">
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

                <div class="header-actions">
                    <a class="github-button" href="https://github.com/ddnayanajith" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M7.99992 1.33331C7.12444 1.33331 6.25753 1.50575 5.4487 1.84078C4.63986 2.17581 3.90493 2.66688 3.28587 3.28593C2.03563 4.53618 1.33325 6.23187 1.33325 7.99998C1.33325 10.9466 3.24659 13.4466 5.89325 14.3333C6.22659 14.3866 6.33325 14.18 6.33325 14C6.33325 13.8466 6.33325 13.4266 6.33325 12.8733C4.48659 13.2733 4.09325 11.98 4.09325 11.98C3.78659 11.2066 3.35325 11 3.35325 11C2.74659 10.5866 3.39992 10.6 3.39992 10.6C4.06659 10.6466 4.41992 11.2866 4.41992 11.2866C4.99992 12.3 5.97992 12 6.35992 11.84C6.41992 11.4066 6.59325 11.1133 6.77992 10.9466C5.29992 10.78 3.74659 10.2066 3.74659 7.66665C3.74659 6.92665 3.99992 6.33331 4.43325 5.85998C4.36659 5.69331 4.13325 4.99998 4.49992 4.09998C4.49992 4.09998 5.05992 3.91998 6.33325 4.77998C6.85992 4.63331 7.43325 4.55998 7.99992 4.55998C8.56659 4.55998 9.13992 4.63331 9.66659 4.77998C10.9399 3.91998 11.4999 4.09998 11.4999 4.09998C11.8666 4.99998 11.6333 5.69331 11.5666 5.85998C11.9999 6.33331 12.2533 6.92665 12.2533 7.66665C12.2533 10.2133 10.6933 10.7733 9.20659 10.94C9.44659 11.1466 9.66659 11.5533 9.66659 12.1733C9.66659 13.0666 9.66659 13.7866 9.66659 14C9.66659 14.18 9.77325 14.3933 10.1133 14.3333C12.7599 13.44 14.6666 10.9466 14.6666 7.99998C14.6666 7.1245 14.4941 6.25759 14.1591 5.44876C13.8241 4.63992 13.333 3.90499 12.714 3.28593C12.0949 2.66688 11.36 2.17581 10.5511 1.84078C9.7423 1.50575 8.8754 1.33331 7.99992 1.33331V1.33331Z" fill="currentColor"></path>
                        </svg>
                        <span>GitHub</span>
                    </a>

                    <div class="primary-btn header-cta-wrap">
                        <a class="button button-primary header-cta" href="#contact">Let's Talk</a>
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
                    <a href="#home" data-mobile-nav-link>Home</a>
                    <a href="#projects" data-mobile-nav-link>Projects</a>
                    <a href="#about" data-mobile-nav-link>About</a>
                    <a href="#contact" data-mobile-nav-link>Contact</a>
                </nav>

                <div class="mobile-nav-socials" aria-label="Social links">
                    <a href="https://github.com/ddnayanajith" target="_blank" rel="noopener">GitHub</a>
                    <a href="https://www.linkedin.com/in/ddnayanajith/" target="_blank" rel="noopener">LinkedIn</a>
                    <a href="https://www.instagram.com/dami._winchester/" target="_blank" rel="noopener">Instagram</a>
                    <a href="https://wa.me/94715294871" target="_blank" rel="noopener">WhatsApp</a>
                </div>

                <div class="mobile-nav-footer">
                    <div class="primary-btn mobile-nav-cta">
                        <a class="button button-primary" href="#contact" data-mobile-nav-link>Let's Talk</a>
                    </div>
                </div>
            </div>
        </div>

        <main>
            <section class="hero-section" id="home">
                <div class="container hero-centered">
                    <div class="hero-content">
                        <h1>Turning Ideas Into Practical & Reliable Digital Solutions</h1>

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

            <section class="portfolio-grid-section" id="projects" aria-labelledby="portfolio-grid-title">
                <div class="container">
                    <div class="portfolio-grid-header">
                        <div>
                            <p class="section-label">Portfolio</p>
                            <h2 id="portfolio-grid-title">Selected work built for <br>real business goals</h2>
                        </div>
                    </div>

                    <div class="portfolio-grid-list">
                        <?php foreach (array_slice($portfolioItems, 0, 4) as $index => $item): ?>
                            <article class="portfolio-grid-item">
                                <a class="portfolio-grid-card" href="<?php echo htmlspecialchars('projects/' . (string) $item['slug']); ?>">
                                    <div class="portfolio-grid-image portfolio-image-<?php echo $index + 1; ?>">
                                        <?php if (!empty($item['image_path'])): ?>
                                            <img
                                                src="<?php echo htmlspecialchars((string) $item['image_path']); ?>"
                                                alt="<?php echo htmlspecialchars((string) $item['image_alt']); ?>"
                                            >
                                        <?php endif; ?>
                                    </div>

                                    <div class="portfolio-grid-content">
                                        <span class="portfolio-grid-tag">
                                            <?php foreach (projectTypeList((string) $item['tag']) as $typeIndex => $type): ?>
                                                <?php if ($typeIndex > 0): ?>
                                                    <span class="type-separator" aria-hidden="true">&bull;</span>
                                                <?php endif; ?>
                                                <span><?php echo htmlspecialchars($type); ?></span>
                                            <?php endforeach; ?>
                                        </span>

                                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                    </div>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="about-section" id="about">
                <div class="container about-grid">
                    <div class="about-copy">
                        <p class="section-label">About Me</p>
                        <h2 data-scroll-reveal-text>I&rsquo;m Damitha, based in Sri Lanka. I help businesses build dependable digital solutions with clarity and purpose.</h2>

                        <div class="about-point-list">
                            <article class="about-point">
                                <h3>What I Do</h3>
                                <p>I develop websites and systems, including business websites, e-commerce platforms, and custom solutions built around your needs.</p>
                            </article>

                            <article class="about-point">
                                <h3>How I Help You</h3>
                                <p>I focus on building solutions that simplify your workflow, reduce manual work, and give you a system you can rely on, as your business grows.</p>
                            </article>
                        </div>

                    </div>

                    <div class="about-media">
                        <div class="about-media-frame">
                            <img src="assets/images/me.png" alt="Damitha Nayanajith portrait">
                            <div class="about-media-caption">
                                <span class="about-media-name">Damitha Nayanajith</span>
                                <span class="about-media-role">Web Developer &amp; Designer</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container about-details-grid">
                    <div class="about-details-heading">
                        <h3>Tools &amp; Technologies <br>Used in My Work</h3>
                    </div>

                    <div class="about-details-content">
                        <div class="about-tools-grid">
                            <section class="about-tool-group" aria-labelledby="about-tools-development">
                                <h3 id="about-tools-development">Development Tools</h3>
                                <div class="about-tool-items">
                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="assets/images/wordpress-icon.svg" alt="WordPress icon">
                                        </div>
                                        <span class="about-tool-label">WordPress</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="assets/images/shopify.svg" alt="Shopify icon">
                                        </div>
                                        <span class="about-tool-label">Shopify</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vscode/vscode-original.svg" alt="VS Code icon">
                                        </div>
                                        <span class="about-tool-label">VS Code</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon about-tool-icon-muted">
                                            <img src="assets/images/icons8-github-250.svg" alt="GitHub icon">
                                        </div>
                                        <span class="about-tool-label">GitHub</span>
                                    </article>
                                </div>
                            </section>

                            <section class="about-tool-group" aria-labelledby="about-tools-technologies">
                                <h3 id="about-tools-technologies">Core Technologies</h3>
                                <div class="about-tool-items">
                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg" alt="HTML icon">
                                        </div>
                                        <span class="about-tool-label">HTML</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg" alt="CSS icon">
                                        </div>
                                        <span class="about-tool-label">CSS</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg" alt="JavaScript icon">
                                        </div>
                                        <span class="about-tool-label">JavaScript</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="assets/images/PHP.svg" alt="PHP icon">
                                        </div>
                                        <span class="about-tool-label">PHP</span>
                                    </article>
                                </div>
                            </section>

                            <section class="about-tool-group" aria-labelledby="about-tools-design">
                                <h3 id="about-tools-design">Design</h3>
                                <div class="about-tool-items">
                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg" alt="Figma icon">
                                        </div>
                                        <span class="about-tool-label">Figma</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/xd/xd-original.svg" alt="Adobe XD icon">
                                        </div>
                                        <span class="about-tool-label">Adobe XD</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/photoshop/photoshop-original.svg" alt="Photoshop icon">
                                        </div>
                                        <span class="about-tool-label">Photoshop</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/illustrator/illustrator-original.svg" alt="Illustrator icon">
                                        </div>
                                        <span class="about-tool-label">Illustrator</span>
                                    </article>
                                </div>
                            </section>

                            <section class="about-tool-group" aria-labelledby="about-tools-ai">
                                <h3 id="about-tools-ai">AI-Assisted Tools</h3>
                                <div class="about-tool-items">
                                    <article class="about-tool-card">
                                        <div class="about-tool-icon about-tool-icon-dark">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/e/ef/ChatGPT-Logo.svg" alt="ChatGPT icon">
                                        </div>
                                        <span class="about-tool-label">ChatGPT</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="assets/images/claude-color.svg" alt="Claude icon">
                                        </div>
                                        <span class="about-tool-label">Claude</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="assets/images/deepseek-color.svg" alt="DeepSeek icon">
                                        </div>
                                        <span class="about-tool-label">DeepSeek</span>
                                    </article>

                                    <article class="about-tool-card">
                                        <div class="about-tool-icon">
                                            <img src="assets/images/antigravity-color.svg" alt="Antigravity icon">
                                        </div>
                                        <span class="about-tool-label">Antigravity</span>
                                    </article>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </section>

            <section class="why-choose-section" id="why-choose-me">
                <div class="container">
                    <div class="why-choose-header">
                        <p class="section-label">Why Choose Me</p>
                        <h2>Why working with me makes your project simpler, more reliable, and built to last.</h2>
                    </div>

                    <div class="why-choose-list">
                        <article class="why-choose-item">
                            <h3>Built for real business use</h3>
                            <p>I focus on solutions that fit actual workflows, reduce friction, and support the way your business operates day to day.</p>
                        </article>

                        <article class="why-choose-item">
                            <h3>Clear, maintainable execution</h3>
                            <p>Everything is built with clarity in mind, so your website or system stays easier to manage, improve, and scale over time.</p>
                        </article>

                        <article class="why-choose-item">
                            <h3>Long-term reliability</h3>
                            <p>The goal is not just to deliver something that looks good, but to give you a dependable digital foundation your business can keep growing on.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="testimonials-section" id="reviews">
                <div class="container">
                    <div class="testimonials-header">
                        <p class="section-label">Testimonials</p>
                        <h2>What clients have said about working with me</h2>
                    </div>

                    <div class="testimonials-slider" data-testimonials-slider>
                        <div class="testimonials-slider-frame">
                            <div class="testimonials-track" data-testimonials-track>
                                <?php foreach ($testimonials as $testimonial): ?>
                                    <article
                                        class="testimonial-slide"
                                        data-testimonial-slide
                                        data-review-text="<?php echo htmlspecialchars((string) $testimonial['review_text']); ?>"
                                        data-review-name="<?php echo htmlspecialchars((string) $testimonial['client_name']); ?>"
                                        data-review-location="<?php echo htmlspecialchars((string) $testimonial['client_location']); ?>"
                                        data-review-stars="<?php echo htmlspecialchars(testimonialRatingDisplay((float) $testimonial['stars'])); ?>"
                                        data-review-source-text="<?php echo htmlspecialchars((string) $testimonial['source_text']); ?>"
                                        data-review-source-link="<?php echo htmlspecialchars((string) $testimonial['source_link']); ?>"
                                        data-review-avatar-letter="<?php echo htmlspecialchars(testimonialAvatarLetter((string) $testimonial['client_name'])); ?>"
                                        data-review-avatar-image="<?php echo htmlspecialchars((string) ($testimonial['profile_icon_path'] ?? '')); ?>"
                                    >
                                        <div class="testimonial-card">
                                            <div class="testimonial-body">
                                                <div class="testimonial-top">
                                                    <div class="testimonial-stars" aria-label="<?php echo htmlspecialchars(testimonialRatingDisplay((float) $testimonial['stars'])); ?> out of 5 stars">
                                                        <?php foreach (testimonialStarFillPercentages((float) $testimonial['stars']) as $fill): ?>
                                                            <span class="testimonial-star" aria-hidden="true">
                                                                <svg class="testimonial-star-base" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>
                                                                </svg>
                                                                <span class="testimonial-star-fill" style="width: <?php echo $fill; ?>%;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>
                                                                    </svg>
                                                                </span>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    <?php if (!empty($testimonial['source_link'])): ?>
                                                        <a class="testimonial-source-link-inline" href="<?php echo htmlspecialchars((string) $testimonial['source_link']); ?>" target="_blank" rel="noopener">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                                            </svg>
                                                            <span><?php echo htmlspecialchars((string) ($testimonial['source_text'] !== '' ? $testimonial['source_text'] : 'Source')); ?></span>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="testimonial-quote"><?php echo htmlspecialchars((string) $testimonial['review_text']); ?></p>
                                            </div>
                                            <div class="testimonial-meta">
                                                <div class="testimonial-avatar">
                                                    <?php if (!empty($testimonial['profile_icon_path'])): ?>
                                                        <img src="<?php echo htmlspecialchars(ltrim((string) $testimonial['profile_icon_path'], '/')); ?>" alt="<?php echo htmlspecialchars((string) $testimonial['client_name']); ?>">
                                                    <?php else: ?>
                                                        <span aria-hidden="true"><?php echo htmlspecialchars(testimonialAvatarLetter((string) $testimonial['client_name'])); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="testimonial-meta-copy">
                                                    <span class="testimonial-client-name"><?php echo htmlspecialchars((string) $testimonial['client_name']); ?></span>
                                                    <span class="testimonial-country"><?php echo htmlspecialchars((string) $testimonial['client_location']); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="testimonials-autoplay">
                            <button class="testimonials-autoplay-toggle" type="button" data-testimonials-autoplay-toggle aria-label="Pause testimonials autoplay" aria-pressed="false">
                                <svg class="testimonials-autoplay-ring" viewBox="0 0 64 64" aria-hidden="true">
                                    <circle class="testimonials-autoplay-ring-track" cx="32" cy="32" r="28"></circle>
                                    <circle class="testimonials-autoplay-ring-progress" cx="32" cy="32" r="28"></circle>
                                </svg>
                                <span class="testimonials-autoplay-icon testimonials-autoplay-icon-pause" data-testimonials-pause-icon aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="14" y="3" width="5" height="18" rx="1"></rect>
                                        <rect x="5" y="3" width="5" height="18" rx="1"></rect>
                                    </svg>
                                </span>
                                <span class="testimonials-autoplay-icon testimonials-autoplay-icon-play" data-testimonials-play-icon aria-hidden="true" hidden>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <div class="review-modal" data-review-modal hidden>
                <div class="review-modal-backdrop" data-review-close></div>

                <div class="review-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
                    <button class="review-modal-close" type="button" aria-label="Close review" data-review-close>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>

                    <article class="testimonial-card review-modal-card">
                        <div class="testimonial-body">
                            <div class="testimonial-top">
                                <div class="testimonial-stars" data-review-modal-stars aria-label="5 out of 5 stars"></div>
                                <a class="testimonial-source-link-inline" href="#" target="_blank" rel="noopener" data-review-modal-source>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                    </svg>
                                    <span data-review-modal-source-label>Source</span>
                                </a>
                            </div>

                            <p class="testimonial-quote review-modal-quote" data-review-modal-text></p>
                        </div>

                        <div class="testimonial-meta">
                            <div class="testimonial-avatar" data-review-modal-avatar>
                                <span aria-hidden="true" data-review-modal-avatar-letter>F</span>
                            </div>
                            <div class="testimonial-meta-copy">
                                <span class="testimonial-client-name" id="review-modal-title" data-review-modal-name>Client Name</span>
                                <span class="testimonial-country" data-review-modal-location>Location</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <section class="contact-section" id="contact">
                <div class="container">
                    <div class="contact-layout">
                        <div class="contact-copy">
                            <p class="section-label">Contact</p>
                            <h2>Let&rsquo;s discuss your next project</h2>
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
                            <form class="contact-form" method="post" action="#contact" data-contact-form>
                                <input type="hidden" name="form_type" value="contact_inquiry">
                                <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars(contactCsrfToken()); ?>">
                                <input class="contact-honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

                                <div class="contact-form-feedback" data-contact-form-feedback <?php echo ($contactFormError === null && $contactFormSuccess === null) ? 'hidden' : ''; ?>>
                                    <?php if ($contactFormError !== null): ?>
                                        <div class="contact-form-message contact-form-message-error"><?php echo htmlspecialchars($contactFormError); ?></div>
                                    <?php endif; ?>

                                    <?php if ($contactFormSuccess !== null): ?>
                                        <div class="contact-form-message contact-form-message-success"><?php echo htmlspecialchars($contactFormSuccess); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="contact-form-grid">
                                    <label class="contact-field">
                                        <input type="text" name="name" placeholder="Your name" value="<?php echo htmlspecialchars($contactFormData['name']); ?>" required>
                                    </label>

                                    <label class="contact-field">
                                        <input type="email" name="email" placeholder="Email address" value="<?php echo htmlspecialchars($contactFormData['email']); ?>" required>
                                    </label>

                                    <label class="contact-field">
                                        <input type="text" name="phone" placeholder="Phone Number (Optional)" value="<?php echo htmlspecialchars($contactFormData['phone']); ?>">
                                    </label>

                                    <div class="contact-field">
                                        <div class="contact-select <?php echo $contactFormData['service_type'] !== '' ? 'has-value' : ''; ?>" data-contact-select>
                                            <input type="hidden" name="service_type" value="<?php echo htmlspecialchars($contactFormData['service_type']); ?>">
                                            <button class="contact-select-trigger" type="button" data-contact-select-trigger aria-expanded="false">
                                                <span data-contact-select-value data-default-label="How can we help you"><?php echo htmlspecialchars($selectedServiceLabel); ?></span>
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
                                        <input type="text" name="budget_range" placeholder="Budget Range ($50 - $200)" value="<?php echo htmlspecialchars($contactFormData['budget_range']); ?>">
                                    </label>

                                    <div class="contact-field">
                                        <div class="contact-select <?php echo $contactFormData['start_timeline'] !== '' ? 'has-value' : ''; ?>" data-contact-select>
                                            <input type="hidden" name="start_timeline" value="<?php echo htmlspecialchars($contactFormData['start_timeline']); ?>">
                                            <button class="contact-select-trigger" type="button" data-contact-select-trigger aria-expanded="false">
                                                <span data-contact-select-value data-default-label="When are you ready to get started?"><?php echo htmlspecialchars($selectedTimelineLabel); ?></span>
                                                <span class="contact-select-arrow" aria-hidden="true"></span>
                                            </button>

                                            <div class="contact-select-menu" data-contact-select-menu hidden>
                                                <button class="contact-select-option" type="button" data-value="immediately">Immediately</button>
                                                <button class="contact-select-option" type="button" data-value="interested">Interested</button>
                                                <button class="contact-select-option" type="button" data-value="just_looking">Just looking</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <label class="contact-field">
                                    <textarea name="message" rows="6" placeholder="Tell me about your project" required><?php echo htmlspecialchars($contactFormData['message']); ?></textarea>
                                </label>

                                <fieldset class="contact-field contact-choice-group">
                                    <label class="contact-choice">
                                        <input type="checkbox" name="inquiry_type" value="freelance_project" data-single-checkbox <?php echo $contactFormData['inquiry_type'] === 'freelance_project' ? 'checked' : ''; ?>>
                                        <span class="contact-choice-box" aria-hidden="true"></span>
                                        <span class="contact-choice-text">Freelance project</span>
                                    </label>

                                    <label class="contact-choice">
                                        <input type="checkbox" name="inquiry_type" value="job_contract" data-single-checkbox <?php echo $contactFormData['inquiry_type'] === 'job_contract' ? 'checked' : ''; ?>>
                                        <span class="contact-choice-box" aria-hidden="true"></span>
                                        <span class="contact-choice-text">Job/contract</span>
                                    </label>

                                    <label class="contact-choice">
                                        <input type="checkbox" name="inquiry_type" value="other" data-single-checkbox <?php echo $contactFormData['inquiry_type'] === 'other' ? 'checked' : ''; ?>>
                                        <span class="contact-choice-box" aria-hidden="true"></span>
                                        <span class="contact-choice-text">Other</span>
                                    </label>
                                </fieldset>

                                <div class="secondary-btn contact-form-action">
                                    <button class="button button-secondary" type="submit">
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
                    <p>Independent developer focused on thoughtful design, practical development, and dependable long-term support.</p>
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
    <script src="assets/js/main.js"></script>
</body>
</html>
