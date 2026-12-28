<div class="adm-card" style="margin-bottom:18px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;">
  <div>
    <h2 style="margin:0 0 4px;font-size:1.1rem;">Registered Portal Members (<?= count($members) ?>)</h2>
    <p style="margin:0;font-size:0.84rem;color:var(--adm-muted);">Users who created accounts via /signup (plus the seeded demo reviewer account).</p>
  </div>
  <a href="/admin/members/export" class="adm-btn adm-btn-outline">Export Members CSV</a>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>ID</th><th>Full Name</th><th>Business</th><th>Email</th><th>Phone</th><th>Last Login</th><th>Joined</th></tr></thead>
      <tbody>
        <?php if (empty($members)): ?>
          <tr><td colspan="7" style="color:var(--adm-muted);">No registered members yet.</td></tr>
        <?php else: ?>
          <?php foreach ($members as $m): ?>
            <tr>
              <td>#<?= (int)$m['id'] ?></td>
              <td><strong><?= e($m['full_name']) ?></strong></td>
              <td><?= e($m['business_name'] ?: '—') ?></td>
              <td><?= e($m['email']) ?></td>
              <td><?= e($m['phone'] ?: '—') ?></td>
              <td style="font-size:0.8rem;color:var(--adm-muted);"><?= e($m['last_login_at'] ?: 'Never') ?></td>
              <td style="font-size:0.8rem;color:var(--adm-muted);"><?= e($m['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
