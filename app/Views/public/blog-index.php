<section class="hero" style="padding:52px 0 60px;">
  <div class="container">
    <nav class="breadcrumbs"><a href="/">Home</a><span>/</span><span>Resources &amp; Blog</span></nav>
    <span class="hero-eyebrow">Resources &amp; Guides</span>
    <h1>Insights for Smarter Business Operations</h1>
    <p class="hero-lead" style="margin-bottom:0;">Practical guides on cloud billing, CRM coordination, inventory &amp; manufacturing visibility, and workforce management.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <?php foreach ($posts as $post): ?>
        <article class="card">
          <span style="font-size:0.78rem;font-weight:700;color:var(--weldo-blue-700);margin-bottom:8px;"><?= e($post['category_name'] ?? 'Guide') ?></span>
          <h2 style="margin:0 0 10px;font-size:1.2rem;color:var(--weldo-navy-900);"><?= e($post['title']) ?></h2>
          <p style="margin:0 0 18px;font-size:0.92rem;color:var(--text-secondary);flex:1;"><?= e($post['excerpt'] ?? '') ?></p>
          <a href="/blog/<?= e($post['slug']) ?>" style="font-weight:600;color:var(--weldo-blue-700);font-size:0.9rem;">Read Article &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
