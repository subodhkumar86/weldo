<section class="hero" style="padding:52px 0 62px;">
  <div class="container">
    <nav class="breadcrumbs"><a href="/">Home</a><span>/</span><a href="/industries">Industries</a><span>/</span><span><?= e($industry['name']) ?></span></nav>
    <span class="hero-eyebrow">Industry Solution</span>
    <h1 style="max-width:780px;"><?= e($industry['headline']) ?></h1>
    <p class="hero-lead"><?= e($industry['summary']) ?></p>
    <a href="/book-demo" class="btn btn-primary btn-lg">Book an Industry Demo</a>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="grid-2">
      <div class="card">
        <span class="eyebrow">Industry Challenges</span>
        <h2 style="margin:0 0 14px;font-size:1.35rem;">Common Operational Bottlenecks</h2>
        <ul style="margin:0;padding-left:18px;display:grid;gap:10px;color:var(--text-secondary);">
          <?php foreach ($industry['challenges'] as $ch): ?>
            <li><?= e($ch) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="card">
        <span class="eyebrow">Recommended Workflow &amp; Benefits</span>
        <h2 style="margin:0 0 14px;font-size:1.35rem;">Operational Flow</h2>
        <ol style="margin:0 0 18px;padding-left:20px;display:grid;gap:8px;color:var(--text-secondary);">
          <?php foreach ($industry['workflow'] as $wf): ?>
            <li><strong><?= e($wf) ?></strong></li>
          <?php endforeach; ?>
        </ol>
        <ul style="margin:0;padding-left:18px;display:grid;gap:6px;color:var(--text-secondary);">
          <?php foreach ($industry['benefits'] as $b): ?>
            <li><?= e($b) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Recommended Official Software</span>
      <h2>WELDO Products for <?= e($industry['name']) ?></h2>
    </div>
    <div class="grid-3">
      <?php foreach ($recommendedProducts as $p): ?>
        <article class="card">
          <h3 style="margin:0 0 6px;font-size:1.2rem;"><?= e($p['name']) ?></h3>
          <p style="margin:0 0 8px;font-weight:600;color:<?= e($p['accent']) ?>;font-size:0.9rem;"><?= e($p['tagline']) ?></p>
          <p style="margin:0 0 16px;color:var(--text-secondary);font-size:0.9rem;flex:1;"><?= e($p['summary']) ?></p>
          <a href="/products/<?= e($p['slug']) ?>" class="btn btn-outline">View Product &amp; Plans</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
