<div class="adm-card" style="margin-bottom:20px;background:#EFF6FF;border-color:#BFDBFE;">
  <strong>Official Catalogue Governance:</strong> The WELDO public website is configured strictly for the 4 official software products. Use the forms below to edit positioning, copy, SEO metadata, and publish status.
</div>

<?php foreach ($products as $p): ?>
  <div class="adm-card" style="margin-bottom:20px;">
    <form method="POST" action="/admin/products/update" style="display:grid;gap:14px;">
      <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
      <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">

      <div style="display:flex;justify-content:space-between;align-items:center;">
        <h2 style="margin:0;font-size:1.15rem;"><?= e($p['name']) ?> <span style="font-size:0.82rem;color:var(--adm-muted);font-weight:400;">(/products/<?= e($p['slug']) ?>)</span></h2>
        <label style="font-size:0.86rem;display:flex;align-items:center;gap:6px;">
          <input type="checkbox" name="is_published" value="1" <?= !empty($p['is_published']) ? 'checked' : '' ?>> Published
        </label>
      </div>

      <div class="adm-form-grid">
        <div class="adm-field">
          <label>Official Positioning Tagline</label>
          <input name="tagline" class="adm-input" value="<?= e($p['tagline']) ?>" required>
        </div>
        <div class="adm-field">
          <label>SEO Title</label>
          <input name="seo_title" class="adm-input" value="<?= e((string)$p['seo_title']) ?>">
        </div>
      </div>

      <div class="adm-field">
        <label>Short Summary</label>
        <textarea name="summary" rows="2" class="adm-textarea"><?= e($p['summary']) ?></textarea>
      </div>
      <div class="adm-field">
        <label>Full Product Description</label>
        <textarea name="description" rows="3" class="adm-textarea"><?= e($p['description']) ?></textarea>
      </div>
      <div class="adm-field">
        <label>SEO Meta Description</label>
        <input name="seo_description" class="adm-input" value="<?= e((string)$p['seo_description']) ?>">
      </div>
      <div><button type="submit" class="adm-btn adm-btn-primary">Save <?= e($p['name']) ?></button></div>
    </form>
  </div>
<?php endforeach; ?>
