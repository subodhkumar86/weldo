<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $instance = null;
    private static string $activeDriver = 'none';

    public static function driver(): string
    {
        return self::$activeDriver;
    }

    public static function connect(array $config): ?PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $driver = $config['driver'] ?? 'mysql';

        if ($driver === 'mysql' && !empty($config['pass']) && $config['pass'] !== 'CHANGE_ME_STRONG_PASSWORD') {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'] ?? '127.0.0.1',
                (int)($config['port'] ?? 3306),
                $config['name'] ?? 'weldo_website',
                $config['charset'] ?? 'utf8mb4'
            );

            try {
                self::$instance = new PDO($dsn, $config['user'] ?? '', $config['pass'] ?? '', [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                self::$activeDriver = 'mysql';
                return self::$instance;
            } catch (PDOException $e) {
                error_log('[WELDO DB] MySQL connection failed, falling back to local SQLite: ' . $e->getMessage());
            }
        }

        // Local SQLite fallback for zero-config local development & testing
        $sqlitePath = $config['sqlite_path'] ?? (BASE_PATH . '/storage/weldo_local.sqlite');
        $dir = dirname($sqlitePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $isNew = !is_file($sqlitePath) || filesize($sqlitePath) === 0;
            self::$instance = new PDO('sqlite:' . $sqlitePath, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$instance->exec('PRAGMA foreign_keys = ON;');
            self::$activeDriver = 'sqlite';

            if ($isNew) {
                self::bootstrapSqlite(self::$instance);
            } else {
                self::$instance->exec("
                    CREATE TABLE IF NOT EXISTS website_users (
                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                        full_name TEXT NOT NULL,
                        business_name TEXT,
                        phone TEXT,
                        email TEXT NOT NULL UNIQUE,
                        password_hash TEXT NOT NULL,
                        is_active INTEGER NOT NULL DEFAULT 1,
                        last_login_at TEXT,
                        created_at TEXT DEFAULT CURRENT_TIMESTAMP
                    );
                    CREATE TABLE IF NOT EXISTS website_users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                business_name TEXT,
                phone TEXT,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                is_active INTEGER NOT NULL DEFAULT 1,
                last_login_at TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS testimonials (
                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                        client_name TEXT NOT NULL,
                        company_name TEXT NOT NULL,
                        role_title TEXT,
                        quote TEXT NOT NULL,
                        product_id INTEGER,
                        is_published INTEGER NOT NULL DEFAULT 1,
                        sort_order INTEGER NOT NULL DEFAULT 0
                    );
                    CREATE TABLE IF NOT EXISTS media_library (
                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                        file_name TEXT NOT NULL,
                        file_path TEXT NOT NULL,
                        mime_type TEXT NOT NULL,
                        file_size INTEGER NOT NULL,
                        alt_text TEXT,
                        uploaded_by INTEGER,
                        created_at TEXT DEFAULT CURRENT_TIMESTAMP
                    );
                ");
                self::seedDemoWebsiteUser(self::$instance);
            }

            return self::$instance;
        } catch (PDOException $e) {
            error_log('[WELDO DB] SQLite connection failed: ' . $e->getMessage());
            return null;
        }
    }

    private static function bootstrapSqlite(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS roles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL,
                description TEXT
            );
            CREATE TABLE IF NOT EXISTS admin_users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                role_id INTEGER NOT NULL,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                phone TEXT,
                password_hash TEXT NOT NULL,
                is_active INTEGER NOT NULL DEFAULT 1,
                last_login_at TEXT,
                last_login_ip TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS login_attempts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT NOT NULL,
                ip_address TEXT NOT NULL,
                succeeded INTEGER NOT NULL DEFAULT 0,
                attempted_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                name TEXT NOT NULL,
                short_name TEXT NOT NULL,
                tagline TEXT NOT NULL,
                category_label TEXT NOT NULL,
                accent_color TEXT NOT NULL DEFAULT '#1D4ED8',
                icon_key TEXT NOT NULL DEFAULT 'billing',
                summary TEXT NOT NULL,
                description TEXT NOT NULL,
                is_featured INTEGER NOT NULL DEFAULT 1,
                is_published INTEGER NOT NULL DEFAULT 1,
                sort_order INTEGER NOT NULL DEFAULT 0,
                seo_title TEXT,
                seo_description TEXT,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS pricing_plans (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER NOT NULL,
                tier_slug TEXT NOT NULL,
                plan_name TEXT NOT NULL,
                annual_price_inr REAL NOT NULL,
                billing_cycle TEXT NOT NULL DEFAULT 'year',
                intended_for TEXT NOT NULL,
                user_limit_label TEXT NOT NULL DEFAULT 'Confirm with Sales (CMS Editable)',
                user_limit_verified INTEGER NOT NULL DEFAULT 0,
                extra_user_note TEXT DEFAULT 'Configurable in Admin CMS',
                is_highlighted INTEGER NOT NULL DEFAULT 0,
                is_published INTEGER NOT NULL DEFAULT 1,
                sort_order INTEGER NOT NULL DEFAULT 0,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(product_id, tier_slug)
            );
            CREATE TABLE IF NOT EXISTS pricing_comparison_rows (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER NOT NULL,
                feature_group TEXT NOT NULL DEFAULT 'Commercial Terms',
                feature_label TEXT NOT NULL,
                starter_value TEXT NOT NULL,
                professional_value TEXT NOT NULL,
                enterprise_value TEXT NOT NULL,
                is_verified INTEGER NOT NULL DEFAULT 0,
                sort_order INTEGER NOT NULL DEFAULT 0
            );
            CREATE TABLE IF NOT EXISTS promotions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                code TEXT NOT NULL UNIQUE,
                title TEXT NOT NULL,
                badge_text TEXT NOT NULL DEFAULT '10% Instant Discount',
                description TEXT NOT NULL,
                discount_percent REAL NOT NULL DEFAULT 10.0,
                applicable_product_ids TEXT,
                valid_from TEXT,
                valid_until TEXT,
                terms_note TEXT,
                is_active INTEGER NOT NULL DEFAULT 1,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS leads (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                lead_code TEXT NOT NULL UNIQUE,
                form_type TEXT NOT NULL DEFAULT 'general',
                full_name TEXT NOT NULL,
                business_name TEXT,
                phone TEXT NOT NULL,
                email TEXT NOT NULL,
                location TEXT,
                product_id INTEGER,
                plan_tier TEXT,
                industry_name TEXT,
                business_size TEXT,
                requirements TEXT,
                enquiry_source TEXT DEFAULT 'website',
                source_url TEXT,
                is_duplicate INTEGER NOT NULL DEFAULT 0,
                duplicate_of_lead_id INTEGER,
                status TEXT NOT NULL DEFAULT 'new',
                assigned_to INTEGER,
                next_followup_at TEXT,
                ip_address TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS demo_requests (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                lead_id INTEGER NOT NULL,
                preferred_date TEXT,
                preferred_slot TEXT,
                demo_mode TEXT NOT NULL DEFAULT 'online',
                demo_status TEXT NOT NULL DEFAULT 'requested',
                meeting_link TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS lead_notes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                lead_id INTEGER NOT NULL,
                admin_user_id INTEGER,
                note TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS lead_activities (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                lead_id INTEGER NOT NULL,
                admin_user_id INTEGER,
                action TEXT NOT NULL,
                details TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS faqs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER,
                scope TEXT NOT NULL DEFAULT 'general',
                question TEXT NOT NULL,
                answer TEXT NOT NULL,
                sort_order INTEGER NOT NULL DEFAULT 0,
                is_published INTEGER NOT NULL DEFAULT 1
            );
            CREATE TABLE IF NOT EXISTS blog_posts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                category_name TEXT NOT NULL DEFAULT 'Business Software',
                title TEXT NOT NULL,
                excerpt TEXT,
                content TEXT NOT NULL,
                tags TEXT,
                status TEXT NOT NULL DEFAULT 'published',
                published_at TEXT DEFAULT CURRENT_TIMESTAMP,
                seo_title TEXT,
                seo_description TEXT,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS website_settings (
                setting_key TEXT PRIMARY KEY,
                setting_value TEXT,
                setting_group TEXT NOT NULL DEFAULT 'general',
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS website_users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                business_name TEXT,
                phone TEXT,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                is_active INTEGER NOT NULL DEFAULT 1,
                last_login_at TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS testimonials (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                client_name TEXT NOT NULL,
                company_name TEXT NOT NULL,
                role_title TEXT,
                quote TEXT NOT NULL,
                product_id INTEGER,
                is_published INTEGER NOT NULL DEFAULT 1,
                sort_order INTEGER NOT NULL DEFAULT 0
            );
            CREATE TABLE IF NOT EXISTS media_library (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                file_name TEXT NOT NULL,
                file_path TEXT NOT NULL,
                mime_type TEXT NOT NULL,
                file_size INTEGER NOT NULL,
                alt_text TEXT,
                uploaded_by INTEGER,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE IF NOT EXISTS audit_logs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                admin_user_id INTEGER,
                event_type TEXT NOT NULL,
                entity_type TEXT,
                entity_id TEXT,
                summary TEXT NOT NULL,
                ip_address TEXT,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // Seed Roles
        $roles = [
            ['super_admin', 'Super Admin', 'Full system access'],
            ['website_admin', 'Website Administrator', 'Manage products, pricing, CMS, and settings'],
            ['sales_manager', 'Sales Manager', 'Manage all leads, demos, and exports'],
            ['sales_executive', 'Sales Executive', 'Manage assigned leads and follow-ups'],
            ['content_manager', 'Content Manager', 'Manage blog posts and FAQs'],
        ];
        $stmt = $pdo->prepare('INSERT OR IGNORE INTO roles (slug, name, description) VALUES (?, ?, ?)');
        foreach ($roles as $r) {
            $stmt->execute($r);
        }

        // Seed default Super Admin (admin@weldo.in / WeldoAdmin@2026 — change on production)
        $adminHash = password_hash('WeldoAdmin@2026', PASSWORD_DEFAULT);
        $pdo->prepare('INSERT OR IGNORE INTO admin_users (role_id, full_name, email, phone, password_hash, is_active) VALUES (1, ?, ?, ?, ?, 1)')
            ->execute(['WELDO Super Admin', 'admin@weldo.in', '+91 00000 00000', $adminHash]);

        self::seedDemoWebsiteUser($pdo);

        // Seed Official 4 Products from config/catalogue.php
        $catalogue = require BASE_PATH . '/config/catalogue.php';
        $pStmt = $pdo->prepare('INSERT OR IGNORE INTO products (id, slug, name, short_name, tagline, category_label, accent_color, icon_key, summary, description, sort_order, seo_title, seo_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $planStmt = $pdo->prepare('INSERT OR IGNORE INTO pricing_plans (product_id, tier_slug, plan_name, annual_price_inr, intended_for, user_limit_label, user_limit_verified, is_highlighted, sort_order) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?)');
        $rowStmt = $pdo->prepare('INSERT INTO pricing_comparison_rows (product_id, feature_group, feature_label, starter_value, professional_value, enterprise_value, is_verified, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');

        foreach ($catalogue['products'] as $idx => $p) {
            $pStmt->execute([
                $p['id'], $p['slug'], $p['name'], $p['name'], $p['tagline'], $p['category'],
                $p['accent'], $p['slug'], $p['summary'], $p['summary'], $idx + 1,
                $p['name'] . ' — Annual Cloud Software | WELDO',
                $p['tagline'] . ' ' . $p['summary'],
            ]);
            foreach ($p['plans'] as $pIdx => $plan) {
                $planStmt->execute([
                    $p['id'], $plan['tier'], $plan['name'], $plan['price'],
                    $plan['intended_for'], $plan['user_limit'], !empty($plan['highlighted']) ? 1 : 0, $pIdx + 1,
                ]);
            }
            $defaultRows = [
                ['Commercial Terms', 'Deployment Model', '100% Cloud-Based', '100% Cloud-Based', '100% Cloud-Based', 1, 1],
                ['Commercial Terms', 'Installation Charges', 'No Separate Charges', 'No Separate Charges', 'No Separate Charges', 1, 2],
                ['Commercial Terms', 'Estimated Installation Time', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', '~2 Days (Subject to confirmation)', 1, 3],
                ['Commercial Terms', 'Payment Plan', '50% Before / 50% After Installation', '50% Before / 50% After Installation', '50% Before / 50% After Installation', 1, 4],
                ['Package Specifications', 'Included User Limit', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 5],
                ['Package Specifications', 'Package Module Inclusions', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 6],
                ['Package Specifications', 'Onboarding & Support Scope', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 'Confirm with Sales / CMS Editable', 0, 7],
            ];
            foreach ($defaultRows as $dr) {
                $rowStmt->execute(array_merge([$p['id']], $dr));
            }
        }

        // Seed 10% Selected-Product Promotional Offer
        $pdo->prepare('INSERT OR IGNORE INTO promotions (code, title, badge_text, description, discount_percent, applicable_product_ids, valid_from, valid_until, terms_note, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)')
            ->execute([
                'WELDO10',
                '10% Instant Discount on Selected Cloud Software',
                '10% Instant Discount',
                'Enjoy a 10% instant discount on selected WELDO annual cloud software products. Confirm eligibility with our sales team during your demo or enquiry.',
                10.0,
                json_encode([1, 2]),
                date('Y-m-d'),
                date('Y-m-d', strtotime('+90 days')),
                'Applicable on selected products only. Not applied automatically to every product or plan.',
            ]);

        // Seed Settings
        $settings = [
            ['site_name', 'WELDO', 'brand'],
            ['site_tagline', 'Smart Software. Better Business.', 'brand'],
            ['customer_login_url', 'https://panel.weldo.in', 'brand'],
            ['company_email', 'sales@weldo.in', 'contact'],
            ['support_email', 'support@weldo.in', 'contact'],
            ['company_phone', '+91 00000 00000', 'contact'],
            ['whatsapp_number', '', 'contact'],
            ['company_address', 'India — Update office address in Admin Settings', 'contact'],
        ];
        $sStmt = $pdo->prepare('INSERT OR IGNORE INTO website_settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)');
        foreach ($settings as $s) {
            $sStmt->execute($s);
        }

        // Seed FAQs
        $faqs = [
            [null, 'general', 'Are all WELDO software products cloud-based?', 'Yes. All four official WELDO software solutions operate on a 100% cloud-based annual subscription model with no on-premise server setup required.', 1],
            [null, 'pricing', 'Are there any separate installation charges?', 'No. WELDO charges zero separate installation fees. Installation takes approximately two days, subject to confirmation and your business requirements.', 2],
            [null, 'pricing', 'How does the 50/50 payment plan work?', 'WELDO follows a flexible payment plan: 50% payment before installation and the remaining 50% after installation is complete.', 3],
            [null, 'pricing', 'Which products are eligible for the 10% instant discount?', 'The 10% instant discount applies to selected products only, as configured in our current promotional offer. It is not applied automatically to every product or plan.', 4],
            [null, 'general', 'Where do existing WELDO customers sign in?', 'Existing customers can access their live application directly at https://panel.weldo.in via the Customer Login link in the top bar.', 5],
        ];
        $fStmt = $pdo->prepare('INSERT INTO faqs (product_id, scope, question, answer, sort_order, is_published) VALUES (?, ?, ?, ?, ?, 1)');
        foreach ($faqs as $f) {
            $fStmt->execute($f);
        }

        // Seed Blog Posts
        $posts = [
            [
                'why-cloud-billing-replaces-manual-spreadsheets',
                'Billing & Accounts',
                'Why Growing Businesses Move from Manual Spreadsheets to Cloud Billing & Account CRM',
                'Discover how centralizing customer billing and account history in the cloud eliminates reconciliation delays and improves daily clarity.',
                "Manual spreadsheets often work in the early days of a business, but as customer volume grows, scattered files lead to billing delays, missed follow-ups, and unclear account balances.\n\nWELDO Billing & Account CRM provides a 100% cloud-based workspace where billing, customer profiles, and account tracking stay organized under one roof — with annual subscriptions starting at ₹5,000/year and zero installation charges.",
                'billing,cloud software,accounts',
            ],
            [
                'choosing-between-starter-professional-enterprise-cloud-plans',
                'Buying Guide',
                'How to Choose Between Starter, Professional, and Enterprise Cloud Subscriptions',
                'A practical guide to evaluating your team size, operational volume, and onboarding goals before selecting an annual WELDO software plan.',
                "Selecting the right software tier depends on your current operational stage and near-term growth plans.\n\nStarter plans are built for small businesses establishing structured cloud workflows. Professional plans support growing multi-member teams, while Enterprise plans are designed for established organizations requiring broader scale and tailored configuration. Our team helps you confirm exact package specifications during your free demo.",
                'pricing,guide,saas',
            ],
            [
                'bringing-inventory-and-manufacturing-visibility-into-one-system',
                'Operations & ERP',
                'Bringing Inventory Tracking and Manufacturing Coordination Into One Cloud ERP',
                'Learn how unified cloud visibility helps manufacturing and trading teams reduce stock discrepancies and plan production with confidence.',
                "Disconnected stock sheets and floor registers make it difficult to know what is available, what is in progress, and what needs replenishment.\n\nWELDO Inventory & Manufacturing ERP helps businesses track, manage, and grow their inventory with a structured annual cloud subscription and an estimated two-day installation timeline.",
                'inventory,manufacturing,erp',
            ],
        ];
        $bStmt = $pdo->prepare('INSERT OR IGNORE INTO blog_posts (slug, category_name, title, excerpt, content, tags, status) VALUES (?, ?, ?, ?, ?, ?, "published")');
        foreach ($posts as $bp) {
            $bStmt->execute($bp);
        }
    }

    private static function seedDemoWebsiteUser(PDO $pdo): void
    {
        $demoHash = password_hash('WeldoDemo@2026', PASSWORD_DEFAULT);
        $pdo->prepare('INSERT OR IGNORE INTO website_users (full_name, business_name, phone, email, password_hash, is_active) VALUES (?, ?, ?, ?, ?, 1)')
            ->execute(['Demo Business Owner', 'WELDO Demo Enterprises', '+91 98765 43210', 'demo@weldo.in', $demoHash]);
    }
}
