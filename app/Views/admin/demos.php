<div class="adm-card">
  <h2 style="margin:0 0 14px;font-size:1.15rem;">Scheduled Demo Requests</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Lead</th>
          <th>Contact &amp; Product</th>
          <th>Date &amp; Slot</th>
          <th>Meeting Link</th>
          <th>Status</th>
          <th>Save</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($demos)): ?>
          <tr><td colspan="6" style="color:var(--adm-muted);">No demo requests submitted yet.</td></tr>
        <?php else: ?>
          <?php foreach ($demos as $d): ?>
            <tr>
              <form method="POST" action="/admin/demos/update">
                <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                <input type="hidden" name="demo_id" value="<?= (int)$d['id'] ?>">
                <td>
                  <a href="/admin/leads/<?= (int)$d['lead_id'] ?>" style="color:#1D4ED8;font-weight:700;"><?= e($d['lead_code']) ?></a>
                </td>
                <td>
                  <strong><?= e($d['full_name']) ?></strong>
                  <div style="font-size:0.8rem;color:var(--adm-muted);"><?= e($d['phone']) ?> &middot; <?= e($d['product_name'] ?? 'General') ?></div>
                </td>
                <td>
                  <input type="date" name="preferred_date" class="adm-input" value="<?= e((string)$d['preferred_date']) ?>" style="margin-bottom:4px;">
                  <input name="preferred_slot" class="adm-input" value="<?= e((string)$d['preferred_slot']) ?>" placeholder="Time slot">
                </td>
                <td>
                  <input name="meeting_link" class="adm-input" value="<?= e((string)$d['meeting_link']) ?>" placeholder="https://meet.google.com/...">
                </td>
                <td>
                  <select name="demo_status" class="adm-select">
                    <?php foreach (['requested','confirmed','completed','rescheduled','cancelled'] as $st): ?>
                      <option value="<?= e($st) ?>" <?= $d['demo_status'] === $st ? 'selected' : '' ?>><?= e(ucfirst($st)) ?></option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td><button type="submit" class="adm-btn adm-btn-primary">Save</button></td>
              </form>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
