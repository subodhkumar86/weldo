<div class="adm-card" style="margin-bottom:24px;">
  <h2 style="margin:0 0 8px;font-size:1.15rem;">Add Verified Customer Testimonial</h2>
  <p style="margin:0 0 16px;font-size:0.86rem;color:var(--adm-muted);">Add real, verified client feedback only. Leave unpublished until approved.</p>
  <form method="POST" action="/admin/testimonials/create" style="display:grid;gap:14px;">
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <div class="adm-form-grid">
      <div class="adm-field"><label>Client Name *</label><input name="client_name" class="adm-input" required></div>
      <div class="adm-field"><label>Company Name *</label><input name="company_name" class="adm-input" required></div>
      <div class="adm-field"><label>Role / Designation</label><input name="role_title" class="adm-input" placeholder="e.g., Managing Director"></div>
      <div class="adm-field">
        <label>WELDO Software Used</label>
        <select name="product_id" class="adm-select">
          <option value="">General WELDO Platform</option>
          <?php foreach ($products as $p): ?>
            <option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="adm-field"><label>Testimonial Quote *</label><textarea name="quote" rows="3" class="adm-textarea" required></textarea></div>
    <label style="font-size:0.86rem;display:flex;align-items:center;gap:6px;">
      <input type="checkbox" name="is_published" value="1" checked> Publish on website
    </label>
    <div><button type="submit" class="adm-btn adm-btn-primary">Save Testimonial</button></div>
  </form>
</div>

<div class="adm-card">
  <h2 style="margin:0 0 12px;font-size:1.1rem;">Saved Testimonials</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Client &amp; Company</th><th>Product</th><th>Quote</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (empty($testimonials)): ?>
          <tr><td colspan="5" style="color:var(--adm-muted);">No verified testimonials added yet.</td></tr>
        <?php else: ?>
          <?php foreach ($testimonials as $t): ?>
            <tr>
              <td><strong><?= e($t['client_name']) ?></strong><div style="font-size:0.8rem;color:var(--adm-muted);"><?= e($t['company_name']) ?></div></td>
              <td><?= e($t['product_name'] ?? 'WELDO') ?></td>
              <td style="font-size:0.86rem;"><?= e($t['quote']) ?></td>
              <td><span class="badge"><?= !empty($t['is_published']) ? 'Published' : 'Draft' ?></span></td>
              <td>
                <form method="POST" action="/admin/testimonials/delete" onsubmit="return confirm('Delete this testimonial?');">
                  <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                  <input type="hidden" name="testimonial_id" value="<?= (int)$t['id'] ?>">
                  <button type="submit" class="adm-btn adm-btn-outline">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
