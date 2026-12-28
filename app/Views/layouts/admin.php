<?php
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'WELDO Admin') ?></title>
  <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        <div>
          <img src="/assets/img/weldo-logo-white.svg" alt="WELDO" height="28" style="margin-bottom:4px;">
          <div style="font-size:0.72rem;color:#7DD3FC;">Admin CMS &amp; Lead CRM</div>
        </div>
        <a href="/" target="_blank" style="font-size:0.75rem;color:#94A3B8;">Site &nearr;</a>
      </div>

      <ul class="admin-nav">
        <li><a href="/admin" class="<?= ($adminNav ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="/admin/leads" class="<?= ($adminNav ?? '') === 'leads' ? 'active' : '' ?>">Leads &amp; CRM Pipeline</a></li>
        <li><a href="/admin/members" class="<?= ($adminNav ?? '') === 'members' ? 'active' : '' ?>">Registered Members</a></li>
        <li><a href="/admin/demos" class="<?= ($adminNav ?? '') === 'demos' ? 'active' : '' ?>">Demo Requests</a></li>
        <li><a href="/admin/pricing" class="<?= ($adminNav ?? '') === 'pricing' ? 'active' : '' ?>">Pricing &amp; 10% Promo</a></li>
        <li><a href="/admin/products" class="<?= ($adminNav ?? '') === 'products' ? 'active' : '' ?>">Official Products (4)</a></li>
        <li><a href="/admin/faqs" class="<?= ($adminNav ?? '') === 'faqs' ? 'active' : '' ?>">FAQs CMS</a></li>
        <li><a href="/admin/testimonials" class="<?= ($adminNav ?? '') === 'testimonials' ? 'active' : '' ?>">Testimonials CMS</a></li>
        <li><a href="/admin/blog" class="<?= ($adminNav ?? '') === 'blog' ? 'active' : '' ?>">Blog &amp; Resources</a></li>
        <li><a href="/admin/media" class="<?= ($adminNav ?? '') === 'media' ? 'active' : '' ?>">Media Library</a></li>
        <li><a href="/admin/users" class="<?= ($adminNav ?? '') === 'users' ? 'active' : '' ?>">Users &amp; Roles</a></li>
        <li><a href="/admin/settings" class="<?= ($adminNav ?? '') === 'settings' ? 'active' : '' ?>">Website Settings</a></li>
        <li><a href="/admin/audit-logs" class="<?= ($adminNav ?? '') === 'audit' ? 'active' : '' ?>">Audit Logs</a></li>
      </ul>

      <div style="margin-top:auto;padding-top:16px;border-top:1px solid rgba(148,163,184,0.16);font-size:0.82rem;">
        <div style="color:#fff;font-weight:600;"><?= e($adminUser['full_name'] ?? 'Admin') ?></div>
        <div style="color:#94A3B8;margin-bottom:10px;"><?= e($adminUser['role_name'] ?? '') ?></div>
        <form method="POST" action="/admin/logout">
          <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
          <button type="submit" class="adm-btn adm-btn-outline" style="width:100%;">Sign Out</button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <h1 style="margin:0;font-size:1.25rem;color:var(--adm-navy);"><?= e($pageHeading ?? 'Dashboard') ?></h1>
        <div style="display:flex;align-items:center;gap:10px;font-size:0.84rem;color:var(--adm-muted);">
          <span>DB: <strong><?= e(strtoupper(App\Core\Database::driver())) ?></strong></span>
          <a href="/admin/leads/export" class="adm-btn adm-btn-outline">Export Leads CSV</a>
        </div>
      </header>

      <main class="admin-content">
        <?php if (!empty($flash)): ?>
          <div class="adm-flash <?= !empty($flash['error']) ? 'adm-flash-err' : '' ?>">
            <?= e($flash['message'] ?? $flash['error'] ?? '') ?>
          </div>
        <?php endif; ?>
        <?= $content ?>
      </main>
    </div>
  </div>
</body>
</html>
