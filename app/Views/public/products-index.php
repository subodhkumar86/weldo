<section class="hero" style="padding:52px 0 60px;">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><span>Official Software Catalogue</span></nav>
    <span class="hero-eyebrow">Official WELDO Software Catalogue &middot; 4 Cloud Products</span>
    <h1 style="max-width:760px;">Cloud Business Software Designed for Everyday Clarity</h1>
    <p class="hero-lead" style="margin-bottom:0;">Search, filter, and compare all four official WELDO annual cloud software products.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;margin-bottom:28px;">
      <input type="search" class="form-control" style="max-width:360px;" placeholder="Search products (Billing, CRM, Inventory, HRMS)..." data-product-search aria-label="Search official products">
      <div class="tabs-bar" style="margin:0;">
        <button type="button" class="tab-btn active" data-cat-filter="all">All Products (4)</button>
        <?php foreach ($products as $p): ?>
          <button type="button" class="tab-btn" data-cat-filter="<?= e($p['category']) ?>"><?= e($p['category']) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="grid-2" style="margin-bottom:56px;">
      <?php foreach ($products as $p): ?>
        <article class="bento-card" data-product-card data-category="<?= e($p['category']) ?>" data-search-text="<?= e($p['name'] . ' ' . $p['tagline'] . ' ' . $p['category'] . ' ' . $p['summary']) ?>">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
            <div style="display:flex;align-items:center;gap:12px;">
              <span class="icon-badge" style="background:<?= e($p['badge_bg']) ?>;"><?= product_icon($p['slug'], $p['accent']) ?></span>
              <span style="font-size:0.78rem;font-weight:700;padding:4px 10px;border-radius:999px;background:<?= e($p['badge_bg']) ?>;color:<?= e($p['accent']) ?>;"><?= e($p['category']) ?></span>
            </div>
            <span style="font-weight:800;font-size:0.9rem;color:var(--navy-900);">From <?= inr($p['plans'][0]['price']) ?>/yr</span>
          </div>
          <h2 style="margin:4px 0 6px;font-size:1.42rem;"><?= e($p['name']) ?></h2>
          <p style="margin:0 0 10px;font-weight:600;color:<?= e($p['accent']) ?>;"><?= e($p['tagline']) ?></p>
          <p style="margin:0 0 18px;color:var(--ink-500);flex:1;"><?= e($p['summary']) ?></p>
          <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <a href="/products/<?= e($p['slug']) ?>" class="btn btn-primary">Explore Product</a>
            <a href="/pricing#<?= e($p['slug']) ?>" class="btn btn-outline">View Pricing</a>
            <a href="/book-demo?product=<?= (int)$p['id'] ?>" class="btn btn-ghost">Book Demo</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="section-head">
      <span class="eyebrow">Side-by-Side Comparison</span>
      <h2>Compare Official WELDO Products at a Glance</h2>
    </div>
    <div class="table-wrap">
      <table class="compare-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Core Focus</th>
            <th>Starter (Annual)</th>
            <th>Professional (Annual)</th>
            <th>Enterprise (Annual)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><strong><?= e($p['name']) ?></strong></td>
              <td><?= e($p['tagline']) ?></td>
              <td><?= inr($p['plans'][0]['price']) ?>/yr</td>
              <td><?= inr($p['plans'][1]['price']) ?>/yr</td>
              <td><?= inr($p['plans'][2]['price']) ?>/yr</td>
              <td><a href="/products/<?= e($p['slug']) ?>" style="color:var(--weldo-blue-700);font-weight:600;">Details &rarr;</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
