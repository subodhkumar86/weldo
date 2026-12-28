<div class="weldo-modal-backdrop" data-demo-modal hidden role="dialog" aria-modal="true" aria-labelledby="demoModalTitle">
  <div class="weldo-modal-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <div>
        <span class="eyebrow" style="margin-bottom:2px;">Quick Demo Booking</span>
        <h3 id="demoModalTitle" style="margin:0;font-size:1.3rem;">Book Your Free WELDO Demo</h3>
      </div>
      <button type="button" class="btn btn-ghost btn-sm" data-close-demo-modal aria-label="Close modal" style="font-size:1.2rem;padding:4px 10px;">&times;</button>
    </div>
    <p style="margin:0 0 16px;font-size:0.88rem;color:var(--ink-500);">100% cloud-based &middot; No installation charges &middot; 50% before / 50% after payment.</p>

    <form method="POST" action="/enquiry/submit">
      <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
      <input type="hidden" name="form_type" value="demo">
      <input type="hidden" name="redirect_to" value="/book-demo#enquiry-form-card">
      <div class="form-grid">
        <div class="form-group">
          <label for="m_name">Full Name *</label>
          <input id="m_name" name="full_name" class="form-control" required placeholder="Your name">
        </div>
        <div class="form-group">
          <label for="m_phone">Phone / WhatsApp *</label>
          <input id="m_phone" name="phone" type="tel" class="form-control" required placeholder="+91 98XXX XXXXX">
        </div>
        <div class="form-group">
          <label for="m_email">Business Email *</label>
          <input id="m_email" name="email" type="email" class="form-control" required placeholder="name@company.com">
        </div>
        <div class="form-group">
          <label for="m_prod">Official Software</label>
          <select id="m_prod" name="product_id" class="form-control">
            <option value="">Select Product</option>
            <?php foreach ($products as $p): ?>
              <option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="margin-top:16px;display:flex;justify-content:flex-end;gap:10px;">
        <button type="button" class="btn btn-outline" data-close-demo-modal>Cancel</button>
        <button type="submit" class="btn btn-primary">Schedule Free Demo &rarr;</button>
      </div>
    </form>
  </div>
</div>
