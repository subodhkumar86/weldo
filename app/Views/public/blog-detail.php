<section class="hero" style="padding:52px 0 60px;">
  <div class="container" style="max-width:860px;">
    <nav class="breadcrumbs"><a href="/">Home</a><span>/</span><a href="/blog">Blog</a><span>/</span><span><?= e($post['title']) ?></span></nav>
    <span class="hero-eyebrow"><?= e($post['category_name'] ?? 'Guide') ?></span>
    <h1 style="font-size:clamp(1.8rem,3.4vw,2.6rem);"><?= e($post['title']) ?></h1>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:820px;">
    <article class="card" style="padding:36px;">
      <div style="font-size:1.04rem;color:var(--text-primary);line-height:1.8;white-space:pre-line;"><?= e($post['content']) ?></div>
      <div style="margin-top:28px;padding-top:20px;border-top:1px solid var(--border-subtle);display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <a href="/blog" class="btn btn-outline">&larr; Back to Resources</a>
        <a href="/book-demo" class="btn btn-primary">Book a Free Demo</a>
      </div>
    </article>
  </div>
</section>
