<section class="hero-light" style="padding:52px 0 80px;">
  <div class="container" style="max-width:560px;">
    <div class="card" style="padding:34px;">
      <div style="text-align:center;margin-bottom:22px;">
        <img src="/assets/img/weldo-logo.svg" alt="WELDO" height="34" style="margin:0 auto 12px;">
        <h1 style="margin:0 0 6px;font-size:1.65rem;">Create Your WELDO Account</h1>
        <p style="margin:0;font-size:0.9rem;color:var(--ink-500);">Sign up in seconds to track demo bookings, pricing proposals, and cloud software enquiries.</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/signup" style="display:grid;gap:14px;">
        <input type="hidden" name="_weldo_csrf" value="<?= e(App\Core\Security::csrfToken()) ?>">
        <div class="form-grid">
          <div class="form-group">
            <label for="s_name">Full Name *</label>
            <input id="s_name" name="full_name" class="form-control" required placeholder="Your full name">
          </div>
          <div class="form-group">
            <label for="s_business">Business Name</label>
            <input id="s_business" name="business_name" class="form-control" placeholder="Company name">
          </div>
          <div class="form-group">
            <label for="s_phone">Phone / WhatsApp</label>
            <input id="s_phone" name="phone" type="tel" class="form-control" placeholder="+91 98XXX XXXXX">
          </div>
          <div class="form-group">
            <label for="s_email">Business Email *</label>
            <input id="s_email" name="email" type="email" class="form-control" required placeholder="name@company.com">
          </div>
          <div class="form-group">
            <label for="s_pass">Password (min 6 chars) *</label>
            <input id="s_pass" name="password" type="password" class="form-control" minlength="6" required placeholder="Create password">
          </div>
          <div class="form-group">
            <label for="s_confirm">Confirm Password *</label>
            <input id="s_confirm" name="password_confirm" type="password" class="form-control" minlength="6" required placeholder="Confirm password">
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:6px;">Create Account &rarr;</button>
      </form>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border-light);display:flex;justify-content:space-between;font-size:0.86rem;">
        <span>Already have an account? <a href="/login" style="color:var(--blue-700);font-weight:700;">Sign In</a></span>
        <a href="/login" style="color:var(--ink-500);">Use Demo Login &rarr;</a>
      </div>
    </div>
  </div>
</section>
