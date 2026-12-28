<?php
$promoIds = $promotion['applicable_product_ids'] ?? [];
$isPromoEligible = !empty($promotion) && in_array((int)$product['id'], $promoIds, true);
?>
<section class="hero" style="padding:56px 0 68px;">
  <div class="container hero-grid">
    <div>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span>/</span><a href="/products">Products</a><span>/</span><span><?= e($product['name']) ?></span>
      </nav>
      <span class="hero-eyebrow"><?= e($product['category']) ?> &middot; 100% Cloud-Based</span>
      <h1><?= e($product['name']) ?></h1>
      <p style="font-size:1.2rem;font-weight:600;color:#7DD3FC;margin:0 0 12px;"><?= e($product['tagline']) ?></p>
      <p class="hero-lead"><?= e($product['description']) ?></p>
      <div class="hero-ctas">
        <a href="#product-demo" class="btn btn-primary btn-lg">Book a Free Demo</a>
        <a href="#product-plans" class="btn btn-outline btn-lg" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.3);">View Annual Plans</a>
      </div>
      <?php if ($isPromoEligible): ?>
        <div style="display:inline-block;background:rgba(56,189,248,0.16);border:1px solid #38BDF8;color:#E0F2FE;padding:8px 14px;border-radius:10px;font-size:0.86rem;">
          <strong><?= e($promotion['badge']) ?>:</strong> Eligible selected product — confirm details with sales.
        </div>
      <?php endif; ?>
    </div>

    <div class="app-window">
      <div class="app-chrome">
        <div class="chrome-dots"><span></span><span></span><span></span></div>
        <span class="app-url-pill"><?= e($product['ui_preview']['header'] ?? $product['name']) ?></span>
        <span style="color:#34D399;font-weight:700;">&bull; 100% Cloud</span>
      </div>
      <div style="padding:20px;display:grid;gap:12px;">
        <div class="mock-kpi-row">
          <?php foreach ($product['plans'] as $pl): ?>
            <div class="mock-kpi">
              <small><?= e($pl['name']) ?></small>
              <strong><?= inr($pl['price']) ?><span style="font-size:0.66rem;color:#94A3B8;">/yr</span></strong>
              <span class="tag-up">Annual Cloud</span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="mock-rows">
          <?php foreach ($product['ui_preview']['metrics'] ?? [] as $m): ?>
            <div class="mock-row">
              <span><strong><?= e($m) ?></strong></span>
              <span class="pill-green">Included</span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="dashboard-bar-row" style="margin-top:2px;">
          <span>50% before / 50% after installation &middot; ~2-day setup</span>
          <span style="color:#7DD3FC;font-weight:700;white-space:nowrap;">No Setup Fee</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Business Problems -->
<section class="section section-muted">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Challenges Solved</span>
      <h2>Business Problems <?= e($product['name']) ?> Addresses</h2>
    </div>
    <div class="grid-3">
      <?php foreach ($product['problems'] ?? [] as $prob): ?>
        <div class="card"><p style="margin:0;color:var(--text-secondary);"><?= e($prob) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Core Capabilities -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Core Capabilities</span>
      <h2>Designed for Reliable Day-to-Day Operations</h2>
    </div>
    <div class="grid-2">
      <?php foreach ($product['capabilities'] ?? [] as $cap): ?>
        <div class="card">
          <h3 style="margin:0 0 8px;font-size:1.12rem;color:var(--weldo-navy-900);"><?= e($cap['title']) ?></h3>
          <p style="margin:0;color:var(--text-secondary);"><?= e($cap['detail']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Operational Workflow & User Roles -->
<section class="section section-muted">
  <div class="container">
    <div class="grid-2">
      <div class="card">
        <span class="eyebrow">Operational Workflow</span>
        <h3 style="margin:0 0 16px;font-size:1.3rem;">How <?= e($product['name']) ?> Operates</h3>
        <ol style="margin:0;padding-left:20px;display:grid;gap:10px;color:var(--text-secondary);">
          <?php foreach ($product['workflow'] ?? [] as $step): ?>
            <li><strong><?= e($step) ?></strong></li>
          <?php endforeach; ?>
        </ol>
      </div>
      <div class="card">
        <span class="eyebrow">Intended Users &amp; Business Value</span>
        <h3 style="margin:0 0 12px;font-size:1.3rem;">Who Uses This Solution</h3>
        <ul style="margin:0 0 18px;padding-left:18px;display:grid;gap:6px;color:var(--text-secondary);">
          <?php foreach ($product['user_roles'] ?? [] as $role): ?>
            <li><?= e($role) ?></li>
          <?php endforeach; ?>
        </ul>
        <h4 style="margin:0 0 8px;font-size:1rem;color:var(--weldo-navy-900);">Practical Business Benefits</h4>
        <ul style="margin:0;padding-left:18px;display:grid;gap:6px;color:var(--text-secondary);">
          <?php foreach ($product['benefits'] ?? [] as $ben): ?>
            <li><?= e($ben) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Annual Pricing Plans & Comparison -->
<section id="product-plans" class="section">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Annual Cloud Pricing (INR)</span>
      <h2><?= e($product['name']) ?> Plans</h2>
      <p>100% cloud-based annual subscriptions &middot; No installation charges &middot; 50% before / 50% after installation.</p>
    </div>

    <div class="grid-3">
      <?php foreach ($product['plans'] as $plan): ?>
        <div class="card <?= !empty($plan['highlighted']) ? 'card-highlighted' : '' ?>">
          <h3 style="margin:0;font-size:1.2rem;"><?= e($plan['name']) ?></h3>
          <div class="price-figure"><?= inr($plan['price']) ?> <span>/ year</span></div>
          <?php $halfPrice = (float)$plan['price'] / 2; ?>
          <div class="split-pay-pill">
            <span>50/50 Plan:</span>
            <span><?= inr($halfPrice) ?> before &middot; <?= inr($halfPrice) ?> after</span>
          </div>
          <p style="margin:8px 0 14px;color:var(--text-secondary);font-size:0.92rem;flex:1;"><?= e($plan['intended_for']) ?></p>
          <div style="font-size:0.84rem;background:var(--surface-1);padding:10px 12px;border-radius:8px;margin-bottom:16px;color:var(--text-muted);">
            <strong>User Limit:</strong> <?= e(str_replace(['(CMS editable)', '(CMS Editable)', ' / CMS Editable'], '', $plan['user_limit'])) ?>
          </div>
          <a href="#product-demo" class="btn <?= !empty($plan['highlighted']) ? 'btn-primary' : 'btn-secondary' ?>" data-prefill-product="<?= (int)$product['id'] ?>" data-prefill-tier="<?= e($plan['tier']) ?>" data-prefill-type="subscription">
            Enquire for <?= e($plan['name']) ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($product['comparison_rows'])): ?>
      <div class="table-wrap">
        <table class="compare-table">
          <thead>
            <tr>
              <th>Specification</th>
              <th>Starter</th>
              <th>Professional</th>
              <th>Enterprise</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($product['comparison_rows'] as $row): ?>
              <tr>
                <td><strong><?= e($row['feature_label']) ?></strong></td>
                <td><?= !empty($row['is_verified']) ? e($row['starter_value']) : '<span class="tag-cms">' . e(trim(str_replace([' / CMS Editable', '(CMS Editable)'], '', $row['starter_value']))) . '</span>' ?></td>
                <td><?= !empty($row['is_verified']) ? e($row['professional_value']) : '<span class="tag-cms">' . e(trim(str_replace([' / CMS Editable', '(CMS Editable)'], '', $row['professional_value']))) . '</span>' ?></td>
                <td><?= !empty($row['is_verified']) ? e($row['enterprise_value']) : '<span class="tag-cms">' . e(trim(str_replace([' / CMS Editable', '(CMS Editable)'], '', $row['enterprise_value']))) . '</span>' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <!-- I. Optional Add-ons & Integrations -->
    <div class="card" style="margin-top:28px;background:var(--bg-subtle);">
      <span class="eyebrow">Optional Add-Ons &amp; Integrations</span>
      <h3 style="margin:0 0 8px;font-size:1.2rem;">Need Additional Users or Third-Party Integrations?</h3>
      <p style="margin:0;color:var(--ink-500);font-size:0.93rem;">
        Additional user packages, WhatsApp Business API integrations, and third-party connectors may carry separate charges based on your business scope. Confirm exact add-on options with our team during your demo.
      </p>
    </div>
  </div>
</section>

<!-- J. Product FAQs -->
<?php if (!empty($productFaqs)): ?>
<section class="section section-muted">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Questions &amp; Answers</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
      <?php foreach ($productFaqs as $idx => $faq): ?>
        <div class="faq-item <?= $idx === 0 ? 'open' : '' ?>">
          <button type="button" class="faq-q" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
            <span><?= e($faq['question']) ?></span>
            <span style="color:var(--blue-700);font-size:1.2rem;">+</span>
          </button>
          <div class="faq-a"><?= e($faq['answer']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- K. Related Official Products -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Explore the Official WELDO Suite</span>
      <h2>Related Cloud Software Products</h2>
    </div>
    <div class="grid-3">
      <?php foreach ($products as $rel): ?>
        <?php if ($rel['slug'] === $product['slug']) continue; ?>
        <article class="card">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
            <span class="icon-badge" style="width:38px;height:38px;background:<?= e($rel['badge_bg']) ?>;"><?= product_icon($rel['slug'], $rel['accent']) ?></span>
            <span style="font-size:0.8rem;font-weight:700;color:var(--ink-500);">From <?= inr($rel['plans'][0]['price']) ?>/yr</span>
          </div>
          <h3 style="margin:0 0 6px;font-size:1.15rem;"><?= e($rel['name']) ?></h3>
          <p style="margin:0 0 16px;font-size:0.89rem;color:var(--ink-500);flex:1;"><?= e($rel['tagline']) ?></p>
          <a href="/products/<?= e($rel['slug']) ?>" class="btn btn-outline btn-sm" style="align-self:flex-start;">Explore Product &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Embedded Demo Request Form -->
<section id="product-demo" class="section section-muted">
  <div class="container" style="max-width:860px;">
    <?php
      $formType = 'demo';
      $formHeading = 'Book a Free Demo for ' . $product['name'];
      $formSubheading = 'Confirm package specifications, user limits, ~2-day onboarding schedule, and applicable offers with our team.';
      $selectedProductId = (string)$product['id'];
      require BASE_PATH . '/app/Views/partials/lead-form.php';
    ?>
  </div>
</section>
