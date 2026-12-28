<?php $activeStatus = (string)($filters['status'] ?? ''); ?>
<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
  <a href="/admin/leads" class="adm-btn <?= $activeStatus === '' ? 'adm-btn-primary' : 'adm-btn-outline' ?>">
    All Leads (<?= array_sum($pipelineCounts ?? []) ?>)
  </a>
  <?php foreach (App\Services\AdminDataService::LEAD_STATUSES as $k => $label): ?>
    <a href="/admin/leads?status=<?= e($k) ?>" class="adm-btn <?= $activeStatus === $k ? 'adm-btn-primary' : 'adm-btn-outline' ?>">
      <?= e($label) ?> (<?= (int)($pipelineCounts[$k] ?? 0) ?>)
    </a>
  <?php endforeach; ?>
</div>

<div class="adm-card" style="margin-bottom:20px;">
  <form method="GET" action="/admin/leads" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
    <div class="adm-field" style="flex:1;min-width:220px;">
      <label>Search Leads</label>
      <input type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" class="adm-input" placeholder="Name, business, phone, email, or WLD code...">
    </div>
    <div class="adm-field" style="min-width:170px;">
      <label>Pipeline Status</label>
      <select name="status" class="adm-select">
        <option value="">All Statuses</option>
        <?php foreach (App\Services\AdminDataService::LEAD_STATUSES as $k => $label): ?>
          <option value="<?= e($k) ?>" <?= ($filters['status'] ?? '') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="adm-field" style="min-width:160px;">
      <label>Enquiry Type</label>
      <select name="form_type" class="adm-select">
        <option value="">All Forms</option>
        <?php foreach (['demo','subscription','sales','general','support','quote','product'] as $ft): ?>
          <option value="<?= e($ft) ?>" <?= ($filters['form_type'] ?? '') === $ft ? 'selected' : '' ?>><?= e(ucfirst($ft)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
    <a href="/admin/leads" class="adm-btn adm-btn-outline">Reset</a>
  </form>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Lead ID</th>
          <th>Contact &amp; Business</th>
          <th>Product &amp; Plan</th>
          <th>Type</th>
          <th>Status</th>
          <th>Assigned</th>
          <th>Created</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($leads)): ?>
          <tr><td colspan="8" style="color:var(--adm-muted);">No matching leads found.</td></tr>
        <?php else: ?>
          <?php foreach ($leads as $l): ?>
            <tr>
              <td>
                <strong><?= e($l['lead_code']) ?></strong>
                <?php if (!empty($l['is_duplicate'])): ?>
                  <div><span class="badge badge-dup">Repeat</span></div>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= e($l['full_name']) ?></strong>
                <?php if (!empty($l['business_name'])): ?><div style="font-size:0.8rem;color:var(--adm-muted);"><?= e($l['business_name']) ?></div><?php endif; ?>
                <div style="font-size:0.8rem;"><?= e($l['phone']) ?> &middot; <?= e($l['email']) ?></div>
              </td>
              <td>
                <?= e($l['product_name'] ?? 'General') ?>
                <?php if (!empty($l['plan_tier'])): ?><div style="font-size:0.8rem;color:#1D4ED8;"><?= e(ucfirst($l['plan_tier'])) ?></div><?php endif; ?>
              </td>
              <td><span class="badge"><?= e(ucfirst($l['form_type'])) ?></span></td>
              <td><span class="badge badge-<?= e($l['status']) ?>"><?= e(App\Services\AdminDataService::LEAD_STATUSES[$l['status']] ?? $l['status']) ?></span></td>
              <td><?= e($l['assignee_name'] ?? 'Unassigned') ?></td>
              <td style="font-size:0.8rem;color:var(--adm-muted);"><?= e($l['created_at']) ?></td>
              <td><a href="/admin/leads/<?= (int)$l['id'] ?>" class="adm-btn adm-btn-outline">Manage</a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
