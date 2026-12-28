<div style="margin-bottom:16px;">
  <a href="/admin/leads" class="adm-btn adm-btn-outline">&larr; Back to Leads Pipeline</a>
</div>

<div class="adm-grid-2">
  <div class="adm-card">
    <h2 style="margin:0 0 14px;font-size:1.15rem;">Lead Details — <?= e($lead['lead_code']) ?></h2>
    <table class="adm-table">
      <tbody>
        <tr><th>Full Name</th><td><?= e($lead['full_name']) ?></td></tr>
        <tr><th>Business</th><td><?= e($lead['business_name'] ?: '—') ?></td></tr>
        <tr><th>Phone</th><td><?= e($lead['phone']) ?></td></tr>
        <tr><th>Email</th><td><?= e($lead['email']) ?></td></tr>
        <tr><th>Location</th><td><?= e($lead['location'] ?: '—') ?></td></tr>
        <tr><th>Product / Plan</th><td><?= e($lead['product_name'] ?? 'General') ?> <?= !empty($lead['plan_tier']) ? '(' . e(ucfirst($lead['plan_tier'])) . ')' : '' ?></td></tr>
        <tr><th>Form Source</th><td><?= e(ucfirst($lead['form_type'])) ?></td></tr>
        <tr><th>Requirements</th><td><?= e($lead['requirements'] ?: '—') ?></td></tr>
        <tr><th>Duplicate Flag</th><td><?= !empty($lead['is_duplicate']) ? '<span class="badge badge-dup">Repeat Enquiry</span>' : 'Unique' ?></td></tr>
      </tbody>
    </table>
  </div>

  <div class="adm-card">
    <h2 style="margin:0 0 14px;font-size:1.15rem;">Update Pipeline &amp; Follow-Up</h2>
    <form method="POST" action="/admin/leads/<?= (int)$lead['id'] ?>/update" style="display:grid;gap:14px;">
      <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
      <div class="adm-field">
        <label>Pipeline Status</label>
        <select name="status" class="adm-select">
          <?php foreach (App\Services\AdminDataService::LEAD_STATUSES as $k => $label): ?>
            <option value="<?= e($k) ?>" <?= $lead['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="adm-field">
        <label>Assign Sales Team Member</label>
        <select name="assigned_to" class="adm-select">
          <option value="">Unassigned</option>
          <?php foreach ($adminUsers as $u): ?>
            <option value="<?= (int)$u['id'] ?>" <?= (string)$lead['assigned_to'] === (string)$u['id'] ? 'selected' : '' ?>>
              <?= e($u['full_name']) ?> (<?= e($u['role_name']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="adm-field">
        <label>Next Follow-Up Date/Time</label>
        <input type="datetime-local" name="next_followup_at" class="adm-input" value="<?= e($lead['next_followup_at'] ? str_replace(' ', 'T', substr($lead['next_followup_at'], 0, 16)) : '') ?>">
      </div>
      <div class="adm-field">
        <label>Add Internal Note</label>
        <textarea name="note" rows="3" class="adm-textarea" placeholder="Call summary, demo feedback, or pricing confirmation notes..."></textarea>
      </div>
      <button type="submit" class="adm-btn adm-btn-primary">Save Lead Update</button>
    </form>
  </div>
</div>

<div class="adm-grid-2" style="margin-top:20px;">
  <div class="adm-card">
    <h3 style="margin:0 0 12px;font-size:1rem;">Internal Notes</h3>
    <?php if (empty($lead['notes'])): ?>
      <p style="color:var(--adm-muted);font-size:0.88rem;">No internal notes yet.</p>
    <?php else: ?>
      <?php foreach ($lead['notes'] as $n): ?>
        <div style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;margin-bottom:8px;">
          <div style="font-size:0.9rem;"><?= e($n['note']) ?></div>
          <div style="font-size:0.78rem;color:var(--adm-muted);margin-top:4px;"><?= e($n['admin_name'] ?? 'Admin') ?> &middot; <?= e($n['created_at']) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div class="adm-card">
    <h3 style="margin:0 0 12px;font-size:1rem;">Activity History</h3>
    <?php foreach ($lead['activities'] as $a): ?>
      <div style="padding:8px 0;border-bottom:1px solid #E2E8F0;font-size:0.86rem;">
        <strong><?= e($a['action']) ?></strong> — <?= e($a['details']) ?>
        <div style="font-size:0.76rem;color:var(--adm-muted);"><?= e($a['admin_name'] ?? 'System') ?> &middot; <?= e($a['created_at']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
