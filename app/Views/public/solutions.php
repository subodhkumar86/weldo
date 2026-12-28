<section class="hero-light" style="padding:56px 0 64px;">
  <div class="container">
    <nav class="breadcrumbs" style="color:var(--ink-500);"><a href="/" style="color:var(--ink-700);">Home</a><span>/</span><span>Solutions</span></nav>
    <div class="hero-pill"><span class="pulse-dot"></span><span>Business Outcome Solutions &middot; 100% Cloud-Based</span></div>
    <h1 style="max-width:820px;font-size:clamp(2.1rem,3.8vw,3.15rem);">Focused Software Solutions Mapped to <span class="text-gradient">Core Business Outcomes</span></h1>
    <p class="hero-sub" style="max-width:740px;margin-bottom:0;">
      Whether you want cleaner billing, stronger customer relationships, tighter inventory &amp; manufacturing visibility, or organized workforce management, WELDO offers a dedicated annual cloud product for each operational pillar.
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php
      $bySlug = [];
      foreach ($products as $p) {
          $bySlug[$p['slug']] = $p;
      }
    ?>
    <div class="grid-2" style="margin-bottom:52px;">
      <?php foreach ($solutions as $sol): ?>
        <?php $prod = $bySlug[$sol['product_slug']] ?? null; ?>
        <?php if (!$prod) continue; ?>
        <article class="bento-card">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
            <span class="icon-badge" style="background:<?= e($prod['badge_bg']) ?>;"><?= product_icon($prod['slug'], $prod['accent']) ?></span>
            <span style="font-size:0.84rem;font-weight:700;color:var(--navy-900);">Powered by <?= e($prod['name']) ?></span>
          </div>
          <h2 style="margin:0 0 8px;font-size:1.42rem;"><?= e($sol['name']) ?></h2>
          <p style="margin:0 0 8px;font-weight:600;color:<?= e($prod['accent']) ?>;"><?= e($sol['headline']) ?></p>
          <p style="margin:0 0 18px;color:var(--ink-500);font-size:0.93rem;flex:1;"><?= e($sol['summary']) ?></p>
          <div class="split-pay-pill" style="margin-bottom:18px;">
            <span>Annual Cloud Plans: <?= inr($prod['plans'][0]['price']) ?> – <?= inr($prod['plans'][2]['price']) ?>/yr</span>
            <span>50/50 Payment</span>
          </div>
          <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <a href="/products/<?= e($prod['slug']) ?>" class="btn btn-primary">Explore <?= e($prod['name']) ?> &rarr;</a>
            <a href="/pricing#<?= e($prod['slug']) ?>" class="btn btn-outline">View Plans</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="promo-banner">
      <div>
        <span class="promo-badge">Need Help Deciding?</span>
        <h3 style="margin:0 0 6px;font-size:1.4rem;color:#fff;">Not sure which WELDO solution to start with?</h3>
        <p style="margin:0;color:#DBEAFE;">Book a free 15-minute walkthrough and our team will map the right product and annual tier to your workflow.</p>
      </div>
      <a href="/book-demo" class="btn btn-outline btn-lg" style="background:#fff;color:#091326;border:0;">Book Free Demo &rarr;</a>
    </div>
  </div>
</section>
