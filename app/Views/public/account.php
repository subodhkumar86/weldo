<section class="hero-light" style="padding:48px 0 56px;">
  <div class="container" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
    <div>
      <div class="hero-pill"><span class="pulse-dot"></span><span>WELDO Member Portal</span></div>
      <h1 style="margin:0 0 6px;font-size:clamp(1.8rem,3.2vw,2.5rem);">Hello, <?= e($portalUser['full_name'] ?? 'Member') ?></h1>
      <p style="margin:0;color:var(--ink-500);">
        <?= e($portalUser['email'] ?? '') ?>
        <?= !empty($portalUser['business_name']) ? ' &middot; ' . e($portalUser['business_name']) : '' ?>
      </p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="<?= e($settings['customer_login_url'] ?? 'https://panel.weldo.in') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Open Live App (panel.weldo.in) &nearr;</a>
      <form method="POST" action="/logout">
        <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
        <button type="submit" class="btn btn-outline">Sign Out</button>
      </form>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3" style="margin-bottom:36px;">
      <div class="card">
        <span class="eyebrow">Explore Official Suite</span>
        <h3 style="margin:0 0 8px;">Compare Annual INR Plans</h3>
        <p style="margin:0 0 16px;font-size:0.9rem;color:var(--ink-500);flex:1;">Review all 4 official cloud software products with the interactive 50/50 payment estimator.</p>
        <a href="/pricing" class="btn btn-outline btn-sm" style="align-self:flex-start;">View Pricing &rarr;</a>
      </div>
      <div class="card">
        <span class="eyebrow">Guided Walkthrough</span>
        <h3 style="margin:0 0 8px;">Schedule a Product Demo</h3>
        <p style="margin:0 0 16px;font-size:0.9rem;color:var(--ink-500);flex:1;">Confirm exact package scope, ~2-day onboarding timeline, and 10% selected-product discount eligibility.</p>
        <a href="/book-demo" class="btn btn-primary btn-sm" style="align-self:flex-start;">Book Free Demo &rarr;</a>
      </div>
      <div class="card">
        <span class="eyebrow">Internal Team?</span>
        <h3 style="margin:0 0 8px;">Admin CMS &amp; Lead CRM</h3>
        <p style="margin:0 0 16px;font-size:0.9rem;color:var(--ink-500);flex:1;">Manage pricing, 10% promotional offers, leads pipeline, demos, blog, and website settings.</p>
        <a href="/admin/login" class="btn btn-secondary btn-sm" style="align-self:flex-start;">Open Admin Portal &rarr;</a>
      </div>
    </div>

    <div class="card">
      <h2 style="margin:0 0 14px;font-size:1.25rem;">Your Submitted Enquiries &amp; Demo Requests</h2>
      <div class="table-wrap" style="margin-top:0;">
        <table class="compare-table">
          <thead>
            <tr>
              <th>Reference ID</th>
              <th>Type</th>
              <th>Software Product</th>
              <th>Plan Tier</th>
              <th>Status</th>
              <th>Submitted</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($userLeads)): ?>
              <tr><td colspan="6" style="color:var(--ink-500);">No enquiries submitted under <?= e($portalUser['email'] ?? '') ?> yet. <a href="/book-demo" style="color:var(--blue-700);font-weight:600;">Book a Free Demo &rarr;</a></td></tr>
            <?php else: ?>
              <?php foreach ($userLeads as $l): ?>
                <tr>
                  <td><strong><?= e($l['lead_code']) ?></strong></td>
                  <td><?= e(ucfirst($l['form_type'])) ?></td>
                  <td><?= e($l['product_name'] ?? 'General') ?></td>
                  <td><?= e($l['plan_tier'] ? ucfirst($l['plan_tier']) : '—') ?></td>
                  <td><span class="tag-cms"><?= e(ucfirst(str_replace('_', ' ', $l['status']))) ?></span></td>
                  <td style="font-size:0.84rem;color:var(--ink-500);"><?= e($l['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
