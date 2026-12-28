<section class="hero-light" style="padding:52px 0 80px;">
  <div class="container" style="max-width:520px;">
    <div class="card" style="padding:34px;">
      <div style="text-align:center;margin-bottom:22px;">
        <img src="/assets/img/weldo-logo.svg" alt="WELDO" height="34" style="margin:0 auto 12px;">
        <h1 style="margin:0 0 6px;font-size:1.65rem;">Welcome Back to WELDO</h1>
        <p style="margin:0;font-size:0.9rem;color:var(--ink-500);">Sign in to track your enquiries, demos, and cloud software plans.</p>
      </div>

      <!-- Visible Dummy Credentials Box for Easy Testing -->
      <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:12px;padding:14px 16px;margin-bottom:20px;font-size:0.84rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px;">
          <strong style="color:#1E40AF;">Demo Login Credentials (For Testing)</strong>
          <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('u_email').value='demo@weldo.in';document.getElementById('u_pass').value='WeldoDemo@2026';" style="padding:5px 10px;font-size:0.76rem;">
            Auto-Fill Demo
          </button>
        </div>
        <div style="color:#1E3A8A;line-height:1.6;">
          <strong>Email (ID):</strong> <code>demo@weldo.in</code><br>
          <strong>Password:</strong> <code>WeldoDemo@2026</code>
        </div>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/login" style="display:grid;gap:14px;">
        <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
        <div class="form-group">
          <label for="u_email">Email Address *</label>
          <input id="u_email" name="email" type="email" class="form-control" required placeholder="demo@weldo.in">
        </div>
        <div class="form-group">
          <label for="u_pass">Password *</label>
          <input id="u_pass" name="password" type="password" class="form-control" required placeholder="Enter your password">
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:4px;">Sign In &rarr;</button>
      </form>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border-light);display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;font-size:0.86rem;">
        <span>New to WELDO? <a href="/signup" style="color:var(--blue-700);font-weight:700;">Create Account</a></span>
        <a href="/admin/login" style="color:var(--ink-500);font-weight:600;">Admin Login &rarr;</a>
      </div>
      <div style="margin-top:10px;text-align:center;font-size:0.8rem;color:var(--ink-500);">
        Existing software subscriber? <a href="<?= e($settings['customer_login_url'] ?? 'https://panel.weldo.in') ?>" target="_blank" rel="noopener noreferrer" style="color:var(--blue-700);font-weight:600;">Open panel.weldo.in &nearr;</a>
      </div>
    </div>
  </div>
</section>
