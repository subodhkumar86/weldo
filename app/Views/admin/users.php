<div class="adm-card" style="margin-bottom:24px;">
  <h2 style="margin:0 0 14px;font-size:1.15rem;">Create Admin / Team User</h2>
  <form method="POST" action="/admin/users/create" style="display:grid;gap:14px;">
    <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
    <div class="adm-form-grid">
      <div class="adm-field"><label>Full Name *</label><input name="full_name" class="adm-input" required></div>
      <div class="adm-field"><label>Email *</label><input name="email" type="email" class="adm-input" required></div>
      <div class="adm-field"><label>Phone</label><input name="phone" class="adm-input"></div>
      <div class="adm-field">
        <label>Role *</label>
        <select name="role_id" class="adm-select">
          <?php foreach ($roles as $r): ?>
            <option value="<?= (int)$r['id'] ?>"><?= e($r['name']) ?> — <?= e($r['description']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="adm-field"><label>Password (min 8 chars) *</label><input name="password" type="password" class="adm-input" minlength="8" required></div>
    </div>
    <div><button type="submit" class="adm-btn adm-btn-primary">Create Admin User</button></div>
  </form>
</div>

<div class="adm-card">
  <h2 style="margin:0 0 12px;font-size:1.1rem;">Admin Accounts &amp; RBAC Roles</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= e($u['full_name']) ?></strong></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge"><?= e($u['role_name']) ?></span></td>
            <td><?= !empty($u['is_active']) ? '<span class="badge badge-won">Active</span>' : '<span class="badge badge-lost">Disabled</span>' ?></td>
            <td style="font-size:0.82rem;color:var(--adm-muted);"><?= e($u['last_login_at'] ?: 'Never') ?></td>
            <td>
              <?php if ((int)$u['id'] !== (int)($adminUser['id'] ?? 0)): ?>
                <form method="POST" action="/admin/users/toggle">
                  <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" class="adm-btn adm-btn-outline"><?= !empty($u['is_active']) ? 'Disable' : 'Enable' ?></button>
                </form>
              <?php else: ?>
                <span style="font-size:0.8rem;color:var(--adm-muted);">Current session</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
