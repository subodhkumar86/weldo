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
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:20px;">
      <a href="#enquiry-form-card" class="btn btn-primary">Request Subscription Proposal &rarr;</a>
      <button type="button" class="btn btn-outline" onclick="window.print()">Print / Save Pricing Sheet (PDF)</button>
    </div>
  </div>
</section>

<!-- Sticky Product Filter & Jump Bar -->
<div class="pricing-jumpbar">
  <div class="container jump-pills" role="tablist" aria-label="Filter pricing by official product">
    <button type="button" class="jump-pill active" data-pricing-filter="all" style="cursor:pointer;font-family:inherit;">All 4 Products</button>
    <?php foreach ($products as $p): ?>
      <button type="button" class="jump-pill" data-pricing-filter="<?= e($p['slug']) ?>" style="cursor:pointer;font-family:inherit;"><?= e($p['name']) ?></button>
    <?php endforeach; ?>
    <a href="#enquiry-form-card" class="jump-pill" style="background:var(--navy-900);color:#fff;border-color:var(--navy-900);margin-left:auto;">Enquire Now &darr;</a>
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
      <div class="promo-banner" style="margin-bottom:40px;">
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

    <!-- Interactive 50/50 Annual Subscription Estimator -->
    <?php
      $estPayload = [];
      foreach ($products as $p) {
          $tierMap = [];
          foreach ($p['plans'] as $pl) {
              $tierMap[$pl['tier']] = [
                  'name' => $pl['name'],
                  'price' => (float)$pl['price'],
                  'intended_for' => $pl['intended_for'],
              ];
          }
          $estPayload[] = [
              'id' => (int)$p['id'],
              'slug' => $p['slug'],
              'name' => $p['name'],
              'promo_eligible' => !empty($promotion) && in_array((int)$p['id'], $promoIds, true),
              'plans' => $tierMap,
          ];
      }
    ?>
    <div class="estimator-shell" data-plan-estimator data-catalog='<?= e(json_encode($estPayload, JSON_UNESCAPED_UNICODE)) ?>'>
      <div>
        <span class="eyebrow">Interactive 50/50 Payment Estimator</span>
        <h2 style="margin:0 0 6px;font-size:1.55rem;">Calculate Your Annual Plan &amp; Payment Milestones</h2>
        <p style="margin:0 0 18px;font-size:0.92rem;color:var(--ink-500);">Pick an official WELDO product and tier to preview your exact annual subscription and 50% before / 50% after installation breakdown.</p>

        <div style="margin-bottom:16px;">
          <strong style="font-size:0.82rem;color:var(--ink-900);text-transform:uppercase;letter-spacing:0.05em;">1. Select Official Software</strong>
          <div class="est-pill-group">
            <?php foreach ($products as $i => $p): ?>
              <button type="button" class="est-choice <?= $i === 0 ? 'active' : '' ?>" data-est-product="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></button>
            <?php endforeach; ?>
          </div>
        </div>

        <div>
          <strong style="font-size:0.82rem;color:var(--ink-900);text-transform:uppercase;letter-spacing:0.05em;">2. Select Subscription Tier</strong>
          <div class="est-pill-group">
            <button type="button" class="est-choice" data-est-tier="starter">Starter</button>
            <button type="button" class="est-choice active" data-est-tier="professional">Professional (Most Chosen)</button>
            <button type="button" class="est-choice" data-est-tier="enterprise">Enterprise</button>
          </div>
        </div>
      </div>

      <div class="est-summary-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
          <span style="font-size:0.76rem;color:#7DD3FC;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;" data-est-out-product>Billing &amp; Account CRM</span>
          <span class="pill-blue" data-est-out-tier>Professional</span>
        </div>
        <div style="font-family:var(--font-display);font-size:2.2rem;font-weight:800;color:#FFFFFF;margin:4px 0 12px;font-variant-numeric:tabular-nums;">
          <span data-est-out-annual>₹9,000</span> <span style="font-size:0.88rem;color:#94A3B8;font-weight:500;">/ year</span>
        </div>
        <div class="est-summary-row"><span>50% Before Installation</span><strong style="color:#FFFFFF;" data-est-out-half1>₹4,500</strong></div>
        <div class="est-summary-row"><span>50% After Installation</span><strong style="color:#FFFFFF;" data-est-out-half2>₹4,500</strong></div>
        <div class="est-summary-row"><span>Installation Charges</span><strong style="color:#34D399;">₹0 (No Separate Fee)</strong></div>
        <div class="est-summary-row"><span>Estimated Setup Time</span><strong style="color:#FFFFFF;">~2 Days</strong></div>
        <div style="margin:12px 0 16px;padding:9px 12px;border-radius:10px;background:rgba(56,189,248,0.12);border:1px solid rgba(56,189,248,0.25);font-size:0.8rem;color:#BAE6FD;" data-est-out-promo>
          Selected Product: Eligible for 10% instant discount (confirm with sales).
        </div>
        <a href="#enquiry-form-card" class="btn btn-primary" style="width:100%;" data-est-apply>Proceed With This Plan &rarr;</a>
      </div>
    </div>

    <!-- 4 Distinct Product Pricing Sections -->
    <?php foreach ($products as $product): ?>
      <?php $isPromoEligible = !empty($promotion) && in_array((int)$product['id'], $promoIds, true); ?>
      <div id="<?= e($product['slug']) ?>" data-pricing-section="<?= e($product['slug']) ?>" style="margin-bottom:76px;scroll-margin-top:148px;">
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
              <?php $halfPrice = (float)$plan['price'] / 2; ?>
              <div class="split-pay-pill">
                <span>50/50 Plan:</span>
                <span><?= inr($halfPrice) ?> before &middot; <?= inr($halfPrice) ?> after</span>
              </div>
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

        <details class="compare-accordion">
          <summary>
            <span>Compare <?= e($product['name']) ?> Plans (Starter vs. Professional vs. Enterprise)</span>
            <span style="color:var(--blue-700);font-size:0.84rem;">View Table &#9662;</span>
          </summary>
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
        </details>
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
