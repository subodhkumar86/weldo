<div class="adm-card" style="margin-bottom:24px;">
  <h2 style="margin:0 0 8px;font-size:1.15rem;">Upload Image to Media Library</h2>
  <p style="margin:0 0 16px;font-size:0.86rem;color:var(--adm-muted);">Allowed formats: JPG, PNG, WEBP, GIF (max 5 MB). Verified via server-side MIME inspection.</p>
  <form method="POST" action="/admin/media/upload" enctype="multipart/form-data" style="display:grid;gap:14px;">
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <div class="adm-form-grid">
      <div class="adm-field">
        <label>Image File *</label>
        <input type="file" name="media_file" accept="image/jpeg,image/png,image/webp,image/gif" class="adm-input" required>
      </div>
      <div class="adm-field">
        <label>SEO Alt Text</label>
        <input name="alt_text" class="adm-input" placeholder="Describe the image for accessibility & SEO">
      </div>
    </div>
    <div><button type="submit" class="adm-btn adm-btn-primary">Upload Image</button></div>
  </form>
</div>

<div class="adm-card">
  <h2 style="margin:0 0 12px;font-size:1.1rem;">Uploaded Assets</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Preview</th><th>Path</th><th>MIME</th><th>Size</th><th>Alt Text</th></tr></thead>
      <tbody>
        <?php if (empty($files)): ?>
          <tr><td colspan="5" style="color:var(--adm-muted);">No media uploaded yet.</td></tr>
        <?php else: ?>
          <?php foreach ($files as $m): ?>
            <tr>
              <td><img src="<?= e($m['file_path']) ?>" alt="<?= e((string)$m['alt_text']) ?>" style="height:42px;border-radius:6px;border:1px solid #E2E8F0;"></td>
              <td><code><?= e($m['file_path']) ?></code></td>
              <td><?= e($m['mime_type']) ?></td>
              <td><?= number_format(((int)$m['file_size']) / 1024, 1) ?> KB</td>
              <td><?= e((string)$m['alt_text']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
