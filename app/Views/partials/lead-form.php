<?php
$formType = $formType ?? 'general';
$formHeading = $formHeading ?? 'Talk to the WELDO Team';
$formSubheading = $formSubheading ?? 'Share your business requirements and our team will help you confirm package scope, timeline, and eligibility.';
$selectedProductId = $selectedProductId ?? '';
$selectedPlanTier = $selectedPlanTier ?? '';
$showDemoFields = ($formType === 'demo');
$flash = $_SESSION['lead_flash'] ?? null;
unset($_SESSION['lead_flash']);
?>
<div class="card" id="enquiry-form-card">
  <h3 style="margin:0 0 6px;font-size:1.35rem;color:var(--weldo-navy-900);"><?= e($formHeading) ?></h3>
  <p style="margin:0 0 20px;color:var(--text-secondary);font-size:0.94rem;"><?= e($formSubheading) ?></p>

  <?php if (!empty($flash)): ?>
    <div class="alert <?= !empty($flash['ok']) ? 'alert-success' : 'alert-error' ?>">
      <?php if (!empty($flash['ok'])): ?>
        <strong>Enquiry Received:</strong> <?= e($flash['message'] ?? 'Thank you!') ?>
      <?php else: ?>
        <strong>Please check the following:</strong>
        <ul style="margin:6px 0 0;padding-left:18px;">
          <?php foreach ($flash['errors'] ?? ['Unable to submit form.'] as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="/enquiry/submit" novalidate>
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <input type="hidden" name="form_type" value="<?= e($formType) ?>">
    <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>#enquiry-form-card">

    <div class="form-grid">
      <div class="form-group">
        <label for="f_name">Full Name *</label>
        <input id="f_name" name="full_name" type="text" class="form-control" required placeholder="Your full name">
      </div>
      <div class="form-group">
        <label for="f_business">Business / Company Name</label>
        <input id="f_business" name="business_name" type="text" class="form-control" placeholder="Company name">
      </div>
      <div class="form-group">
        <label for="f_phone">Phone / WhatsApp Number *</label>
        <input id="f_phone" name="phone" type="tel" class="form-control" required placeholder="+91 98XXX XXXXX">
      </div>
      <div class="form-group">
        <label for="f_email">Business Email *</label>
        <input id="f_email" name="email" type="email" class="form-control" required placeholder="name@company.com">
      </div>
      <div class="form-group">
        <label for="f_product">Software Product</label>
        <select id="f_product" name="product_id" class="form-control">
          <option value="">Select Official WELDO Software</option>
          <?php foreach ($products as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= (string)$selectedProductId === (string)$p['id'] ? 'selected' : '' ?>>
              <?= e($p['name']) ?> (From <?= inr($p['plans'][0]['price']) ?>/yr)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="f_tier">Preferred Plan Tier</label>
        <select id="f_tier" name="plan_tier" class="form-control">
          <option value="">Not sure yet — Help me choose</option>
          <option value="starter" <?= $selectedPlanTier === 'starter' ? 'selected' : '' ?>>Starter</option>
          <option value="professional" <?= $selectedPlanTier === 'professional' ? 'selected' : '' ?>>Professional</option>
          <option value="enterprise" <?= $selectedPlanTier === 'enterprise' ? 'selected' : '' ?>>Enterprise</option>
        </select>
      </div>

      <?php if ($showDemoFields): ?>
        <div class="form-group">
          <label for="f_date">Preferred Demo Date</label>
          <input id="f_date" name="preferred_date" type="date" class="form-control" min="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
          <label for="f_slot">Preferred Time Slot</label>
          <select id="f_slot" name="preferred_slot" class="form-control">
            <option value="Morning (10 AM - 1 PM)">Morning (10 AM – 1 PM)</option>
            <option value="Afternoon (2 PM - 5 PM)">Afternoon (2 PM – 5 PM)</option>
            <option value="Evening (5 PM - 7 PM)">Evening (5 PM – 7 PM)</option>
          </select>
        </div>
      <?php else: ?>
        <div class="form-group">
          <label for="f_location">City / Location</label>
          <input id="f_location" name="location" type="text" class="form-control" placeholder="e.g., Delhi, Mumbai, Pune">
        </div>
        <div class="form-group">
          <label for="f_size">Team / Business Size</label>
          <select id="f_size" name="business_size" class="form-control">
            <option value="">Select team size</option>
            <option value="1-5 users">1–5 team members</option>
            <option value="6-20 users">6–20 team members</option>
            <option value="21-50 users">21–50 team members</option>
            <option value="50+ users">50+ team members</option>
          </select>
        </div>
      <?php endif; ?>

      <div class="form-group full">
        <label for="f_req">Business Requirements / Questions</label>
        <textarea id="f_req" name="requirements" rows="3" class="form-control" placeholder="Tell us about your billing, CRM, inventory, or workforce workflow..."></textarea>
      </div>
    </div>

    <div style="margin-top:18px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
      <button type="submit" class="btn btn-primary btn-lg">
        <?= $showDemoFields ? 'Schedule Free Demo' : 'Submit Enquiry' ?>
      </button>
      <span style="font-size:0.82rem;color:var(--text-muted);">
        No installation charges &middot; 50% before / 50% after installation
      </span>
    </div>
  </form>
</div>
