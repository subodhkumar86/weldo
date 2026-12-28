# WELDO.IN — Security, SEO & Quality Assurance Checklist

## 1. Official Catalogue & Commercial Governance Audit
- [x] Exactly **4 official software products** across the entire public site, sitemap, database, and Admin CMS:
  1. Billing & Account CRM (₹5,000 / ₹9,000 / ₹15,000 per year)
  2. Business CRM (₹6,000 / ₹10,000 / ₹17,000 per year)
  3. Inventory & Manufacturing ERP (₹10,000 / ₹18,000 / ₹30,000 per year)
  4. HRMS & Workforce Management (₹5,000 / ₹10,000 / ₹17,000 per year)
- [x] Zero unapproved products (no Restaurant, School, Hospital, Hotel, Gym, or Agricultural ERP).
- [x] Commercial terms accurately displayed: 100% Cloud-Based, ~2-day installation (subject to confirmation), No installation charges, 50% before / 50% after installation payment plan.
- [x] 10% instant discount applies to **selected products only** and is editable in `/admin/pricing`.
- [x] Unverified user limits / package inclusions are marked `Confirm with Sales / CMS Editable` rather than invented.
- [x] Customer Login links externally to `https://panel.weldo.in` without merging authentication.

## 2. Security Controls Implemented
- [x] `password_hash()` / `password_verify()` (never plaintext passwords)
- [x] PDO Prepared Statements with `ATTR_EMULATE_PREPARES => false`
- [x] Synchronizer CSRF tokens (`_weldo_csrf`) validated on every POST form (public + admin)
- [x] Output escaping via `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`
- [x] `HttpOnly`, `SameSite=Lax`, and auto-`Secure` session cookies + `session_regenerate_id(true)` on login/logout
- [x] Login throttling (`login_attempts` table, configurable max attempts & lockout window)
- [x] Server-side RBAC enforcement across 5 roles (`super_admin`, `website_admin`, `sales_manager`, `sales_executive`, `content_manager`)
- [x] Immutable `audit_logs` tracking logins, failed logins, product/pricing/promo edits, lead updates, user creation, and CSV exports
- [x] Sensitive config (`config/config.php`) and storage live outside `/public` document root

## 3. SEO & Technical Verification
- [x] Clean semantic URLs (`/products/{slug}`, `/industries/{slug}`, `/pricing`, `/blog/{slug}`)
- [x] Dynamic `<title>`, `<meta name="description">`, canonical `<link>`, Open Graph tags, JSON-LD Organization & SoftwareApplication schemas
- [x] Dynamic `/sitemap.xml` and `/robots.txt` (with `Disallow: /admin`)
