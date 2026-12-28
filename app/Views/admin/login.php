<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login — WELDO</title>
  <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#060E1A 0%,#112240 100%);padding:24px;">
  <div class="adm-card" style="width:100%;max-width:420px;padding:32px;">
    <div style="text-align:center;margin-bottom:24px;">
      <img src="/assets/img/weldo-logo.svg" alt="WELDO" height="36" style="margin:0 auto 10px;">
      <h1 style="margin:0;font-size:1.35rem;color:#0A1628;">WELDO Administration</h1>
      <p style="margin:4px 0 0;font-size:0.86rem;color:#64748B;">Website CMS, Pricing Manager &amp; Lead CRM</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="adm-flash adm-flash-err"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- Visible Demo Admin Credentials for Reviewers -->
    <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:0.82rem;">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px;">
        <strong style="color:#1E40AF;">Demo Admin Credentials</strong>
        <button type="button" class="adm-btn adm-btn-primary" style="padding:4px 9px;font-size:0.74rem;" onclick="document.getElementById('email').value='admin@weldo.in';document.getElementById('password').value='WeldoAdmin@2026';">
          Auto-Fill
        </button>
      </div>
      <div style="color:#1E3A8A;line-height:1.55;">
        <strong>ID:</strong> <code>admin@weldo.in</code><br>
        <strong>Password:</strong> <code>WeldoAdmin@2026</code>
      </div>
    </div>

    <form method="POST" action="/admin/login" style="display:grid;gap:14px;">
      <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
      <div class="adm-field">
        <label for="email">Admin Email</label>
        <input id="email" name="email" type="email" class="adm-input" required placeholder="admin@weldo.in" autofocus>
      </div>
      <div class="adm-field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="adm-input" required placeholder="••••••••">
      </div>
      <button type="submit" class="adm-btn adm-btn-primary" style="padding:11px;margin-top:4px;">Sign In to Admin</button>
    </form>

    <div style="margin-top:20px;padding-top:16px;border-top:1px solid #E2E8F0;display:flex;justify-content:space-between;font-size:0.82rem;color:#64748B;">
      <a href="/">&larr; Public Website</a>
      <a href="https://panel.weldo.in" target="_blank" rel="noopener noreferrer">Customer Panel &nearr;</a>
    </div>
  </div>
</body>
</html>
