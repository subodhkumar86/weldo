<?php
$total = (int)$stats['total_leads'];
$won = (int)$stats['won_leads'];
$convRate = $total > 0 ? round(($won / $total) * 100, 1) : 0.0;
?>
<div class="kpi-grid">
  <div class="adm-card"><div class="kpi-label">Total Enquiries</div><div class="kpi-value"><?= $total ?></div></div>
  <div class="adm-card"><div class="kpi-label">New Leads</div><div class="kpi-value" style="color:#1D4ED8;"><?= (int)$stats['new_leads'] ?></div></div>
  <div class="adm-card"><div class="kpi-label">Demo Requests</div><div class="kpi-value" style="color:#0284C7;"><?= (int)$stats['demo_requests'] ?></div></div>
  <div class="adm-card"><div class="kpi-label">Pending Follow-Ups</div><div class="kpi-value" style="color:#D97706;"><?= (int)$stats['pending_followups'] ?></div></div>
  <div class="adm-card"><div class="kpi-label">Converted (Won)</div><div class="kpi-value" style="color:#059669;"><?= $won ?></div></div>
  <div class="adm-card"><div class="kpi-label">Lost Leads</div><div class="kpi-value" style="color:#DC2626;"><?= (int)$stats['lost_leads'] ?></div></div>
  <div class="adm-card"><div class="kpi-label">Conversion Rate</div><div class="kpi-value" style="color:#4F46E5;"><?= e((string)$convRate) ?>%</div></div>
  <div class="adm-card"><div class="kpi-label">Official Products</div><div class="kpi-value">4</div></div>
</div>

<div class="adm-card" style="margin-bottom:24px;">
  <h2 style="margin:0 0 14px;font-size:1.05rem;">Monthly Lead Trends (Last 6 Months)</h2>
  <div style="position:relative;height:220px;"><canvas id="monthlyTrendChart"></canvas></div>
</div>

<div class="adm-grid-2" style="margin-bottom:24px;">
  <div class="adm-card">
    <h2 style="margin:0 0 14px;font-size:1.05rem;">Lead Pipeline Distribution</h2>
    <div style="position:relative;height:250px;"><canvas id="pipelineChart"></canvas></div>
  </div>
  <div class="adm-card">
    <h2 style="margin:0 0 14px;font-size:1.05rem;">Enquiries by Official Product</h2>
    <div style="position:relative;height:250px;"><canvas id="productChart"></canvas></div>
  </div>
</div>

<div class="adm-grid-2">
  <div class="adm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h2 style="margin:0;font-size:1.05rem;">Recent Leads</h2>
      <a href="/admin/leads" style="font-size:0.84rem;color:#1D4ED8;font-weight:600;">View All &rarr;</a>
    </div>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Code</th><th>Name</th><th>Product</th><th>Status</th></tr></thead>
        <tbody>
          <?php if (empty($stats['recent_leads'])): ?>
            <tr><td colspan="4" style="color:var(--adm-muted);">No leads submitted yet.</td></tr>
          <?php else: ?>
            <?php foreach ($stats['recent_leads'] as $l): ?>
              <tr>
                <td><a href="/admin/leads/<?= (int)$l['id'] ?>" style="color:#1D4ED8;font-weight:600;"><?= e($l['lead_code']) ?></a></td>
                <td><?= e($l['full_name']) ?></td>
                <td><?= e($l['product_name'] ?? 'General') ?></td>
                <td><span class="badge badge-<?= e($l['status']) ?>"><?= e(App\Services\AdminDataService::LEAD_STATUSES[$l['status']] ?? $l['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="adm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h2 style="margin:0;font-size:1.05rem;">Recent Audit Activity</h2>
      <a href="/admin/audit-logs" style="font-size:0.84rem;color:#1D4ED8;font-weight:600;">Full Log &rarr;</a>
    </div>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Event</th><th>Summary</th><th>Time</th></tr></thead>
        <tbody>
          <?php foreach ($stats['recent_audit'] as $a): ?>
            <tr>
              <td><span class="badge"><?= e($a['event_type']) ?></span></td>
              <td><?= e($a['summary']) ?></td>
              <td style="color:var(--adm-muted);font-size:0.8rem;"><?= e($a['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function() {
  if (typeof Chart === 'undefined') return;
  const trendLabels = <?= json_encode(array_column($stats['monthly_trends'] ?? [], 'label')) ?>;
  const trendData = <?= json_encode(array_column($stats['monthly_trends'] ?? [], 'count')) ?>;
  const trendEl = document.getElementById('monthlyTrendChart');
  if (trendEl) {
    new Chart(trendEl, {
      type: 'line',
      data: {
        labels: trendLabels,
        datasets: [{
          label: 'Monthly Enquiries',
          data: trendData,
          borderColor: '#1D4ED8',
          backgroundColor: 'rgba(29, 78, 216, 0.12)',
          fill: true,
          tension: 0.35,
          pointRadius: 4,
          pointBackgroundColor: '#1D4ED8'
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }

  const statusLabels = <?= json_encode(array_values(App\Services\AdminDataService::LEAD_STATUSES)) ?>;
  const statusData = <?= json_encode(array_values($stats['status_counts'])) ?>;
  new Chart(document.getElementById('pipelineChart'), {
    type: 'bar',
    data: { labels: statusLabels, datasets: [{ label: 'Leads', data: statusData, backgroundColor: '#1D4ED8', borderRadius: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
  });

  const prodLabels = <?= json_encode(array_column($stats['product_counts'], 'product_name')) ?>;
  const prodData = <?= json_encode(array_map('intval', array_column($stats['product_counts'], 'cnt'))) ?>;
  const hasProdData = prodData.length > 0;
  new Chart(document.getElementById('productChart'), {
    type: 'doughnut',
    data: {
      labels: hasProdData ? prodLabels : ['No Enquiries Yet'],
      datasets: [{ data: hasProdData ? prodData : [1], backgroundColor: hasProdData ? ['#1D4ED8','#0284C7','#0F766E','#4F46E5','#94A3B8'] : ['#E2E8F0'] }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
  });
})();
</script>
