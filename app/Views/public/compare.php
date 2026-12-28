<?php
$promoIds = $promotion['applicable_product_ids'] ?? [];
?>
<section class="hero-light" style="padding:52px 0 58px;">
  <div class="container">
    <nav class="breadcrumbs" style="color:var(--ink-500);"><a href="/" style="color:var(--ink-700);">Home</a><span>/</span><span>Compare All 4 Products</span></nav>
    <div class="hero-pill"><span class="pulse-dot"></span><span>Side-by-Side Official Catalogue Comparison</span></div>
    <h1 style="max-width:820px;font-size:clamp(2rem,3.6vw,3.05rem);">Compare All Four <span class="text-gradient">Official WELDO Products</span></h1>
    <p class="hero-sub" style="margin-bottom:0;">Review positioning, Starter / Professional / Enterprise annual INR pricing, 50/50 payment splits, and selected-product 10% offer eligibility side by side.</p>
  </div>
</section>

<section class="section" style="padding-top:36px;">
  <div class="container">
    <div class="table-wrap" style="margin-top:0;">
      <table class="compare-table" aria-label="Compare all 4 official WELDO software products">
        <thead>
          <tr>
            <th style="min-width:190px;">Comparison Attribute</th>
            <?php foreach ($products as $p): ?>
              <th style="min-width:210px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                  <span class="icon-badge" style="width:32px;height:32px;border-radius:8px;background:<?= e($p['badge_bg']) ?>;"><?= product_icon($p['slug'], $p['accent']) ?></span>
                  <span><?= e($p['name']) ?></span>
                </div>
              </th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Official Positioning</strong></td>
            <?php foreach ($products as $p): ?><td><?= e($p['tagline']) ?></td><?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Starter Plan (Annual)</strong></td>
            <?php foreach ($products as $p): ?>
              <td>
                <strong style="font-size:1.05rem;color:var(--navy-900);"><?= inr($p['plans'][0]['price']) ?>/yr</strong>
                <div style="font-size:0.78rem;color:var(--ink-500);">~₹<?= (int)round($p['plans'][0]['price'] / 365) ?>/day</div>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Professional Plan (Annual)</strong></td>
            <?php foreach ($products as $p): ?>
              <td>
                <strong style="font-size:1.05rem;color:var(--blue-700);"><?= inr($p['plans'][1]['price']) ?>/yr</strong>
                <div style="font-size:0.78rem;color:var(--ink-500);">~₹<?= (int)round($p['plans'][1]['price'] / 365) ?>/day</div>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Enterprise Plan (Annual)</strong></td>
            <?php foreach ($products as $p): ?>
              <td>
                <strong style="font-size:1.05rem;color:var(--navy-900);"><?= inr($p['plans'][2]['price']) ?>/yr</strong>
                <div style="font-size:0.78rem;color:var(--ink-500);">~₹<?= (int)round($p['plans'][2]['price'] / 365) ?>/day</div>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Deployment &amp; Setup Fee</strong></td>
            <?php foreach ($products as $p): ?><td>100% Cloud &middot; ₹0 Installation Fee</td><?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Payment Plan</strong></td>
            <?php foreach ($products as $p): ?><td>50% Before / 50% After (~2-Day Setup)</td><?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>10% Instant Discount Offer</strong></td>
            <?php foreach ($products as $p): ?>
              <?php $elig = !empty($promotion) && in_array((int)$p['id'], $promoIds, true); ?>
              <td>
                <?php if ($elig): ?>
                  <span style="background:#DBEAFE;color:#1E40AF;font-weight:700;font-size:0.78rem;padding:4px 10px;border-radius:999px;">Selected Product Eligible</span>
                <?php else: ?>
                  <span class="tag-cms">Standard Pricing</span>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td><strong>Next Step</strong></td>
            <?php foreach ($products as $p): ?>
              <td>
                <div style="display:grid;gap:6px;">
                  <a href="/products/<?= e($p['slug']) ?>" class="btn btn-primary btn-sm">Explore Product</a>
                  <a href="/book-demo?product=<?= (int)$p['id'] ?>" class="btn btn-outline btn-sm">Book Demo</a>
                </div>
              </td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
