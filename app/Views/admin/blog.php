<div class="adm-card" style="margin-bottom:24px;">
  <h2 style="margin:0 0 14px;font-size:1.15rem;">Publish New Blog Article / Guide</h2>
  <form method="POST" action="/admin/blog/create" style="display:grid;gap:14px;">
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <div class="adm-form-grid">
      <div class="adm-field">
        <label>Article Title *</label>
        <input name="title" class="adm-input" required placeholder="e.g., Streamlining Cloud Billing in 2026">
      </div>
      <div class="adm-field">
        <label>Category</label>
        <input name="category_name" class="adm-input" value="Business Software">
      </div>
      <div class="adm-field">
        <label>Tags (comma-separated)</label>
        <input name="tags" class="adm-input" placeholder="billing, crm, cloud">
      </div>
      <div class="adm-field">
        <label>Publication Status</label>
        <select name="status" class="adm-select">
          <option value="published">Published</option>
          <option value="draft">Draft</option>
          <option value="scheduled">Scheduled</option>
        </select>
      </div>
    </div>
    <div class="adm-field">
      <label>Excerpt</label>
      <textarea name="excerpt" rows="2" class="adm-textarea" required></textarea>
    </div>
    <div class="adm-field">
      <label>Full Content</label>
      <textarea name="content" rows="5" class="adm-textarea" required></textarea>
    </div>
    <div><button type="submit" class="adm-btn adm-btn-primary">Save Article</button></div>
  </form>
</div>

<div class="adm-card">
  <h2 style="margin:0 0 12px;font-size:1.1rem;">Existing Articles</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Slug</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td><strong><?= e($p['title']) ?></strong></td>
            <td><?= e($p['category_name']) ?></td>
            <td><span class="badge"><?= e(ucfirst($p['status'])) ?></span></td>
            <td><a href="/blog/<?= e($p['slug']) ?>" target="_blank" style="color:#1D4ED8;">/blog/<?= e($p['slug']) ?></a></td>
            <td style="display:flex;gap:6px;">
              <form method="POST" action="/admin/blog/toggle">
                <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-outline"><?= $p['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
              </form>
              <form method="POST" action="/admin/blog/delete" onsubmit="return confirm('Delete this article?');">
                <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-outline">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
