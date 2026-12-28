<section class="hero" style="padding:52px 0 60px;">
  <div class="container">
    <nav class="breadcrumbs"><a href="/">Home</a><span>/</span><span><?= e($crumbLabel ?? 'Enquiry') ?></span></nav>
    <span class="hero-eyebrow"><?= e($heroEyebrow ?? 'WELDO Customer Acquisition') ?></span>
    <h1><?= e($heroHeading ?? 'Connect with the WELDO Team') ?></h1>
    <p class="hero-lead" style="margin-bottom:0;"><?= e($heroLead ?? 'Share your requirements and our team will respond promptly.') ?></p>
  </div>
</section>

<section class="section">
  <div class="container lead-split-grid">
    <div>
      <?php require BASE_PATH . '/app/Views/partials/lead-form.php'; ?>
    </div>
    <aside style="display:grid;gap:16px;">
      <div class="card">
        <h3 style="margin:0 0 10px;font-size:1.1rem;">Commercial Highlights</h3>
        <ul style="margin:0;padding-left:18px;display:grid;gap:8px;font-size:0.9rem;color:var(--text-secondary);">
          <li><strong>100% Cloud-Based</strong> annual subscriptions</li>
          <li><strong>No Separate Installation Charges</strong></li>
          <li><strong>~2-Day Installation</strong> (subject to confirmation)</li>
          <li><strong>50% Before / 50% After</strong> installation payment plan</li>
          <li><strong>10% Instant Discount</strong> on selected products only</li>
        </ul>
      </div>
      <div class="card">
        <h3 style="margin:0 0 8px;font-size:1.1rem;">Direct Contact</h3>
        <p style="margin:0;font-size:0.9rem;color:var(--text-secondary);">
          <strong>Sales:</strong> <?= e($settings['company_email'] ?? 'sales@weldo.in') ?><br>
          <strong>Support:</strong> <?= e($settings['support_email'] ?? 'support@weldo.in') ?><br>
          <strong>Phone:</strong> <?= e($settings['company_phone'] ?? '+91 00000 00000') ?>
        </p>
        <a href="<?= e($settings['customer_login_url'] ?? 'https://panel.weldo.in') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="margin-top:14px;align-self:flex-start;">
          Existing Customer Login &nearr;
        </a>
      </div>
    </aside>
  </div>
</section>
