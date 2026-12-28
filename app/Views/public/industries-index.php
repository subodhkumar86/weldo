<section class="hero" style="padding:52px 0 60px;">
  <div class="container">
    <nav class="breadcrumbs"><a href="/">Home</a><span>/</span><span>Industries</span></nav>
    <span class="hero-eyebrow">Industry Solutions</span>
    <h1>Cloud Business Software Mapped to Your Industry</h1>
    <p class="hero-lead" style="margin-bottom:0;">See how WELDO's four official software solutions support retail, manufacturing, distribution, and service organizations.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2">
      <?php foreach ($industries as $ind): ?>
        <article class="card">
          <h2 style="margin:0 0 8px;font-size:1.35rem;color:var(--weldo-navy-900);"><?= e($ind['name']) ?></h2>
          <p style="margin:0 0 10px;font-weight:600;color:var(--weldo-blue-700);"><?= e($ind['headline']) ?></p>
          <p style="margin:0 0 18px;color:var(--text-secondary);flex:1;"><?= e($ind['summary']) ?></p>
          <a href="/industries/<?= e($ind['slug']) ?>" class="btn btn-primary" style="align-self:flex-start;">Explore Industry Solution</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
