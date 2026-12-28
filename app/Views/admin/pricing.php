<!-- 10% SELECTED-PRODUCT PROMOTIONAL OFFER EDITOR -->
<?php if (!empty($promotion)): ?>
  <div class="adm-card" style="margin-bottom:24px;border-left:4px solid #1D4ED8;">
    <h2 style="margin:0 0 6px;font-size:1.15rem;">Promotional Offer Manager (Selected Products Only)</h2>
    <p style="margin:0 0 16px;font-size:0.86rem;color:var(--adm-muted);">
      Control the 10% instant discount banner, select which official products are eligible, and set validity dates. Discounts are never auto-applied to unselected products.
    </p>
    <form method="POST" action="/admin/pricing/promotion" style="display:grid;gap:14px;">
      <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
      <input type="hidden" name="promotion_id" value="<?= (int)$promotion['id'] ?>">

      <div class="adm-form-grid">
        <div class="adm-field">
          <label>Banner Title</label>
          <input name="title" class="adm-input" value="<?= e($promotion['title']) ?>" required>
        </div>
        <div class="adm-field">
          <label>Badge Text</label>
          <input name="badge_text" class="adm-input" value="<?= e($promotion['badge_text']) ?>" required>
        </div>
        <div class="adm-field">
          <label>Discount Percentage (%)</label>
          <input name="discount_percent" type="number" step="0.5" class="adm-input" value="<?= e((string)$promotion['discount_percent']) ?>">
        </div>
        <div class="adm-field">
          <label>Status</label>
          <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-weight:500;">
            <input type="checkbox" name="is_active" value="1" <?= !empty($promotion['is_active']) ? 'checked' : '' ?>>
            Show promotional banner on public website
          </label>
        </div>
        <div class="adm-field">
          <label>Valid From</label>
          <input name="valid_from" type="date" class="adm-input" value="<?= e((string)$promotion['valid_from']) ?>">
        </div>
        <div class="adm-field">
          <label>Valid Until</label>
          <input name="valid_until" type="date" class="adm-input" value="<?= e((string)$promotion['valid_until']) ?>">
        </div>
      </div>

      <div class="adm-field">
        <label>Applicable Products (Select Eligible Products Only)</label>
        <div style="display:flex;flex-wrap:wrap;gap:16px;padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;">
          <?php foreach ($products as $p): ?>
            <label style="display:inline-flex;align-items:center;gap:6px;font-weight:500;font-size:0.88rem;">
              <input type="checkbox" name="applicable_product_ids[]" value="<?= (int)$p['id'] ?>" <?= in_array((int)$p['id'], $promotion['applicable_product_ids_array'] ?? [], true) ? 'checked' : '' ?>>
              <?= e($p['name']) ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="adm-field">
        <label>Offer Description</label>
        <textarea name="description" rows="2" class="adm-textarea"><?= e($promotion['description']) ?></textarea>
      </div>
      <div class="adm-field">
        <label>Commercial Terms Note</label>
        <input name="terms_note" class="adm-input" value="<?= e((string)$promotion['terms_note']) ?>">
      </div>
      <div><button type="submit" class="adm-btn adm-btn-primary">Save Promotional Offer</button></div>
    </form>
  </div>
<?php endif; ?>

<!-- ANNUAL PLANS & COMPARISON MATRIX PER OFFICIAL PRODUCT -->
<?php foreach ($products as $p): ?>
  <div class="adm-card" style="margin-bottom:24px;">
    <h2 style="margin:0 0 14px;font-size:1.15rem;color:#0A1628;"><?= e($p['name']) ?> — Annual Cloud Plans (INR)</h2>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px;">
      <?php foreach ($p['plans'] as $pl): ?>
        <form method="POST" action="/admin/pricing/plan" style="padding:14px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;display:grid;gap:10px;">
          <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
          <input type="hidden" name="plan_id" value="<?= (int)$pl['id'] ?>">
          <strong><?= e($pl['plan_name']) ?></strong>
          <div class="adm-field">
            <label>Annual Price (INR ₹)</label>
            <input type="number" name="annual_price_inr" class="adm-input" value="<?= e((string)(int)$pl['annual_price_inr']) ?>" required>
          </div>
          <div class="adm-field">
            <label>User Limit Label</label>
            <input name="user_limit_label" class="adm-input" value="<?= e($pl['user_limit_label']) ?>">
          </div>
          <div class="adm-field">
            <label>Intended For</label>
            <textarea name="intended_for" rows="3" class="adm-textarea" style="min-height:76px;"><?= e($pl['intended_for']) ?></textarea>
          </div>
          <label style="font-size:0.8rem;display:flex;align-items:center;gap:6px;">
            <input type="checkbox" name="user_limit_verified" value="1" <?= !empty($pl['user_limit_verified']) ? 'checked' : '' ?>>
            Mark user limit as verified
          </label>
          <button type="submit" class="adm-btn adm-btn-primary">Update <?= e($pl['plan_name']) ?></button>
        </form>
      <?php endforeach; ?>
    </div>

    <h3 style="margin:0 0 10px;font-size:0.95rem;">Plan Comparison Matrix</h3>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Feature</th><th>Starter</th><th>Professional</th><th>Enterprise</th><th>Verified</th><th>Save</th></tr></thead>
        <tbody>
          <?php foreach ($p['comparison_rows'] as $row): ?>
            <tr>
              <form method="POST" action="/admin/pricing/comparison-row">
                <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                <input type="hidden" name="row_id" value="<?= (int)$row['id'] ?>">
                <td><strong><?= e($row['feature_label']) ?></strong></td>
                <td><input name="starter_value" class="adm-input" value="<?= e($row['starter_value']) ?>"></td>
                <td><input name="professional_value" class="adm-input" value="<?= e($row['professional_value']) ?>"></td>
                <td><input name="enterprise_value" class="adm-input" value="<?= e($row['enterprise_value']) ?>"></td>
                <td style="text-align:center;"><input type="checkbox" name="is_verified" value="1" <?= !empty($row['is_verified']) ? 'checked' : '' ?>></td>
                <td><button type="submit" class="adm-btn adm-btn-outline">Save</button></td>
              </form>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>
