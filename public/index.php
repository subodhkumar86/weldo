<?php
declare(strict_types=1);

// Allow PHP built-in server to serve existing static files (CSS, JS, SVG, uploads) directly
if (PHP_SAPI === 'cli-server') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $staticFile = __DIR__ . $uriPath;
    if ($uriPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

define('BASE_PATH', dirname(__DIR__));

// PSR-4 Autoloader for App\
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

$configFile = is_file(BASE_PATH . '/config/config.php')
    ? BASE_PATH . '/config/config.php'
    : BASE_PATH . '/config/config.example.php';
$config = require $configFile;
$fallbackCatalogue = require BASE_PATH . '/config/catalogue.php';

date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Kolkata');

// Safe global exception handler (logs to storage/logs and renders branded 500 page in production)
set_exception_handler(static function (Throwable $e) use ($config): void {
    $logDir = BASE_PATH . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    @error_log('[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL, 3, $logDir . '/app.log');
    http_response_code(500);
    if (!empty($config['app']['debug'])) {
        echo '<pre style="padding:20px;font-family:monospace;">' . htmlspecialchars((string)$e, ENT_QUOTES, 'UTF-8') . '</pre>';
        return;
    }
    $errView = BASE_PATH . '/app/Views/errors/500.php';
    if (is_file($errView)) {
        require $errView;
    } else {
        echo '500 — Internal Server Error';
    }
});

App\Core\Security::initSession($config['security']['session_name'] ?? 'WELDO_SID');

$pdo = App\Core\Database::connect($config['database'] ?? []);
$siteData = new App\Services\SiteDataService($pdo, $fallbackCatalogue);
$leadService = new App\Services\LeadService($pdo);
$notifier = new App\Services\NotificationService($config['mail'] ?? []);
$userAuth = new App\Services\UserAuthService($pdo);
$adminAuth = new App\Services\AdminAuthService($pdo, $config['security'] ?? []);
$adminData = new App\Services\AdminDataService($pdo);
$view = new App\Core\View(BASE_PATH . '/app/Views');
$router = new App\Core\Router();

function e(?string $value): string
{
    return App\Core\Security::escape($value);
}

function inr(float|int $amount): string
{
    return App\Core\Security::formatInr($amount);
}

function product_icon(string $slug, string $color = '#1D4ED8'): string
{
    $icons = [
        'billing-account-crm' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="' . $color . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>',
        'business-crm' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="' . $color . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'inventory-manufacturing-erp' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="' . $color . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
        'hrms-workforce-management' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="' . $color . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
    ];
    return $icons[$slug] ?? $icons['billing-account-crm'];
}

function industry_icon(string $slug): string
{
    $icons = [
        'retail-and-trading' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1D4ED8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'manufacturing' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        'distribution-and-wholesale' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284C7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
        'service-businesses' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4F46E5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    ];
    return $icons[$slug] ?? $icons['retail-and-trading'];
}

// Shared public view context
$shared = static function (array $extra = []) use ($config, $siteData): array {
    return array_merge([
        'config' => $config,
        'settings' => $siteData->getSettings(),
        'products' => $siteData->getProducts(),
        'solutions' => $siteData->getSolutions(),
        'industries' => $siteData->getIndustries(),
        'commercialTerms' => $siteData->getCommercialTerms(),
        'promotion' => $siteData->getActivePromotion(),
    ], $extra);
};

// -------------------- PUBLIC ROUTES --------------------

$router->get('/', static function () use ($view, $siteData, $shared, $config): void {
    $orgSchema = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'WELDO',
        'url' => $config['app']['url'] ?? 'https://weldo.in',
        'slogan' => 'Smart Software. Better Business.',
    ], JSON_UNESCAPED_SLASHES);

    $view->render('public/home', $shared([
        'pageTitle' => 'WELDO — Smart Software. Better Business.',
        'metaDescription' => '100% cloud-based Billing & Account CRM, Business CRM, Inventory & Manufacturing ERP, and HRMS & Workforce Management. Annual INR plans with zero installation charges.',
        'activeNav' => 'home',
        'faqs' => $siteData->getFaqs(),
        'testimonials' => $siteData->getPublishedTestimonials(),
        'jsonLd' => $orgSchema,
    ]));
});

$router->get('/products', static function () use ($view, $shared): void {
    $view->render('public/products-index', $shared([
        'pageTitle' => 'Official Software Catalogue — 4 Cloud Products | WELDO',
        'metaDescription' => 'Explore WELDO Billing & Account CRM, Business CRM, Inventory & Manufacturing ERP, and HRMS & Workforce Management.',
        'activeNav' => 'products',
    ]));
});

$router->get('/products/{slug}', static function (array $params) use ($view, $siteData, $shared): void {
    $product = $siteData->getProductBySlug($params['slug'] ?? '');
    if (!$product) {
        http_response_code(404);
        echo 'Product not found.';
        return;
    }

    $productSchema = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => 'WELDO ' . $product['name'],
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Cloud / Web',
        'offers' => [
            '@type' => 'AggregateOffer',
            'priceCurrency' => 'INR',
            'lowPrice' => $product['plans'][0]['price'] ?? 0,
            'highPrice' => $product['plans'][2]['price'] ?? 0,
        ],
    ], JSON_UNESCAPED_SLASHES);

    $view->render('public/product-detail', $shared([
        'pageTitle' => $product['seo_title'] ?? ($product['name'] . ' | WELDO'),
        'metaDescription' => $product['seo_description'] ?? $product['summary'],
        'activeNav' => 'products',
        'product' => $product,
        'productFaqs' => $siteData->getFaqs((int)$product['id']),
        'jsonLd' => $productSchema,
    ]));
});

$router->get('/pricing', static function () use ($view, $shared): void {
    $view->render('public/pricing', $shared([
        'pageTitle' => 'Annual Cloud Software Pricing (INR) | WELDO',
        'metaDescription' => 'Compare Starter, Professional, and Enterprise annual INR plans across all four official WELDO cloud software products.',
        'activeNav' => 'pricing',
    ]));
});

$router->get('/solutions', static function () use ($view, $shared): void {
    $view->render('public/solutions', $shared([
        'pageTitle' => 'Business Software Solutions | WELDO',
        'metaDescription' => 'Cloud solutions for billing, customer relationships, inventory & manufacturing, and workforce management.',
        'activeNav' => 'solutions',
    ]));
});

$router->get('/industries', static function () use ($view, $shared): void {
    $view->render('public/industries-index', $shared([
        'pageTitle' => 'Industry Solutions | WELDO',
        'metaDescription' => 'WELDO cloud software tailored for retail, manufacturing, distribution, wholesale, and service businesses.',
        'activeNav' => 'industries',
    ]));
});

$router->get('/industries/{slug}', static function (array $params) use ($view, $siteData, $shared): void {
    $industry = $siteData->getIndustryBySlug($params['slug'] ?? '');
    if (!$industry) {
        http_response_code(404);
        echo 'Industry page not found.';
        return;
    }

    $allProducts = $siteData->getProducts();
    $recommended = array_values(array_filter($allProducts, static function (array $p) use ($industry): bool {
        return in_array($p['slug'], $industry['recommended_slugs'] ?? [], true);
    }));

    $view->render('public/industry-detail', $shared([
        'pageTitle' => $industry['name'] . ' Software | WELDO',
        'metaDescription' => $industry['summary'],
        'activeNav' => 'industries',
        'industry' => $industry,
        'recommendedProducts' => $recommended,
    ]));
});

$router->get('/book-demo', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Book a Free Demo | WELDO',
        'metaDescription' => 'Schedule a guided cloud software demo with the WELDO team.',
        'activeNav' => 'contact',
        'crumbLabel' => 'Book a Free Demo',
        'heroEyebrow' => 'Personalized Product Walkthrough',
        'heroHeading' => 'Book Your Free WELDO Software Demo',
        'heroLead' => 'See how our cloud software fits your billing, CRM, inventory, or workforce workflow — and confirm exact package inclusions.',
        'formType' => 'demo',
        'formHeading' => 'Schedule Your Demo',
        'formSubheading' => 'Pick your preferred software product, date, and time slot.',
        'selectedProductId' => (string)($_GET['product'] ?? ''),
    ]));
});

$router->get('/contact-sales', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Contact Sales | WELDO',
        'metaDescription' => 'Speak with WELDO sales for pricing quotes, plan guidance, and 10% selected-product offer eligibility.',
        'activeNav' => 'contact',
        'crumbLabel' => 'Contact Sales',
        'heroEyebrow' => 'Commercial & Subscription Desk',
        'heroHeading' => 'Talk to WELDO Sales',
        'heroLead' => 'Confirm user limits, annual subscription terms, and eligible promotional discounts.',
        'formType' => 'sales',
        'formHeading' => 'Contact Our Sales Team',
    ]));
});

$router->get('/contact', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Contact WELDO',
        'metaDescription' => 'Get in touch with WELDO for product enquiries, partnerships, or general questions.',
        'activeNav' => 'company',
        'crumbLabel' => 'Contact',
        'heroEyebrow' => 'Get in Touch',
        'heroHeading' => 'Contact WELDO',
        'heroLead' => 'Have a question about our four official cloud software products or onboarding process? Reach out below.',
        'formType' => 'general',
        'formHeading' => 'General Enquiry',
    ]));
});

$router->get('/support', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Support Request | WELDO',
        'metaDescription' => 'Submit a support or onboarding assistance request to the WELDO team.',
        'activeNav' => 'resources',
        'crumbLabel' => 'Support',
        'heroEyebrow' => 'Customer & Onboarding Support',
        'heroHeading' => 'How Can We Help?',
        'heroLead' => 'Submit a support request below, or log in directly to panel.weldo.in if you are an existing customer.',
        'formType' => 'support',
        'formHeading' => 'Submit a Support Request',
    ]));
});

$router->get('/quote-generator', static function () use ($view, $shared): void {
    $view->render('public/quote-generator', $shared([
        'pageTitle' => 'Instant Commercial Quotation Generator | WELDO',
        'metaDescription' => 'Build and print a branded WELDO annual cloud software quotation with 50/50 payment breakdown.',
        'activeNav' => 'resources',
    ]));
});

$router->get('/roi-calculator', static function () use ($view, $shared): void {
    $view->render('public/roi-calculator', $shared([
        'pageTitle' => 'ROI & Daily Cost Calculator | WELDO Cloud Software',
        'metaDescription' => 'Calculate your daily software cost and illustrative time savings with WELDO annual cloud plans.',
        'activeNav' => 'resources',
    ]));
});

$router->get('/compare', static function () use ($view, $shared): void {
    $view->render('public/compare', $shared([
        'pageTitle' => 'Compare All 4 Official Software Products | WELDO',
        'metaDescription' => 'Side-by-side comparison of WELDO Billing & Account CRM, Business CRM, Inventory & Manufacturing ERP, and HRMS & Workforce Management.',
        'activeNav' => 'products',
    ]));
});

$router->get('/request-quote', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Request a Quote | WELDO',
        'metaDescription' => 'Request a tailored annual cloud software quote for WELDO products, user limits, and eligible promotional discounts.',
        'activeNav' => 'pricing',
        'crumbLabel' => 'Request a Quote',
        'heroEyebrow' => 'Commercial Proposal Desk',
        'heroHeading' => 'Request a Custom Software Quote',
        'heroLead' => 'Share your team size and preferred WELDO product. We will prepare a clear annual subscription quote with 50/50 payment milestones.',
        'formType' => 'quote',
        'formHeading' => 'Request a Quote',
    ]));
});

$router->get('/partnership', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Partner With WELDO | Business & Channel Partnerships',
        'metaDescription' => 'Explore reseller, implementation, and channel partnerships with WELDO.',
        'activeNav' => 'company',
        'crumbLabel' => 'Partnership Enquiry',
        'heroEyebrow' => 'Partner Ecosystem',
        'heroHeading' => 'Partner With WELDO',
        'heroLead' => 'Work with WELDO to bring practical 100% cloud-based billing, CRM, inventory ERP, and HRMS software to businesses in your network.',
        'formType' => 'partnership',
        'formHeading' => 'Partnership Enquiry',
    ]));
});

$router->get('/careers', static function () use ($view, $shared): void {
    $view->render('public/lead-page', $shared([
        'pageTitle' => 'Careers at WELDO',
        'metaDescription' => 'Submit a career enquiry to join the WELDO technology and business software team.',
        'activeNav' => 'company',
        'crumbLabel' => 'Careers',
        'heroEyebrow' => 'Join WELDO',
        'heroHeading' => 'Build Practical Business Software With Us',
        'heroLead' => 'Interested in engineering, product, or business software sales? Share your profile and areas of interest below.',
        'formType' => 'career',
        'formHeading' => 'Career Enquiry',
    ]));
});

$router->get('/our-approach', static function () use ($view, $shared): void {
    $view->render('public/about', $shared([
        'pageTitle' => 'Our Approach — Reliable Cloud Onboarding | WELDO',
        'metaDescription' => 'How WELDO delivers 100% cloud-based software with ~2-day guided onboarding and zero installation charges.',
        'activeNav' => 'company',
    ]));
});

$router->get('/guides', static function () use ($view, $siteData, $shared): void {
    $view->render('public/blog-index', $shared([
        'pageTitle' => 'Buying Guides & Resources | WELDO',
        'metaDescription' => 'Practical cloud software guides for choosing Starter, Professional, and Enterprise annual plans.',
        'activeNav' => 'resources',
        'posts' => $siteData->getBlogPosts(),
    ]));
});

$router->get('/about', static function () use ($view, $shared): void {
    $view->render('public/about', $shared([
        'pageTitle' => 'About WELDO — Smart Software. Better Business.',
        'metaDescription' => 'Learn about WELDO and our commitment to practical, 100% cloud-based business software.',
        'activeNav' => 'company',
    ]));
});

$router->get('/faqs', static function () use ($view, $siteData, $shared): void {
    $view->render('public/faqs', $shared([
        'pageTitle' => 'Frequently Asked Questions | WELDO',
        'metaDescription' => 'Answers on WELDO cloud software, annual INR plans, installation timeline, and 50/50 payment terms.',
        'activeNav' => 'resources',
        'faqs' => $siteData->getFaqs(),
    ]));
});

$router->get('/blog', static function () use ($view, $siteData, $shared): void {
    $view->render('public/blog-index', $shared([
        'pageTitle' => 'Blog & Guides | WELDO Resources',
        'metaDescription' => 'Guides and articles on cloud billing, business CRM, inventory ERP, and workforce management.',
        'activeNav' => 'resources',
        'posts' => $siteData->getBlogPosts(),
    ]));
});

$router->get('/blog/{slug}', static function (array $params) use ($view, $siteData, $shared): void {
    $post = $siteData->getBlogPostBySlug($params['slug'] ?? '');
    if (!$post) {
        http_response_code(404);
        echo 'Article not found.';
        return;
    }
    $articleSchema = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post['title'],
        'description' => $post['excerpt'] ?? '',
        'publisher' => ['@type' => 'Organization', 'name' => 'WELDO'],
    ], JSON_UNESCAPED_SLASHES);

    $view->render('public/blog-detail', $shared([
        'pageTitle' => $post['title'] . ' | WELDO Blog',
        'metaDescription' => $post['excerpt'] ?? '',
        'activeNav' => 'resources',
        'post' => $post,
        'jsonLd' => $articleSchema,
    ]));
});

$router->get('/legal/{slug}', static function (array $params) use ($view, $shared): void {
    $slug = $params['slug'] ?? '';
    $pages = [
        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'body' => "WELDO respects your privacy. Information submitted through our demo, pricing, sales, and support enquiry forms is used solely to respond to your business request and coordinate software onboarding.\n\nWe do not sell your contact details to third parties. For privacy requests, contact sales@weldo.in.",
        ],
        'terms-of-service' => [
            'title' => 'Terms of Service',
            'body' => "All WELDO software products are offered on an annual 100% cloud-based subscription basis in INR (₹).\n\nCommercial Terms:\n1. No separate installation charges.\n2. Estimated installation time is approximately two days, subject to confirmation and project requirements.\n3. Payment plan: 50% payment before installation and 50% after installation.\n4. Promotional offers (such as the 10% instant discount) apply to selected products only as configured by WELDO.",
        ],
    ];
    if (!isset($pages[$slug])) {
        http_response_code(404);
        echo 'Legal page not found.';
        return;
    }
    $view->render('public/legal', $shared([
        'pageTitle' => $pages[$slug]['title'] . ' | WELDO',
        'metaDescription' => $pages[$slug]['title'] . ' for WELDO.IN.',
        'legalTitle' => $pages[$slug]['title'],
        'legalBody' => $pages[$slug]['body'],
    ]));
});

// Lead Form Submission (CSRF-protected)
$router->post('/enquiry/submit', static function () use ($leadService, $notifier): void {
    $redirect = (string)($_POST['redirect_to'] ?? '/contact');
    if (!str_starts_with($redirect, '/')) {
        $redirect = '/contact';
    }

    if (!App\Core\Security::verifyCsrf($_POST['_weldo_csrf'] ?? null)) {
        $_SESSION['lead_flash'] = [
            'ok' => false,
            'errors' => ['Security token expired. Please reload the page and try again.'],
        ];
        header('Location: ' . $redirect);
        exit;
    }

    $result = $leadService->createLead($_POST);
    if (!empty($result['ok'])) {
        $notifier->notifyNewLead(array_merge($_POST, ['lead_code' => $result['lead_code'] ?? '']));
    }
    $_SESSION['lead_flash'] = $result;
    header('Location: ' . $redirect);
    exit;
});

// SEO: robots.txt & sitemap.xml
$router->get('/robots.txt', static function () use ($config): void {
    header('Content-Type: text/plain; charset=utf-8');
    $base = rtrim($config['app']['url'] ?? 'https://weldo.in', '/');
    echo "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: {$base}/sitemap.xml\n";
});

$router->get('/sitemap.xml', static function () use ($config, $siteData): void {
    header('Content-Type: application/xml; charset=utf-8');
    $base = rtrim($config['app']['url'] ?? 'https://weldo.in', '/');
    $urls = ['/', '/products', '/compare', '/pricing', '/quote-generator', '/roi-calculator', '/solutions', '/industries', '/about', '/our-approach', '/blog', '/guides', '/faqs', '/book-demo', '/request-quote', '/contact-sales', '/contact', '/support', '/partnership', '/careers'];
    foreach ($siteData->getProducts() as $p) {
        $urls[] = '/products/' . $p['slug'];
    }
    foreach ($siteData->getIndustries() as $ind) {
        $urls[] = '/industries/' . $ind['slug'];
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        echo '  <url><loc>' . htmlspecialchars($base . $u, ENT_XML1, 'UTF-8') . "</loc></url>\n";
    }
    echo '</urlset>';
});

// -------------------- USER LOGIN / SIGNUP / ACCOUNT --------------------

$router->get('/login', static function () use ($view, $shared, $userAuth): void {
    if ($userAuth->isAuthenticated()) {
        header('Location: /account');
        exit;
    }
    $err = $_SESSION['user_auth_error'] ?? null;
    unset($_SESSION['user_auth_error']);
    $view->render('public/login', $shared([
        'pageTitle' => 'Login — WELDO Account',
        'metaDescription' => 'Sign in to your WELDO account or test with demo credentials.',
        'error' => $err,
    ]));
});

$router->post('/login', static function () use ($userAuth): void {
    if (!App\Core\Security::verifyCsrf($_POST['_weldo_csrf'] ?? null)) {
        $_SESSION['user_auth_error'] = 'Security token expired. Please try again.';
        header('Location: /login');
        exit;
    }
    $res = $userAuth->login((string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''));
    if (empty($res['ok'])) {
        $_SESSION['user_auth_error'] = $res['error'] ?? 'Login failed.';
        header('Location: /login');
        exit;
    }
    header('Location: /account');
    exit;
});

$router->get('/signup', static function () use ($view, $shared, $userAuth): void {
    if ($userAuth->isAuthenticated()) {
        header('Location: /account');
        exit;
    }
    $err = $_SESSION['user_auth_error'] ?? null;
    unset($_SESSION['user_auth_error']);
    $view->render('public/signup', $shared([
        'pageTitle' => 'Sign Up — Create WELDO Account',
        'metaDescription' => 'Create a free WELDO account to track demos, pricing proposals, and software enquiries.',
        'error' => $err,
    ]));
});

$router->post('/signup', static function () use ($userAuth): void {
    if (!App\Core\Security::verifyCsrf($_POST['_weldo_csrf'] ?? null)) {
        $_SESSION['user_auth_error'] = 'Security token expired. Please try again.';
        header('Location: /signup');
        exit;
    }
    $res = $userAuth->register($_POST);
    if (empty($res['ok'])) {
        $_SESSION['user_auth_error'] = $res['error'] ?? 'Registration failed.';
        header('Location: /signup');
        exit;
    }
    header('Location: /account');
    exit;
});

$router->get('/account', static function () use ($view, $shared, $userAuth): void {
    if (!$userAuth->isAuthenticated()) {
        header('Location: /login');
        exit;
    }
    $user = $userAuth->currentUser();
    $view->render('public/account', $shared([
        'pageTitle' => 'My Account — WELDO',
        'metaDescription' => 'WELDO member account dashboard.',
        'portalUser' => $user,
        'userLeads' => $userAuth->getUserLeads((string)($user['email'] ?? '')),
    ]));
});

$router->post('/logout', static function () use ($userAuth): void {
    if (App\Core\Security::verifyCsrf($_POST['_weldo_csrf'] ?? null)) {
        $userAuth->logout();
    }
    header('Location: /login');
    exit;
});

// -------------------- ADMIN ROUTES (/admin) --------------------

$verifyAdminCsrf = static function (string $redirectBack): void {
    if (!App\Core\Security::verifyCsrf($_POST['_weldo_csrf'] ?? null)) {
        $_SESSION['admin_flash'] = ['error' => 'Invalid CSRF token. Please try again.'];
        header('Location: ' . $redirectBack);
        exit;
    }
};

$router->get('/admin/login', static function () use ($view, $adminAuth): void {
    if ($adminAuth->isAuthenticated()) {
        header('Location: /admin');
        exit;
    }
    $view->render('admin/login', ['error' => $_SESSION['login_error'] ?? null], null);
    unset($_SESSION['login_error']);
});

$router->post('/admin/login', static function () use ($adminAuth): void {
    if (!App\Core\Security::verifyCsrf($_POST['_weldo_csrf'] ?? null)) {
        $_SESSION['login_error'] = 'Security token expired. Please try again.';
        header('Location: /admin/login');
        exit;
    }
    $res = $adminAuth->attemptLogin((string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''));
    if (!$res['ok']) {
        $_SESSION['login_error'] = $res['error'] ?? 'Login failed.';
        header('Location: /admin/login');
        exit;
    }
    header('Location: /admin');
    exit;
});

$router->post('/admin/logout', static function () use ($adminAuth, $verifyAdminCsrf): void {
    $verifyAdminCsrf('/admin');
    $adminAuth->logout();
    header('Location: /admin/login');
    exit;
});

$router->get('/admin', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('dashboard.view');
    $view->render('admin/dashboard', [
        'pageTitle' => 'Dashboard — WELDO Admin',
        'pageHeading' => 'Executive Dashboard',
        'adminNav' => 'dashboard',
        'adminUser' => $user,
        'stats' => $adminData->getDashboardStats(),
    ], 'layouts/admin');
});

$router->get('/admin/leads', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('leads.manage');
    $filters = [
        'q' => (string)($_GET['q'] ?? ''),
        'status' => (string)($_GET['status'] ?? ''),
        'form_type' => (string)($_GET['form_type'] ?? ''),
    ];
    $view->render('admin/leads', [
        'pageTitle' => 'Leads & CRM Pipeline — WELDO Admin',
        'pageHeading' => 'Leads & CRM Pipeline',
        'adminNav' => 'leads',
        'adminUser' => $user,
        'filters' => $filters,
        'pipelineCounts' => $adminData->getPipelineCounts(),
        'leads' => $adminData->getLeads($filters),
    ], 'layouts/admin');
});

$router->get('/admin/leads/export', static function () use ($adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('leads.export');
    $leads = $adminData->getLeads();
    $adminAuth->logAudit((int)$user['id'], 'leads_exported', 'lead', null, 'Exported ' . count($leads) . ' leads to CSV');

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="weldo-leads-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Lead Code', 'Form Type', 'Full Name', 'Business', 'Phone', 'Email', 'Product', 'Plan Tier', 'Status', 'Duplicate', 'Created At']);
    foreach ($leads as $l) {
        fputcsv($out, [
            $l['lead_code'], $l['form_type'], $l['full_name'], $l['business_name'],
            $l['phone'], $l['email'], $l['product_name'] ?? '', $l['plan_tier'] ?? '',
            $l['status'], !empty($l['is_duplicate']) ? 'Yes' : 'No', $l['created_at'],
        ]);
    }
    fclose($out);
});

$router->get('/admin/leads/{id}', static function (array $params) use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('leads.manage');
    $lead = $adminData->getLeadById((int)($params['id'] ?? 0));
    if (!$lead) {
        http_response_code(404);
        echo 'Lead not found.';
        return;
    }
    $view->render('admin/lead-detail', [
        'pageTitle' => 'Lead ' . $lead['lead_code'] . ' — WELDO Admin',
        'pageHeading' => 'Manage Lead ' . $lead['lead_code'],
        'adminNav' => 'leads',
        'adminUser' => $user,
        'lead' => $lead,
        'adminUsers' => $adminData->getAdminUsers(),
    ], 'layouts/admin');
});

$router->post('/admin/leads/{id}/update', static function (array $params) use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('leads.manage');
    $id = (int)($params['id'] ?? 0);
    $verifyAdminCsrf('/admin/leads/' . $id);
    $adminData->updateLead($id, $_POST, (int)$user['id']);
    $adminAuth->logAudit((int)$user['id'], 'lead_updated', 'lead', (string)$id, 'Updated lead status/follow-up #' . $id);
    $_SESSION['admin_flash'] = ['message' => 'Lead updated successfully.'];
    header('Location: /admin/leads/' . $id);
    exit;
});

$router->get('/admin/pricing', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('pricing.manage');
    $view->render('admin/pricing', [
        'pageTitle' => 'Pricing & 10% Promo — WELDO Admin',
        'pageHeading' => 'Pricing Plans & Promotional Offer Manager',
        'adminNav' => 'pricing',
        'adminUser' => $user,
        'products' => $adminData->getAllProductsWithPlans(),
        'promotion' => $adminData->getPromotion(),
    ], 'layouts/admin');
});

$router->post('/admin/pricing/plan', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('pricing.manage');
    $verifyAdminCsrf('/admin/pricing');
    $planId = (int)($_POST['plan_id'] ?? 0);
    $adminData->updatePlan($planId, $_POST);
    $adminAuth->logAudit((int)$user['id'], 'pricing_updated', 'pricing_plan', (string)$planId, 'Updated plan #' . $planId);
    $_SESSION['admin_flash'] = ['message' => 'Annual plan updated successfully.'];
    header('Location: /admin/pricing');
    exit;
});

$router->post('/admin/pricing/comparison-row', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('pricing.manage');
    $verifyAdminCsrf('/admin/pricing');
    $rowId = (int)($_POST['row_id'] ?? 0);
    $adminData->updateComparisonRow($rowId, $_POST);
    $adminAuth->logAudit((int)$user['id'], 'comparison_updated', 'pricing_comparison_row', (string)$rowId, 'Updated comparison row #' . $rowId);
    $_SESSION['admin_flash'] = ['message' => 'Comparison specification saved.'];
    header('Location: /admin/pricing');
    exit;
});

$router->post('/admin/pricing/promotion', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('pricing.manage');
    $verifyAdminCsrf('/admin/pricing');
    $promoId = (int)($_POST['promotion_id'] ?? 1);
    $adminData->updatePromotion($promoId, $_POST);
    $adminAuth->logAudit((int)$user['id'], 'promotion_updated', 'promotion', (string)$promoId, 'Updated 10% selected-product promotional offer');
    $_SESSION['admin_flash'] = ['message' => 'Promotional offer updated successfully.'];
    header('Location: /admin/pricing');
    exit;
});

$router->get('/admin/products', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('products.manage');
    $view->render('admin/products', [
        'pageTitle' => 'Official Products — WELDO Admin',
        'pageHeading' => 'Official 4-Product Catalogue CMS',
        'adminNav' => 'products',
        'adminUser' => $user,
        'products' => $adminData->getAllProductsWithPlans(),
    ], 'layouts/admin');
});

$router->post('/admin/products/update', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('products.manage');
    $verifyAdminCsrf('/admin/products');
    $pid = (int)($_POST['product_id'] ?? 0);
    $adminData->updateProduct($pid, $_POST);
    $adminAuth->logAudit((int)$user['id'], 'product_updated', 'product', (string)$pid, 'Updated official product #' . $pid);
    $_SESSION['admin_flash'] = ['message' => 'Product content and SEO metadata updated.'];
    header('Location: /admin/products');
    exit;
});

$router->get('/admin/blog', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('blog.manage');
    $view->render('admin/blog', [
        'pageTitle' => 'Blog & Resources — WELDO Admin',
        'pageHeading' => 'Blog & Resource Publisher',
        'adminNav' => 'blog',
        'adminUser' => $user,
        'posts' => $adminData->getBlogPosts(),
    ], 'layouts/admin');
});

$router->post('/admin/blog/create', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('blog.manage');
    $verifyAdminCsrf('/admin/blog');
    $adminData->saveBlogPost($_POST);
    $adminAuth->logAudit((int)$user['id'], 'blog_created', 'blog_post', null, 'Published article: ' . (string)($_POST['title'] ?? ''));
    $_SESSION['admin_flash'] = ['message' => 'Blog article saved.'];
    header('Location: /admin/blog');
    exit;
});

$router->post('/admin/blog/toggle', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('blog.manage');
    $verifyAdminCsrf('/admin/blog');
    $pid = (int)($_POST['post_id'] ?? 0);
    $adminData->toggleBlogStatus($pid);
    $adminAuth->logAudit((int)$user['id'], 'blog_status_toggled', 'blog_post', (string)$pid, 'Toggled publish status for article #' . $pid);
    $_SESSION['admin_flash'] = ['message' => 'Article publication status updated.'];
    header('Location: /admin/blog');
    exit;
});

$router->post('/admin/blog/delete', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('blog.manage');
    $verifyAdminCsrf('/admin/blog');
    $pid = (int)($_POST['post_id'] ?? 0);
    $adminData->deleteBlogPost($pid);
    $adminAuth->logAudit((int)$user['id'], 'blog_deleted', 'blog_post', (string)$pid, 'Deleted article #' . $pid);
    $_SESSION['admin_flash'] = ['message' => 'Article removed.'];
    header('Location: /admin/blog');
    exit;
});

$router->get('/admin/users', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('users.manage');
    $view->render('admin/users', [
        'pageTitle' => 'Users & Roles — WELDO Admin',
        'pageHeading' => 'Admin Users & RBAC Roles',
        'adminNav' => 'users',
        'adminUser' => $user,
        'users' => $adminData->getAdminUsers(),
        'roles' => $adminData->getRoles(),
    ], 'layouts/admin');
});

$router->post('/admin/users/create', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('users.manage');
    $verifyAdminCsrf('/admin/users');
    $res = $adminData->createAdminUser($_POST);
    if (!empty($res['ok'])) {
        $adminAuth->logAudit((int)$user['id'], 'admin_user_created', 'admin_user', null, 'Created admin user: ' . (string)($_POST['email'] ?? ''));
        $_SESSION['admin_flash'] = ['message' => 'Admin user created successfully.'];
    } else {
        $_SESSION['admin_flash'] = ['error' => $res['error'] ?? 'Could not create user.'];
    }
    header('Location: /admin/users');
    exit;
});

$router->post('/admin/users/toggle', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('users.manage');
    $verifyAdminCsrf('/admin/users');
    $uid = (int)($_POST['user_id'] ?? 0);
    if ($adminData->toggleAdminUserActive($uid, (int)$user['id'])) {
        $adminAuth->logAudit((int)$user['id'], 'admin_user_toggled', 'admin_user', (string)$uid, 'Toggled active status for user #' . $uid);
        $_SESSION['admin_flash'] = ['message' => 'Admin user status updated.'];
    } else {
        $_SESSION['admin_flash'] = ['error' => 'Cannot disable your own active session.'];
    }
    header('Location: /admin/users');
    exit;
});

$router->get('/admin/settings', static function () use ($view, $adminAuth, $siteData): void {
    $user = $adminAuth->requireAuth('settings.manage');
    $view->render('admin/settings', [
        'pageTitle' => 'Website Settings — WELDO Admin',
        'pageHeading' => 'Website Configuration',
        'adminNav' => 'settings',
        'adminUser' => $user,
        'settings' => $siteData->getSettings(),
    ], 'layouts/admin');
});

$router->post('/admin/settings/save', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('settings.manage');
    $verifyAdminCsrf('/admin/settings');
    $allowed = ['company_email', 'support_email', 'company_phone', 'whatsapp_number', 'customer_login_url', 'site_tagline', 'company_address'];
    $pairs = [];
    foreach ($allowed as $k) {
        if (isset($_POST[$k])) {
            $pairs[$k] = (string)$_POST[$k];
        }
    }
    $adminData->saveSettings($pairs);
    $adminAuth->logAudit((int)$user['id'], 'settings_updated', 'website_settings', null, 'Updated website settings');
    $_SESSION['admin_flash'] = ['message' => 'Website settings saved.'];
    header('Location: /admin/settings');
    exit;
});

$router->get('/admin/members', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('leads.manage');
    $view->render('admin/members', [
        'pageTitle' => 'Registered Members — WELDO Admin',
        'pageHeading' => 'Registered Portal Members',
        'adminNav' => 'members',
        'adminUser' => $user,
        'members' => $adminData->getRegisteredMembers(),
    ], 'layouts/admin');
});

$router->get('/admin/members/export', static function () use ($adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('leads.export');
    $members = $adminData->getRegisteredMembers();
    $adminAuth->logAudit((int)$user['id'], 'members_exported', 'website_user', null, 'Exported ' . count($members) . ' portal members to CSV');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="weldo-members-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Full Name', 'Business Name', 'Email', 'Phone', 'Last Login', 'Created At']);
    foreach ($members as $m) {
        fputcsv($out, [$m['id'], $m['full_name'], $m['business_name'], $m['email'], $m['phone'], $m['last_login_at'], $m['created_at']]);
    }
    fclose($out);
});

$router->get('/admin/demos', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('leads.manage');
    $view->render('admin/demos', [
        'pageTitle' => 'Demo Requests — WELDO Admin',
        'pageHeading' => 'Demo Schedule & Confirmations',
        'adminNav' => 'demos',
        'adminUser' => $user,
        'demos' => $adminData->getDemoRequests(),
    ], 'layouts/admin');
});

$router->post('/admin/demos/update', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('leads.manage');
    $verifyAdminCsrf('/admin/demos');
    $demoId = (int)($_POST['demo_id'] ?? 0);
    $adminData->updateDemoRequest($demoId, $_POST);
    $adminAuth->logAudit((int)$user['id'], 'demo_updated', 'demo_request', (string)$demoId, 'Updated demo request #' . $demoId);
    $_SESSION['admin_flash'] = ['message' => 'Demo schedule updated.'];
    header('Location: /admin/demos');
    exit;
});

$router->get('/admin/faqs', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $view->render('admin/faqs', [
        'pageTitle' => 'FAQs CMS — WELDO Admin',
        'pageHeading' => 'FAQs Content Manager',
        'adminNav' => 'faqs',
        'adminUser' => $user,
        'faqs' => $adminData->getAllFaqs(),
    ], 'layouts/admin');
});

$router->post('/admin/faqs/create', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $verifyAdminCsrf('/admin/faqs');
    $adminData->createFaq($_POST);
    $adminAuth->logAudit((int)$user['id'], 'faq_created', 'faq', null, 'Added FAQ: ' . (string)($_POST['question'] ?? ''));
    $_SESSION['admin_flash'] = ['message' => 'FAQ published successfully.'];
    header('Location: /admin/faqs');
    exit;
});

$router->post('/admin/faqs/delete', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $verifyAdminCsrf('/admin/faqs');
    $faqId = (int)($_POST['faq_id'] ?? 0);
    $adminData->deleteFaq($faqId);
    $adminAuth->logAudit((int)$user['id'], 'faq_deleted', 'faq', (string)$faqId, 'Deleted FAQ #' . $faqId);
    $_SESSION['admin_flash'] = ['message' => 'FAQ removed.'];
    header('Location: /admin/faqs');
    exit;
});

$router->get('/admin/media', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $view->render('admin/media', [
        'pageTitle' => 'Media Library — WELDO Admin',
        'pageHeading' => 'Media Library',
        'adminNav' => 'media',
        'adminUser' => $user,
        'files' => $adminData->getMediaFiles(),
    ], 'layouts/admin');
});

$router->post('/admin/media/upload', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $verifyAdminCsrf('/admin/media');
    $res = $adminData->uploadMedia($_FILES['media_file'] ?? [], (string)($_POST['alt_text'] ?? ''), (int)$user['id']);
    if (!empty($res['ok'])) {
        $adminAuth->logAudit((int)$user['id'], 'media_uploaded', 'media', null, 'Uploaded ' . (string)$res['path']);
        $_SESSION['admin_flash'] = ['message' => 'Image uploaded: ' . (string)$res['path']];
    } else {
        $_SESSION['admin_flash'] = ['error' => $res['error'] ?? 'Upload failed.'];
    }
    header('Location: /admin/media');
    exit;
});

$router->get('/admin/testimonials', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $view->render('admin/testimonials', [
        'pageTitle' => 'Testimonials CMS — WELDO Admin',
        'pageHeading' => 'Verified Testimonials Manager',
        'adminNav' => 'testimonials',
        'adminUser' => $user,
        'products' => $adminData->getAllProductsWithPlans(),
        'testimonials' => $adminData->getTestimonials(),
    ], 'layouts/admin');
});

$router->post('/admin/testimonials/create', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $verifyAdminCsrf('/admin/testimonials');
    $adminData->createTestimonial($_POST);
    $adminAuth->logAudit((int)$user['id'], 'testimonial_created', 'testimonial', null, 'Added testimonial from ' . (string)($_POST['company_name'] ?? ''));
    $_SESSION['admin_flash'] = ['message' => 'Testimonial saved.'];
    header('Location: /admin/testimonials');
    exit;
});

$router->post('/admin/testimonials/delete', static function () use ($adminAuth, $adminData, $verifyAdminCsrf): void {
    $user = $adminAuth->requireAuth('cms.manage');
    $verifyAdminCsrf('/admin/testimonials');
    $tid = (int)($_POST['testimonial_id'] ?? 0);
    $adminData->deleteTestimonial($tid);
    $adminAuth->logAudit((int)$user['id'], 'testimonial_deleted', 'testimonial', (string)$tid, 'Deleted testimonial #' . $tid);
    $_SESSION['admin_flash'] = ['message' => 'Testimonial removed.'];
    header('Location: /admin/testimonials');
    exit;
});

$router->get('/admin/audit-logs', static function () use ($view, $adminAuth, $adminData): void {
    $user = $adminAuth->requireAuth('audit.view');
    $view->render('admin/audit-logs', [
        'pageTitle' => 'Audit Logs — WELDO Admin',
        'pageHeading' => 'Security & Activity Audit Logs',
        'adminNav' => 'audit',
        'adminUser' => $user,
        'logs' => $adminData->getAuditLogs(100),
    ], 'layouts/admin');
});

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
