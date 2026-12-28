<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'WELDO — Smart Software. Better Business.') ?></title>
  <meta name="description" content="<?= e($metaDescription ?? 'WELDO cloud business software solutions.') ?>">
  <link rel="canonical" href="<?= e(($config['app']['url'] ?? 'https://weldo.in') . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/')) ?>">
  <meta property="og:title" content="<?= e($pageTitle ?? 'WELDO') ?>">
  <meta property="og:description" content="<?= e($metaDescription ?? '') ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="WELDO">
  <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/design-system.css">
  <?php if (!empty($jsonLd)): ?>
    <script type="application/ld+json"><?= $jsonLd ?></script>
  <?php endif; ?>
</head>
<body>
  <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>
  <div class="top-ribbon">
    <span><strong>100% Cloud-Based Software</strong> &middot; No Installation Charges &middot; 50% Before / 50% After Payment</span>
    <?php if (!empty($promotion)): ?>
      <a href="/pricing"><?= e($promotion['badge']) ?> on Selected Products &rarr;</a>
    <?php endif; ?>
  </div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="/" class="brand-link" aria-label="WELDO Home">
        <img src="/assets/img/weldo-logo.svg" alt="WELDO" height="34">
      </a>

      <nav aria-label="Primary Navigation">
        <ul class="nav-links">
          <li class="nav-item">
            <a href="/" class="nav-trigger <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">Home</a>
          </li>

          <li class="nav-item">
            <a href="/products" class="nav-trigger <?= ($activeNav ?? '') === 'products' ? 'active' : '' ?>">Products &#9662;</a>
            <div class="mega-menu" role="menu">
              <div class="mega-grid">
                <?php foreach ($products as $p): ?>
                  <a href="/products/<?= e($p['slug']) ?>" class="mega-link">
                    <span class="icon-badge" style="width:38px;height:38px;border-radius:10px;background:<?= e($p['badge_bg']) ?>;"><?= product_icon($p['slug'], $p['accent']) ?></span>
                    <span>
                      <strong><?= e($p['name']) ?></strong>
                      <span><?= e($p['tagline']) ?> &middot; From <?= inr($p['plans'][0]['price']) ?>/yr</span>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>
              <div class="mega-footer">
                <span style="color:var(--ink-500);">Official 4-Product Annual Cloud Catalogue</span>
                <a href="/compare" style="color:var(--blue-700);font-weight:700;">Compare All 4 Products &rarr;</a>
              </div>
            </div>
          </li>

          <li class="nav-item">
            <a href="/solutions" class="nav-trigger <?= ($activeNav ?? '') === 'solutions' ? 'active' : '' ?>">Solutions &#9662;</a>
            <div class="mega-menu" role="menu">
              <div class="mega-grid">
                <?php foreach ($solutions as $sol): ?>
                  <a href="/products/<?= e($sol['product_slug']) ?>" class="mega-link">
                    <span>
                      <strong><?= e($sol['name']) ?></strong>
                      <span><?= e($sol['summary']) ?></span>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </li>

          <li class="nav-item">
            <a href="/industries" class="nav-trigger <?= ($activeNav ?? '') === 'industries' ? 'active' : '' ?>">Industries &#9662;</a>
            <div class="mega-menu" role="menu">
              <div class="mega-grid">
                <?php foreach ($industries as $ind): ?>
                  <a href="/industries/<?= e($ind['slug']) ?>" class="mega-link">
                    <span>
                      <strong><?= e($ind['name']) ?></strong>
                      <span><?= e($ind['headline']) ?></span>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </li>

          <li class="nav-item">
            <a href="/pricing" class="nav-trigger <?= ($activeNav ?? '') === 'pricing' ? 'active' : '' ?>">Pricing</a>
          </li>

          <li class="nav-item">
            <a href="/blog" class="nav-trigger <?= ($activeNav ?? '') === 'resources' ? 'active' : '' ?>">Resources &#9662;</a>
            <div class="mega-menu mega-sm" role="menu">
              <a href="/quote-generator" class="mega-link"><span><strong>Instant Quote Generator</strong><span>Build &amp; download a PDF proposal</span></span></a>
              <a href="/roi-calculator" class="mega-link"><span><strong>ROI &amp; Daily Cost Calculator</strong><span>See daily cost (~₹14/day) &amp; time saved</span></span></a>
              <a href="/compare" class="mega-link"><span><strong>Side-by-Side Comparison</strong><span>Compare all 4 official products</span></span></a>
              <a href="/blog" class="mega-link"><span><strong>Blog &amp; Articles</strong><span>Cloud billing, CRM, ERP &amp; HR insights</span></span></a>
              <a href="/faqs" class="mega-link"><span><strong>FAQs</strong><span>Pricing, cloud setup &amp; onboarding answers</span></span></a>
              <a href="/support" class="mega-link"><span><strong>Support</strong><span>Submit a support or onboarding request</span></span></a>
            </div>
          </li>

          <li class="nav-item">
            <a href="/about" class="nav-trigger <?= ($activeNav ?? '') === 'company' ? 'active' : '' ?>">Company &#9662;</a>
            <div class="mega-menu mega-sm" role="menu">
              <a href="/about" class="mega-link"><span><strong>About WELDO</strong><span>Smart Software. Better Business.</span></span></a>
              <a href="/our-approach" class="mega-link"><span><strong>Our Approach</strong><span>How we deliver reliable cloud onboarding</span></span></a>
              <a href="/partnership" class="mega-link"><span><strong>Partner With Us</strong><span>Reseller &amp; business partnership enquiries</span></span></a>
              <a href="/careers" class="mega-link"><span><strong>Careers</strong><span>Explore opportunities with WELDO</span></span></a>
              <a href="/contact" class="mega-link"><span><strong>Contact Us</strong><span>General &amp; sales enquiries</span></span></a>
            </div>
          </li>
        </ul>
      </nav>

      <div class="header-actions">
        <button type="button" class="cmd-trigger btn-ghost" data-cmd-open aria-label="Quick search (Ctrl+K)">
          <span>Search</span><kbd>Ctrl K</kbd>
        </button>
        <?php if (!empty($_SESSION['weldo_user']['id'])): ?>
          <a href="/account" class="btn btn-outline">My Account</a>
        <?php else: ?>
          <a href="/login" class="btn btn-ghost">Login</a>
          <a href="/signup" class="btn btn-outline">Sign Up</a>
        <?php endif; ?>
        <a href="/book-demo" class="btn btn-primary">Book a Demo</a>
        <button type="button" class="mobile-menu-btn" data-mobile-toggle aria-expanded="false" aria-label="Toggle navigation">Menu</button>
      </div>
    </div>

    <div class="mobile-drawer" data-mobile-drawer>
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/products">Official Products (4)</a></li>
        <li><a href="/solutions">Solutions</a></li>
        <li><a href="/industries">Industries</a></li>
        <li><a href="/pricing">Annual Pricing</a></li>
        <li><a href="/blog">Resources &amp; Blog</a></li>
        <li><a href="/about">About WELDO</a></li>
        <li><a href="/contact">Contact</a></li>
        <?php if (!empty($_SESSION['weldo_user']['id'])): ?>
          <li><a href="/account">My Account (<?= e($_SESSION['weldo_user']['full_name'] ?? 'Member') ?>)</a></li>
        <?php else: ?>
          <li><a href="/login">Login (Demo Credentials Inside)</a></li>
          <li><a href="/signup">Create Account (Sign Up)</a></li>
        <?php endif; ?>
        <li><a href="<?= e($settings['customer_login_url'] ?? 'https://panel.weldo.in') ?>" target="_blank" rel="noopener noreferrer">Customer App (panel.weldo.in) &nearr;</a></li>
      </ul>
    </div>
  </header>

  <main>
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <img src="/assets/img/weldo-logo-white.svg" alt="WELDO" height="34" style="margin-bottom:12px;">
          <p style="margin:0 0 16px;font-size:0.9rem;max-width:320px;color:#94A3B8;">
            Smart Software. Better Business. Integrated 100% cloud-based software solutions simplifying billing, customer relationships, inventory, manufacturing, and workforce management.
          </p>
          <div style="font-size:0.84rem;color:#94A3B8;line-height:1.7;">
            Email: <?= e($settings['company_email'] ?? 'sales@weldo.in') ?><br>
            Phone: <?= e($settings['company_phone'] ?? '+91 00000 00000') ?>
          </div>
        </div>
        <div>
          <h4>Official Products</h4>
          <ul>
            <?php foreach ($products as $p): ?>
              <li><a href="/products/<?= e($p['slug']) ?>"><?= e($p['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h4>Industries</h4>
          <ul>
            <?php foreach ($industries as $ind): ?>
              <li><a href="/industries/<?= e($ind['slug']) ?>"><?= e($ind['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h4>Resources</h4>
          <ul>
            <li><a href="/pricing">Annual Pricing</a></li>
            <li><a href="/blog">Blog &amp; Guides</a></li>
            <li><a href="/faqs">FAQs</a></li>
            <li><a href="/support">Support Request</a></li>
          </ul>
        </div>
        <div>
          <h4>Company &amp; Portal</h4>
          <ul>
            <li><a href="/about">About WELDO</a></li>
            <li><a href="/our-approach">Our Approach</a></li>
            <li><a href="/request-quote">Request a Quote</a></li>
            <li><a href="/partnership">Partnership Enquiry</a></li>
            <li><a href="/careers">Careers</a></li>
            <li><a href="<?= e($settings['customer_login_url'] ?? 'https://panel.weldo.in') ?>" target="_blank" rel="noopener noreferrer">Customer Login &nearr;</a></li>
            <li><a href="/legal/privacy-policy">Privacy Policy</a></li>
            <li><a href="/legal/terms-of-service">Terms of Service</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> WELDO (weldo.in). All rights reserved.</span>
        <span>100% Cloud-Based Software &middot; Annual Subscriptions in INR (₹) &middot; No Separate Installation Charges</span>
      </div>
    </div>
  </footer>

  <?php require BASE_PATH . '/app/Views/partials/demo-modal.php'; ?>
  <?php require BASE_PATH . '/app/Views/partials/smart-widgets.php'; ?>

  <script src="/assets/js/site.js" defer></script>
</body>
</html>
