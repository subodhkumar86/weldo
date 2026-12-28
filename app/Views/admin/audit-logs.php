<div class="adm-card">
  <h2 style="margin:0 0 12px;font-size:1.1rem;">Security &amp; Administration Audit Trail</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>ID</th><th>Event</th><th>Admin</th><th>Entity</th><th>Summary</th><th>IP</th><th>Timestamp</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
          <tr>
            <td>#<?= (int)$log['id'] ?></td>
            <td><span class="badge"><?= e($log['event_type']) ?></span></td>
            <td><?= e($log['admin_name'] ?? 'System') ?></td>
            <td><?= e(($log['entity_type'] ?? '') . ($log['entity_id'] ? ' #' . $log['entity_id'] : '')) ?></td>
            <td><?= e($log['summary']) ?></td>
            <td style="font-size:0.8rem;color:var(--adm-muted);"><?= e($log['ip_address'] ?? '') ?></td>
            <td style="font-size:0.8rem;color:var(--adm-muted);"><?= e($log['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
