<!-- Global Command Palette (Ctrl+K / Cmd+K) -->
<div class="weldo-modal-backdrop" data-cmd-palette hidden role="dialog" aria-modal="true" aria-label="Quick Search">
  <div class="weldo-modal-card" style="max-width:580px;padding:18px;">
    <div style="display:flex;align-items:center;gap:10px;padding-bottom:12px;border-bottom:1px solid var(--border-light);">
      <span style="color:var(--blue-700);font-weight:800;">&#128269;</span>
      <input type="search" class="form-control" style="border:0;box-shadow:none;padding:6px 4px;font-size:0.98rem;" placeholder="Jump to any product, pricing, quote generator, ROI calculator, or login..." data-cmd-input>
      <button type="button" class="btn btn-ghost btn-sm" data-cmd-close>ESC</button>
    </div>
    <div style="max-height:340px;overflow-y:auto;margin-top:10px;display:grid;gap:4px;" data-cmd-list>
      <a href="/products/billing-account-crm" class="cmd-item" data-cmd-text="billing account crm 5000 9000 15000 invoice"><strong>Billing &amp; Account CRM</strong><span>Starter ₹5,000/yr &middot; Manage Billing, Customers &amp; Accounts</span></a>
      <a href="/products/business-crm" class="cmd-item" data-cmd-text="business crm 6000 10000 17000 customer relationships"><strong>Business CRM</strong><span>Starter ₹6,000/yr &middot; Build Stronger Customer Relationships</span></a>
      <a href="/products/inventory-manufacturing-erp" class="cmd-item" data-cmd-text="inventory manufacturing erp 10000 18000 30000 stock"><strong>Inventory &amp; Manufacturing ERP</strong><span>Starter ₹10,000/yr &middot; Track, Manage &amp; Grow Your Inventory</span></a>
      <a href="/products/hrms-workforce-management" class="cmd-item" data-cmd-text="hrms workforce management 5000 10000 17000 people hr"><strong>HRMS &amp; Workforce Management</strong><span>Starter ₹5,000/yr &middot; Manage Your People, Build Productivity</span></a>
      <a href="/pricing" class="cmd-item" data-cmd-text="pricing annual plans 50 50 estimator discount"><strong>Annual Cloud Pricing &amp; 50/50 Estimator</strong><span>Compare all 4 official products &amp; 10% selected-product offer</span></a>
      <a href="/quote-generator" class="cmd-item" data-cmd-text="quote generator pdf proposal commercial quotation"><strong>Instant PDF Quotation Generator</strong><span>Create &amp; print a branded WELDO multi-product proposal</span></a>
      <a href="/roi-calculator" class="cmd-item" data-cmd-text="roi calculator daily cost savings per day"><strong>ROI &amp; Daily Cost Calculator</strong><span>See daily cost (~₹14/day) &amp; illustrative time savings</span></a>
      <a href="/compare" class="cmd-item" data-cmd-text="compare all 4 products side by side matrix"><strong>Side-by-Side Product Comparison</strong><span>Compare all 4 official WELDO products in one table</span></a>
      <a href="/book-demo" class="cmd-item" data-cmd-text="book demo walkthrough schedule"><strong>Book a Free Demo</strong><span>Schedule a guided walkthrough with WELDO</span></a>
      <a href="/login" class="cmd-item" data-cmd-text="login sign in demo account"><strong>Member Login (Demo Credentials Inside)</strong><span>demo@weldo.in / WeldoDemo@2026</span></a>
      <a href="/admin/login" class="cmd-item" data-cmd-text="admin panel cms crm dashboard"><strong>Admin CMS &amp; Lead CRM</strong><span>admin@weldo.in / WeldoAdmin@2026</span></a>
    </div>
  </div>
</div>

<!-- Smart WELDO Interactive Quick Assistant Widget -->
<div class="weldo-assistant" data-assistant>
  <div class="assistant-panel" data-assistant-panel hidden>
    <div style="background:var(--navy-950);color:#fff;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;">
      <div>
        <strong style="display:block;font-size:0.92rem;">WELDO Quick Assistant</strong>
        <span style="font-size:0.74rem;color:#7DD3FC;">Instant answers &middot; Official 4-Product Pricing</span>
      </div>
      <button type="button" data-assistant-toggle aria-label="Close assistant" style="background:transparent;border:0;color:#94A3B8;font-size:1.25rem;cursor:pointer;">&times;</button>
    </div>
    <div class="assistant-body" data-assistant-log>
      <div class="ast-bubble">
        Hello! Ask me anything about WELDO's 4 official cloud products, annual INR pricing, 50/50 payment plan, or ~2-day installation.
      </div>
    </div>
    <div class="assistant-chips">
      <button type="button" class="ast-chip" data-ast-q="pricing">All 4 Product Prices</button>
      <button type="button" class="ast-chip" data-ast-q="payment">50/50 Payment &amp; Setup</button>
      <button type="button" class="ast-chip" data-ast-q="discount">10% Instant Discount</button>
      <button type="button" class="ast-chip" data-ast-q="quote">Generate PDF Quote</button>
      <button type="button" class="ast-chip" data-open-demo-modal style="background:#EFF6FF;color:#1D4ED8;border-color:#BFDBFE;">Book Free Demo</button>
    </div>
  </div>
  <button type="button" class="assistant-fab" data-assistant-toggle aria-label="Open WELDO Quick Assistant">
    <span>&#128172;</span>
    <span class="fab-label">WELDO Help</span>
  </button>
</div>
