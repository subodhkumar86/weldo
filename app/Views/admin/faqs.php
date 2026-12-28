<div class="adm-card" style="margin-bottom:24px;">
  <h2 style="margin:0 0 14px;font-size:1.15rem;">Add New FAQ</h2>
  <form method="POST" action="/admin/faqs/create" style="display:grid;gap:14px;">
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <div class="adm-form-grid">
      <div class="adm-field">
        <label>Question *</label>
        <input name="question" class="adm-input" required placeholder="e.g., How quickly can we go live?">
      </div>
      <div class="adm-field">
        <label>Scope</label>
        <select name="scope" class="adm-select">
          <option value="general">General</option>
          <option value="pricing">Pricing &amp; Commercial</option>
          <option value="product">Product</option>
        </select>
      </div>
    </div>
    <div class="adm-field">
      <label>Answer *</label>
      <textarea name="answer" rows="3" class="adm-textarea" required></textarea>
    </div>
    <div><button type="submit" class="adm-btn adm-btn-primary">Publish FAQ</button></div>
  </form>
</div>

<div class="adm-card">
  <h2 style="margin:0 0 12px;font-size:1.1rem;">Published FAQs</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Scope</th><th>Question</th><th>Answer</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($faqs as $f): ?>
          <tr>
            <td><span class="badge"><?= e(ucfirst($f['scope'])) ?></span></td>
            <td><strong><?= e($f['question']) ?></strong></td>
            <td style="font-size:0.86rem;color:var(--adm-muted);"><?= e($f['answer']) ?></td>
            <td>
              <form method="POST" action="/admin/faqs/delete" onsubmit="return confirm('Delete this FAQ?');">
                <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                <input type="hidden" name="faq_id" value="<?= (int)$f['id'] ?>">
                <button type="submit" class="adm-btn adm-btn-outline">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
