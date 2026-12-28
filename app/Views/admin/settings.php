<div class="adm-card" style="max-width:820px;">
  <h2 style="margin:0 0 14px;font-size:1.15rem;">Website &amp; Contact Configuration</h2>
  <form method="POST" action="/admin/settings/save" style="display:grid;gap:14px;">
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <div class="adm-form-grid">
      <div class="adm-field">
        <label>Company Sales Email</label>
        <input name="company_email" type="email" class="adm-input" value="<?= e($settings['company_email'] ?? '') ?>">
      </div>
      <div class="adm-field">
        <label>Support Email</label>
        <input name="support_email" type="email" class="adm-input" value="<?= e($settings['support_email'] ?? '') ?>">
      </div>
      <div class="adm-field">
        <label>Company Phone</label>
        <input name="company_phone" class="adm-input" value="<?= e($settings['company_phone'] ?? '') ?>">
      </div>
      <div class="adm-field">
        <label>WhatsApp Business Number (Optional)</label>
        <input name="whatsapp_number" class="adm-input" value="<?= e($settings['whatsapp_number'] ?? '') ?>" placeholder="Leave blank if not active yet">
      </div>
      <div class="adm-field">
        <label>Customer Portal URL (Existing App)</label>
        <input name="customer_login_url" class="adm-input" value="<?= e($settings['customer_login_url'] ?? 'https://panel.weldo.in') ?>">
      </div>
      <div class="adm-field">
        <label>Brand Tagline</label>
        <input name="site_tagline" class="adm-input" value="<?= e($settings['site_tagline'] ?? 'Smart Software. Better Business.') ?>">
      </div>
    </div>
    <div class="adm-field">
      <label>Office Address</label>
      <textarea name="company_address" rows="2" class="adm-textarea"><?= e($settings['company_address'] ?? '') ?></textarea>
    </div>
    <div><button type="submit" class="adm-btn adm-btn-primary">Save Settings</button></div>
  </form>
</div>
