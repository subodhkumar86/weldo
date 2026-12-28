<?php
$promoIds = $promotion['applicable_product_ids'] ?? [];
$quoteId = 'WLD-QT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
$qPayload = [];
foreach ($products as $p) {
    $tierMap = [];
    foreach ($p['plans'] as $pl) {
        $tierMap[$pl['tier']] = (float)$pl['price'];
    }
    $qPayload[] = [
        'id' => (int)$p['id'],
        'slug' => $p['slug'],
        'name' => $p['name'],
        'tagline' => $p['tagline'],
        'promo_eligible' => !empty($promotion) && in_array((int)$p['id'], $promoIds, true),
        'prices' => $tierMap,
    ];
}
?>
<section class="hero-light" style="padding:48px 0 54px;">
  <div class="container">
    <nav class="breadcrumbs" style="color:var(--ink-500);"><a href="/" style="color:var(--ink-700);">Home</a><span>/</span><span>Instant Quotation Generator</span></nav>
    <div class="hero-pill"><span class="pulse-dot"></span><span>Instant Commercial Proposal &middot; Multi-Product Support</span></div>
    <h1 style="max-width:820px;font-size:clamp(2rem,3.6vw,3rem);">Generate Your Branded <span class="text-gradient">WELDO Quotation (PDF)</span></h1>
    <p class="hero-sub" style="margin-bottom:0;">Select one or more official WELDO cloud products and your preferred tier to build an instant annual proposal with exact 50/50 payment milestones.</p>
  </div>
</section>

<section class="section" style="padding-top:40px;">
  <div class="container lead-split-grid" data-quote-builder data-products='<?= e(json_encode($qPayload, JSON_UNESCAPED_UNICODE)) ?>'>
    <!-- Left Controls -->
    <div class="card">
      <span class="eyebrow">Configure Your Proposal</span>
      <h2 style="margin:0 0 16px;font-size:1.35rem;">1. Your Business Details</h2>
      <div class="form-grid" style="margin-bottom:22px;">
        <div class="form-group">
          <label for="q_company">Company / Business Name</label>
          <input id="q_company" type="text" class="form-control" placeholder="e.g., Sharma Manufacturing Pvt. Ltd." data-q-company>
        </div>
        <div class="form-group">
          <label for="q_person">Prepared For (Contact Name)</label>
          <input id="q_person" type="text" class="form-control" placeholder="e.g., Rajesh Sharma" data-q-person>
        </div>
      </div>

      <h2 style="margin:0 0 10px;font-size:1.35rem;">2. Select Official WELDO Software (1 or More)</h2>
      <div style="display:grid;gap:10px;margin-bottom:22px;">
        <?php foreach ($products as $idx => $p): ?>
          <label style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border:1px solid var(--border-light);border-radius:12px;cursor:pointer;background:var(--bg-subtle);">
            <span style="display:flex;align-items:center;gap:10px;">
              <input type="checkbox" value="<?= (int)$p['id'] ?>" data-q-prod <?= $idx === 0 ? 'checked' : '' ?>>
              <strong style="font-size:0.93rem;"><?= e($p['name']) ?></strong>
            </span>
            <span style="font-size:0.82rem;color:var(--ink-500);">From <?= inr($p['plans'][0]['price']) ?>/yr</span>
          </label>
        <?php endforeach; ?>
      </div>

      <h2 style="margin:0 0 10px;font-size:1.35rem;">3. Select Annual Subscription Tier</h2>
      <div class="est-pill-group">
        <button type="button" class="est-choice" data-q-tier="starter">Starter</button>
        <button type="button" class="est-choice active" data-q-tier="professional">Professional</button>
        <button type="button" class="est-choice" data-q-tier="enterprise">Enterprise</button>
      </div>

      <div style="margin-top:24px;display:flex;flex-wrap:wrap;gap:10px;">
        <button type="button" class="btn btn-primary btn-lg" onclick="window.print()">Print / Save Quotation as PDF</button>
        <a href="/request-quote" class="btn btn-outline btn-lg">Send to Sales Team &rarr;</a>
      </div>
    </div>

    <!-- Right Live Branded Quotation Sheet -->
    <div class="quote-sheet">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding-bottom:16px;border-bottom:2px solid var(--navy-900);margin-bottom:18px;">
        <div>
          <img src="/assets/img/weldo-logo.svg" alt="WELDO" height="32" style="margin-bottom:6px;">
          <div style="font-size:0.78rem;color:var(--ink-500);">Smart Software. Better Business. &middot; https://weldo.in</div>
        </div>
        <div style="text-align:right;font-size:0.8rem;">
          <strong style="display:block;color:var(--navy-900);font-size:0.92rem;">COMMERCIAL QUOTATION</strong>
          <span style="color:var(--ink-500);">Ref: <?= e($quoteId) ?></span><br>
          <span style="color:var(--ink-500);">Date: <?= date('d M Y') ?></span>
        </div>
      </div>

      <div style="background:var(--bg-subtle);border-radius:10px;padding:12px 14px;margin-bottom:18px;font-size:0.86rem;">
        <strong>Prepared For:</strong> <span data-q-out-company>Your Business Name</span>
        <span data-q-out-person style="color:var(--ink-500);"></span><br>
        <strong>Selected Tier:</strong> <span data-q-out-tier style="color:var(--blue-700);font-weight:700;">Professional</span> &middot; <strong>Model:</strong> 100% Cloud-Based Annual Subscription
      </div>

      <div class="table-wrap" style="margin-top:0;margin-bottom:18px;">
        <table class="compare-table" style="font-size:0.86rem;">
          <thead><tr><th>Official Software Product</th><th style="text-align:right;">Annual Price (INR)</th></tr></thead>
          <tbody data-q-out-rows>
            <tr><td>Billing &amp; Account CRM</td><td style="text-align:right;">₹9,000/yr</td></tr>
          </tbody>
        </table>
      </div>

      <div style="display:grid;gap:8px;font-size:0.9rem;padding:14px;background:#F8FAFF;border:1px solid #BFDBFE;border-radius:12px;margin-bottom:16px;">
        <div style="display:flex;justify-content:space-between;"><span>Total Annual Subscription</span><strong style="font-size:1.15rem;color:var(--navy-900);" data-q-out-total>₹9,000 / year</strong></div>
        <div style="display:flex;justify-content:space-between;color:var(--ink-700);"><span>50% Payable Before Installation</span><strong data-q-out-h1>₹4,500</strong></div>
        <div style="display:flex;justify-content:space-between;color:var(--ink-700);"><span>50% Payable After Installation</span><strong data-q-out-h2>₹4,500</strong></div>
        <div style="display:flex;justify-content:space-between;color:#065F46;"><span>Installation Charges</span><strong>₹0 (No Separate Charges)</strong></div>
      </div>

      <div style="font-size:0.78rem;color:var(--ink-500);line-height:1.55;">
        <strong>Commercial Terms:</strong> 100% Cloud-Based System &middot; Estimated installation time ~2 days (subject to confirmation and project requirements) &middot; 10% instant discount applies on selected products only and is confirmed by WELDO sales.
      </div>
    </div>
  </div>
</section>
