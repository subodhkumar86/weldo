<?php
$roiPayload = [];
foreach ($products as $p) {
    $roiPayload[] = [
        'id' => (int)$p['id'],
        'slug' => $p['slug'],
        'name' => $p['name'],
        'starter' => (float)$p['plans'][0]['price'],
        'professional' => (float)$p['plans'][1]['price'],
        'enterprise' => (float)$p['plans'][2]['price'],
    ];
}
?>
<section class="hero-light" style="padding:52px 0 58px;">
  <div class="container">
    <nav class="breadcrumbs" style="color:var(--ink-500);"><a href="/" style="color:var(--ink-700);">Home</a><span>/</span><span>ROI &amp; Daily Cost Calculator</span></nav>
    <div class="hero-pill"><span class="pulse-dot"></span><span>Interactive Value &amp; Daily Cost Estimator</span></div>
    <h1 style="max-width:820px;font-size:clamp(2rem,3.6vw,3.05rem);">See How Affordable <span class="text-gradient">100% Cloud Software</span> Is Per Day</h1>
    <p class="hero-sub" style="margin-bottom:0;">Adjust your team size and weekly manual spreadsheet hours to see illustrative time savings alongside WELDO's exact official annual INR pricing broken down per day.</p>
  </div>
</section>

<section class="section" style="padding-top:40px;">
  <div class="container lead-split-grid" data-roi-calc data-roi-products='<?= e(json_encode($roiPayload, JSON_UNESCAPED_UNICODE)) ?>'>
    <div class="card" style="gap:20px;">
      <div>
        <span class="eyebrow">Adjust Your Inputs</span>
        <h2 style="margin:0 0 6px;font-size:1.35rem;">Your Current Manual Workflow</h2>
      </div>

      <div class="form-group">
        <label for="roi_product">Official WELDO Software</label>
        <select id="roi_product" class="form-control" data-roi-product>
          <?php foreach ($products as $p): ?>
            <option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> (From <?= inr($p['plans'][0]['price']) ?>/yr)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label style="display:flex;justify-content:space-between;">
          <span>Team Members Handling Operations</span>
          <strong style="color:var(--blue-700);" data-roi-team-val>5 members</strong>
        </label>
        <input type="range" min="1" max="50" value="5" data-roi-team style="width:100%;accent-color:#1D4ED8;">
      </div>

      <div class="form-group">
        <label style="display:flex;justify-content:space-between;">
          <span>Weekly Hours on Manual Sheets / Registers</span>
          <strong style="color:var(--blue-700);" data-roi-hours-val>12 hrs/week</strong>
        </label>
        <input type="range" min="2" max="40" value="12" data-roi-hours style="width:100%;accent-color:#1D4ED8;">
      </div>

      <div class="form-group">
        <label>Annual Subscription Tier</label>
        <div class="est-pill-group">
          <button type="button" class="est-choice" data-roi-tier="starter">Starter</button>
          <button type="button" class="est-choice active" data-roi-tier="professional">Professional</button>
          <button type="button" class="est-choice" data-roi-tier="enterprise">Enterprise</button>
        </div>
      </div>

      <p style="margin:0;font-size:0.78rem;color:var(--ink-500);">
        * Time-saved estimates are illustrative based on reducing repetitive manual data entry by ~45% when moving to centralized cloud software. Annual subscription prices are exact official WELDO INR rates.
      </p>
    </div>

    <div class="est-summary-box" style="padding:28px;">
      <span style="font-size:0.74rem;color:#7DD3FC;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;" data-roi-out-name>Billing &amp; Account CRM</span>
      <div style="font-family:var(--font-display);font-size:2.4rem;font-weight:800;color:#FFFFFF;margin:6px 0 4px;font-variant-numeric:tabular-nums;">
        <span data-roi-out-daily>₹25</span> <span style="font-size:0.95rem;color:#94A3B8;font-weight:500;">/ day approx.</span>
      </div>
      <div style="font-size:0.86rem;color:#BAE6FD;margin-bottom:18px;">
        Official Annual Plan: <strong style="color:#fff;" data-roi-out-annual>₹9,000 / year</strong> (50% before / 50% after)
      </div>

      <div class="est-summary-row"><span>Illustrative Hours Saved / Month</span><strong style="color:#34D399;" data-roi-out-mo-hrs>23 hrs / mo</strong></div>
      <div class="est-summary-row"><span>Illustrative Hours Saved / Year</span><strong style="color:#34D399;" data-roi-out-yr-hrs>281 hrs / yr</strong></div>
      <div class="est-summary-row"><span>Installation Charges</span><strong style="color:#34D399;">₹0 (No Setup Fee)</strong></div>
      <div class="est-summary-row"><span>Estimated Cloud Setup</span><strong style="color:#FFFFFF;">~2 Days</strong></div>

      <div style="display:grid;gap:10px;margin-top:20px;">
        <a href="/quote-generator" class="btn btn-primary" style="width:100%;">Generate Branded PDF Quote &rarr;</a>
        <a href="/book-demo" class="btn btn-outline" style="width:100%;background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.28);">Book Free Demo</a>
      </div>
    </div>
  </div>
</section>
