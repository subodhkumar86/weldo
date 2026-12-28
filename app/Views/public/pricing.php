<?php
$promoIds = $promotion['applicable_product_ids'] ?? [];
?>
<section class="hero-light" style="padding:52px 0 56px;">
  <div class="container">
    <nav class="breadcrumbs" style="color:var(--ink-500);" aria-label="Breadcrumb"><a href="/" style="color:var(--ink-700);">Home</a><span>/</span><span>Annual Pricing</span></nav>
    <div class="hero-pill"><span class="pulse-dot"></span><span>Official Annual Cloud Subscriptions &middot; INR (₹)</span></div>
    <h1 style="max-width:820px;font-size:clamp(2.1rem,3.8vw,3.15rem);">Transparent Annual Pricing for All Four <span class="text-gradient">WELDO Cloud Products</span></h1>
    <p class="hero-sub" style="max-width:740px;margin-bottom:0;">
      100% cloud-based software with zero separate installation charges, approximately 2-day onboarding (subject to confirmation), and a flexible 50% before / 50% after installation payment plan.
    </p>
  </div>
</section>

<!-- Sticky Product Jump Bar -->
<div class="pricing-jumpbar">
  <div class="container jump-pills">
    <span style="font-size:0.78rem;font-weight:700;color:var(--ink-500);text-transform:uppercase;letter-spacing:0.06em;margin-right:6px;white-space:nowrap;">Jump to Product:</span>
    <?php foreach ($products as $p): ?>
      <a href="#<?= e($p['slug']) ?>" class="jump-pill"><?= e($p['name']) ?></a>
    <?php endforeach; ?>
    <a href="#enquiry-form-card" class="jump-pill" style="background:var(--navy-900);color:#fff;border-color:var(--navy-900);margin-left:auto;">Subscription Enquiry &darr;</a>
  </div>
</div>

<section class="section" style="padding-top:44px;">
  <div class="container">
    <!-- Commercial Terms Strip -->
    <div class="grid-4" style="margin-bottom:32px;">
      <?php foreach ($commercialTerms as $idx => $term): ?>
        <div class="card" style="padding:20px;">
          <span class="workflow-step-num" style="margin-bottom:10px;">0<?= $idx + 1 ?></span>
          <strong style="color:var(--ink-900);font-size:0.96rem;margin-bottom:5px;"><?= e($term['title']) ?></strong>
          <span style="font-size:0.85rem;color:var(--ink-500);"><?= e($term['detail']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Editable 10% Selected-Product Promotional Banner -->
    <?php if (!empty($promotion)): ?>
      <div class="promo-banner" style="margin-bottom:56px;">
        <div>
          <span class="promo-badge"><?= e($promotion['badge']) ?></span>
          <h2 style="margin:0 0 6px;font-size:1.4rem;color:#fff;"><?= e($promotion['title']) ?></h2>
          <p style="margin:0;color:#DBEAFE;font-size:0.95rem;max-width:720px;"><?= e($promotion['description']) ?></p>
          <?php if (!empty($promotion['terms_note'])): ?>
            <p style="margin:6px 0 0;color:#93C5FD;font-size:0.82rem;"><?= e($promotion['terms_note']) ?></p>
          <?php endif; ?>
        </div>
        <a href="#enquiry-form-card" class="btn btn-outline btn-lg" style="background:#fff;color:#091326;border:0;">Confirm Product Eligibility</a>
      </div>
    <?php endif; ?>

    <!-- 4 Distinct Product Pricing Sections -->
    <?php foreach ($products as $product): ?>
      <?php $isPromoEligible = !empty($promotion) && in_array((int)$product['id'], $promoIds, true); ?>
      <div id="<?= e($product['slug']) ?>" style="margin-bottom:76px;scroll-margin-top:148px;">
        <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:26px;padding-bottom:18px;border-bottom:1px solid var(--border-light);">
          <div style="display:flex;align-items:flex-start;gap:16px;">
            <span class="icon-badge" style="width:52px;height:52px;background:<?= e($product['badge_bg']) ?>;"><?= product_icon($product['slug'], $product['accent']) ?></span>
            <div>
              <span class="eyebrow" style="color:<?= e($product['accent']) ?>;margin-bottom:4px;"><?= e($product['category']) ?></span>
              <h2 style="margin:0 0 6px;font-size:1.95rem;"><?= e($product['name']) ?></h2>
              <p style="margin:0;color:var(--ink-500);font-size:0.98rem;max-width:720px;"><strong style="color:var(--ink-900);"><?= e($product['tagline']) ?></strong> — <?= e($product['summary']) ?></p>
            </div>
          </div>
          <?php if ($isPromoEligible): ?>
            <span style="background:#DBEAFE;color:#1E40AF;font-weight:700;font-size:0.82rem;padding:8px 15px;border-radius:999px;border:1px solid #93C5FD;">
              Selected Product: <?= (int)$promotion['discount_percent'] ?>% Instant Discount Eligible
            </span>
          <?php endif; ?>
        </div>

        <div class="grid-3">
          <?php foreach ($product['plans'] as $plan): ?>
            <div class="card <?= !empty($plan['highlighted']) ? 'card-highlighted' : '' ?>">
              <div style="display:flex;justify-content:space-between;align-items:center;">
                <h3 style="margin:0;font-size:1.22rem;"><?= e($plan['name']) ?></h3>
                <?php if (!empty($plan['highlighted'])): ?>
                  <span style="font-size:0.74rem;font-weight:800;background:#1D4ED8;color:#FFFFFF;padding:4px 11px;border-radius:999px;letter-spacing:0.03em;">MOST CHOSEN</span>
                <?php endif; ?>
              </div>
              <div class="price-figure"><?= inr($plan['price']) ?> <span>/ year</span></div>
              <p style="margin:8px 0 18px;font-size:0.91rem;color:var(--ink-500);flex:1;"><?= e($plan['intended_for']) ?></p>
              <div style="font-size:0.83rem;color:var(--ink-700);padding:11px 13px;background:var(--bg-subtle);border:1px solid var(--border-light);border-radius:10px;margin-bottom:18px;">
                <strong>User Limit:</strong> <?= e(trim(str_replace(['(CMS editable)', '(CMS Editable)', ' / CMS Editable'], '', $plan['user_limit']))) ?>
              </div>
              <div style="display:grid;gap:8px;">
                <a href="#enquiry-form-card" class="btn <?= !empty($plan['highlighted']) ? 'btn-primary' : 'btn-secondary' ?>" data-prefill-product="<?= (int)$product['id'] ?>" data-prefill-tier="<?= e($plan['tier']) ?>" data-prefill-type="subscription">
                  Subscription Enquiry
                </a>
                <a href="#enquiry-form-card" class="btn btn-outline" data-prefill-product="<?= (int)$product['id'] ?>" data-prefill-tier="<?= e($plan['tier']) ?>" data-prefill-type="demo">
                  Request Demo
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="table-wrap">
          <table class="compare-table" aria-label="<?= e($product['name']) ?> Plan Comparison">
            <thead>
              <tr>
                <th>Specification / Commercial Term</th>
                <th>Starter (<?= inr($product['plans'][0]['price']) ?>/yr)</th>
                <th>Professional (<?= inr($product['plans'][1]['price']) ?>/yr)</th>
                <th>Enterprise (<?= inr($product['plans'][2]['price']) ?>/yr)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($product['comparison_rows'] ?? [] as $row): ?>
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
      </div>
    <?php endforeach; ?>

    <!-- Subscription & Demo Enquiry Form -->
    <div id="enquiry" style="max-width:860px;margin:0 auto;">
      <?php
        $formType = 'subscription';
        $formHeading = 'Subscription & Pricing Enquiry';
        $formSubheading = 'Select your preferred WELDO product and plan tier. Our team will confirm exact user limits, module inclusions, and applicable promotional eligibility.';
        require BASE_PATH . '/app/Views/partials/lead-form.php';
      ?>
    </div>
  </div>
</section>
