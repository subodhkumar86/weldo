-- ============================================================================
-- WELDO.IN — Official Seed Data (Strictly 4 Software Products & Official Pricing)
-- ============================================================================

SET NAMES utf8mb4;

-- 1. ROLES
INSERT INTO `roles` (`slug`, `name`, `description`) VALUES
('super_admin', 'Super Admin', 'Full system access including users, roles, security, and settings'),
('website_admin', 'Website Administrator', 'Manage products, pricing, CMS pages, and website settings'),
('sales_manager', 'Sales Manager', 'Manage all leads, assignments, pipeline, demos, and exports'),
('sales_executive', 'Sales Executive', 'Manage assigned leads, notes, and follow-up reminders'),
('content_manager', 'Content Manager', 'Manage blog posts, guides, FAQs, and CMS copy')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- 2. PERMISSIONS
INSERT INTO `permissions` (`slug`, `module`, `name`) VALUES
('dashboard.view', 'dashboard', 'View Admin Dashboard'),
('products.manage', 'products', 'Manage Official Products'),
('pricing.manage', 'pricing', 'Manage Pricing Plans & Promotions'),
('leads.view_all', 'crm', 'View All Leads & Enquiries'),
('leads.manage', 'crm', 'Update Leads, Status & Follow-ups'),
('leads.export', 'crm', 'Export Leads to CSV'),
('cms.manage', 'cms', 'Manage Pages, FAQs & Content'),
('blog.manage', 'blog', 'Manage Blog & Resources'),
('users.manage', 'users', 'Manage Admin Users & Roles'),
('settings.manage', 'settings', 'Manage Website Settings'),
('audit.view', 'audit', 'View Security Audit Logs')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Grant Super Admin all permissions
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p WHERE r.slug = 'super_admin';

-- 3. OFFICIAL 4 SOFTWARE PRODUCTS ONLY
INSERT INTO `products` (
    `id`, `slug`, `name`, `short_name`, `tagline`, `category_label`,
    `accent_color`, `icon_key`, `summary`, `description`,
    `is_featured`, `is_published`, `sort_order`, `seo_title`, `seo_description`
) VALUES
(
    1,
    'billing-account-crm',
    'Billing & Account CRM',
    'Billing & Account CRM',
    'Manage Billing, Customers & Accounts Easily.',
    'Billing & Accounting',
    '#1D4ED8',
    'billing',
    'A cloud-based billing and account management solution designed to help businesses streamline invoicing, customer account tracking, and financial coordination from one organized workspace.',
    'WELDO Billing & Account CRM brings customer billing and account records into a unified, 100% cloud-based platform. Designed for business owners and finance teams who want clarity over billing cycles, customer balances, and account history without scattered spreadsheets.',
    1, 1, 1,
    'Billing & Account CRM — Cloud Billing Software | WELDO',
    'Manage billing, customers & accounts easily with WELDO Billing & Account CRM. Annual cloud plans starting at ₹5,000/year with no installation charges.'
),
(
    2,
    'business-crm',
    'Business CRM',
    'Business CRM',
    'Build Stronger Customer Relationships.',
    'Customer Relationships',
    '#0284C7',
    'crm',
    'A cloud-based business CRM solution focused on customer relationship management, structured enquiry tracking, and team coordination so every business opportunity receives timely follow-up.',
    'WELDO Business CRM equips growing teams with a centralized system to manage customer interactions, coordinate follow-ups, and maintain lasting client relationships. Built for clarity and accountability across sales and service operations.',
    1, 1, 2,
    'Business CRM — Cloud Customer Relationship Software | WELDO',
    'Build stronger customer relationships with WELDO Business CRM. Annual cloud plans starting at ₹6,000/year with 2-day installation and zero installation fees.'
),
(
    3,
    'inventory-manufacturing-erp',
    'Inventory & Manufacturing ERP',
    'Inventory & Manufacturing ERP',
    'Track, Manage & Grow Your Inventory.',
    'Inventory & Operations',
    '#0F766E',
    'inventory',
    'A cloud-based inventory and manufacturing ERP solution that helps businesses maintain stock visibility, coordinate material movement, and support manufacturing-related operations with greater control.',
    'WELDO Inventory & Manufacturing ERP is engineered for businesses that need accurate inventory tracking alongside structured manufacturing and operational coordination. Replace manual registers with a centralized cloud system.',
    1, 1, 3,
    'Inventory & Manufacturing ERP — Cloud ERP Software | WELDO',
    'Track, manage & grow your inventory with WELDO Inventory & Manufacturing ERP. Annual cloud plans starting at ₹10,000/year.'
),
(
    4,
    'hrms-workforce-management',
    'HRMS & Workforce Management',
    'HRMS & Workforce',
    'Manage Your People, Build Productivity.',
    'People & Workforce',
    '#4F46E5',
    'hrms',
    'A cloud-based human resource and workforce management solution built to help organizations organize employee records, streamline people operations, and support everyday workforce productivity.',
    'WELDO HRMS & Workforce Management gives growing organizations a clear, structured cloud workspace for managing people and team coordination. Reduce administrative friction and keep workforce records organized in one place.',
    1, 1, 4,
    'HRMS & Workforce Management — Cloud HR Software | WELDO',
    'Manage your people and build productivity with WELDO HRMS & Workforce Management. Annual cloud plans starting at ₹5,000/year.'
)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `tagline` = VALUES(`tagline`),
    `summary` = VALUES(`summary`),
    `description` = VALUES(`description`);

-- 4. OFFICIAL ANNUAL PRICING PLANS (EXACT INR PRICES — DO NOT ALTER)
INSERT INTO `pricing_plans` (
    `product_id`, `tier_slug`, `plan_name`, `annual_price_inr`, `billing_cycle`,
    `intended_for`, `user_limit_label`, `user_limit_verified`, `is_highlighted`, `sort_order`
) VALUES
-- Billing & Account CRM: ₹5,000 / ₹9,000 / ₹15,000
(1, 'starter',      'Starter',      5000.00,  'year', 'Small businesses and solo operators starting cloud billing & account management', 'To be confirmed (Editable in CMS)', 0, 0, 1),
(1, 'professional', 'Professional', 9000.00,  'year', 'Growing businesses managing higher billing volume and multi-member account coordination', 'To be confirmed (Editable in CMS)', 0, 1, 2),
(1, 'enterprise',   'Enterprise',   15000.00, 'year', 'Established organizations requiring broader scale, custom configuration & priority onboarding', 'To be confirmed (Editable in CMS)', 0, 0, 3),

-- Business CRM: ₹6,000 / ₹10,000 / ₹17,000
(2, 'starter',      'Starter',      6000.00,  'year', 'Small sales teams organizing customer contacts and enquiries in one place', 'To be confirmed (Editable in CMS)', 0, 0, 1),
(2, 'professional', 'Professional', 10000.00, 'year', 'Growing businesses coordinating active customer pipelines and follow-up workflows', 'To be confirmed (Editable in CMS)', 0, 1, 2),
(2, 'enterprise',   'Enterprise',   17000.00, 'year', 'Multi-team organizations scaling customer relationship management across departments', 'To be confirmed (Editable in CMS)', 0, 0, 3),

-- Inventory & Manufacturing ERP: ₹10,000 / ₹18,000 / ₹30,000
(3, 'starter',      'Starter',      10000.00, 'year', 'Small units and traders establishing structured cloud inventory tracking', 'To be confirmed (Editable in CMS)', 0, 0, 1),
(3, 'professional', 'Professional', 18000.00, 'year', 'Growing manufacturing and distribution businesses coordinating stock & production workflows', 'To be confirmed (Editable in CMS)', 0, 1, 2),
(3, 'enterprise',   'Enterprise',   30000.00, 'year', 'Larger manufacturing and multi-unit enterprises needing comprehensive operational scale', 'To be confirmed (Editable in CMS)', 0, 0, 3),

-- HRMS & Workforce Management: ₹5,000 / ₹10,000 / ₹17,000
(4, 'starter',      'Starter',      5000.00,  'year', 'Small teams transitioning from manual employee registers to cloud workforce records', 'To be confirmed (Editable in CMS)', 0, 0, 1),
(4, 'professional', 'Professional', 10000.00, 'year', 'Expanding organizations streamlining day-to-day workforce coordination and HR workflows', 'To be confirmed (Editable in CMS)', 0, 1, 2),
(4, 'enterprise',   'Enterprise',   17000.00, 'year', 'Established companies managing larger teams with tailored HR configuration needs', 'To be confirmed (Editable in CMS)', 0, 0, 3)
ON DUPLICATE KEY UPDATE
    `annual_price_inr` = VALUES(`annual_price_inr`),
    `intended_for` = VALUES(`intended_for`);

-- 5. PRICING COMPARISON ROWS (VERIFIED COMMERCIAL TERMS + CMS-EDITABLE PACKAGE SPECS)
INSERT INTO `pricing_comparison_rows` (
    `product_id`, `feature_group`, `feature_label`,
    `starter_value`, `professional_value`, `enterprise_value`, `is_verified`, `sort_order`
) VALUES
-- Product 1
(1, 'Commercial Terms', 'Deployment Model', '100% Cloud-Based', '100% Cloud-Based', '100% Cloud-Based', 1, 1),
(1, 'Commercial Terms', 'Installation Charges', 'No Separate Charges', 'No Separate Charges', 'No Separate Charges', 1, 2),
(1, 'Commercial Terms', 'Estimated Installation Time', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', 1, 3),
(1, 'Commercial Terms', 'Payment Structure', '50% Before / 50% After Installation', '50% Before / 50% After Installation', '50% Before / 50% After Installation', 1, 4),
(1, 'Package Specifications', 'Included User Limit', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 5),
(1, 'Package Specifications', 'Package Module Inclusions', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 6),
(1, 'Package Specifications', 'Support & Onboarding Scope', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 7),

-- Product 2
(2, 'Commercial Terms', 'Deployment Model', '100% Cloud-Based', '100% Cloud-Based', '100% Cloud-Based', 1, 1),
(2, 'Commercial Terms', 'Installation Charges', 'No Separate Charges', 'No Separate Charges', 'No Separate Charges', 1, 2),
(2, 'Commercial Terms', 'Estimated Installation Time', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', 1, 3),
(2, 'Commercial Terms', 'Payment Structure', '50% Before / 50% After Installation', '50% Before / 50% After Installation', '50% Before / 50% After Installation', 1, 4),
(2, 'Package Specifications', 'Included User Limit', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 5),
(2, 'Package Specifications', 'Package Module Inclusions', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 6),
(2, 'Package Specifications', 'Support & Onboarding Scope', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 7),

-- Product 3
(3, 'Commercial Terms', 'Deployment Model', '100% Cloud-Based', '100% Cloud-Based', '100% Cloud-Based', 1, 1),
(3, 'Commercial Terms', 'Installation Charges', 'No Separate Charges', 'No Separate Charges', 'No Separate Charges', 1, 2),
(3, 'Commercial Terms', 'Estimated Installation Time', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', 1, 3),
(3, 'Commercial Terms', 'Payment Structure', '50% Before / 50% After Installation', '50% Before / 50% After Installation', '50% Before / 50% After Installation', 1, 4),
(3, 'Package Specifications', 'Included User Limit', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 5),
(3, 'Package Specifications', 'Package Module Inclusions', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 6),
(3, 'Package Specifications', 'Support & Onboarding Scope', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 7),

-- Product 4
(4, 'Commercial Terms', 'Deployment Model', '100% Cloud-Based', '100% Cloud-Based', '100% Cloud-Based', 1, 1),
(4, 'Commercial Terms', 'Installation Charges', 'No Separate Charges', 'No Separate Charges', 'No Separate Charges', 1, 2),
(4, 'Commercial Terms', 'Estimated Installation Time', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', 1, 3),
(4, 'Commercial Terms', 'Payment Structure', '50% Before / 50% After Installation', '50% Before / 50% After Installation', '50% Before / 50% After Installation', 1, 4),
(4, 'Package Specifications', 'Included User Limit', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 5),
(4, 'Package Specifications', 'Package Module Inclusions', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 6),
(4, 'Package Specifications', 'Support & Onboarding Scope', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 7);

-- 6. EDITABLE PROMOTIONAL OFFER (10% INSTANT DISCOUNT ON SELECTED PRODUCTS ONLY)
INSERT INTO `promotions` (
    `code`, `title`, `badge_text`, `description`, `discount_percent`,
    `applicable_product_ids`, `valid_from`, `valid_until`, `terms_note`, `is_active`
) VALUES (
    'WELDO10',
    '10% Instant Discount on Selected Cloud Software',
    '10% Instant Discount',
    'Enjoy a 10% instant discount on selected WELDO annual cloud subscriptions. Confirm eligibility with our sales team during your demo or subscription enquiry.',
    10.00,
    JSON_ARRAY(1, 2),
    CURDATE(),
    DATE_ADD(CURDATE(), INTERVAL 90 DAY),
    'Valid on selected products only. Discount is not automatically applied to every product or plan and is configurable by WELDO administration.',
    1
) ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- 7. WEBSITE SETTINGS
INSERT INTO `website_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'WELDO', 'brand'),
('site_tagline', 'Smart Software. Better Business.', 'brand'),
('site_url', 'https://weldo.in', 'brand'),
('customer_login_url', 'https://panel.weldo.in', 'brand'),
('company_email', 'sales@weldo.in', 'contact'),
('support_email', 'support@weldo.in', 'contact'),
('company_phone', '+91 00000 00000', 'contact'),
('whatsapp_number', '', 'contact'),
('company_address', 'India (Update full office address in Admin CMS)', 'contact'),
('commercial_cloud_note', '100% Cloud-Based Subscription Model', 'commercial'),
('commercial_install_time', 'Approximately 2 days (subject to confirmation and project requirements)', 'commercial'),
('commercial_install_fee', 'No separate installation charges', 'commercial'),
('commercial_payment_plan', '50% payment before installation and 50% after installation', 'commercial')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- 8. INITIAL FAQS
INSERT INTO `faqs` (`product_id`, `scope`, `question`, `answer`, `sort_order`, `is_published`) VALUES
(NULL, 'general', 'Are WELDO software products cloud-based?', 'Yes. All four WELDO software solutions operate on a 100% cloud-based annual subscription model so your team can access business operations reliably without heavy on-premise server setup.', 1, 1),
(NULL, 'pricing', 'Are there any separate installation charges?', 'No. WELDO does not charge separate installation fees. Installation typically takes approximately two days, subject to confirmation and your specific project requirements.', 2, 1),
(NULL, 'pricing', 'How does the payment plan work?', 'We offer a flexible payment plan: 50% payment before installation and the remaining 50% after installation is completed.', 3, 1),
(NULL, 'pricing', 'How does the 10% instant discount promotional offer work?', 'The 10% instant discount applies to selected products only, as configured by WELDO. It is not automatically applied to every product or plan. Contact our sales team to confirm applicable products and current validity.', 4, 1),
(NULL, 'general', 'Where do existing WELDO customers log in?', 'Existing customers can sign in directly through our dedicated application portal at https://panel.weldo.in using the Customer Login button in the top navigation.', 5, 1);
