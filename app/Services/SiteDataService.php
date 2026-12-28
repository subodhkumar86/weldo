<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class SiteDataService
{
    private ?PDO $pdo;
    private array $fallbackCatalogue;

    public function __construct(?PDO $pdo, array $fallbackCatalogue)
    {
        $this->pdo = $pdo;
        $this->fallbackCatalogue = $fallbackCatalogue;
    }

    public function getSettings(): array
    {
        $defaults = [
            'site_name' => 'WELDO',
            'site_tagline' => 'Smart Software. Better Business.',
            'customer_login_url' => 'https://panel.weldo.in',
            'company_email' => 'sales@weldo.in',
            'support_email' => 'support@weldo.in',
            'company_phone' => '+91 00000 00000',
            'whatsapp_number' => '',
            'company_address' => 'India',
        ];

        if (!$this->pdo) {
            return $defaults;
        }

        $rows = $this->pdo->query('SELECT setting_key, setting_value FROM website_settings')->fetchAll();
        foreach ($rows as $row) {
            $defaults[$row['setting_key']] = (string)$row['setting_value'];
        }
        return $defaults;
    }

    public function getCommercialTerms(): array
    {
        return $this->fallbackCatalogue['commercial_terms'];
    }

    public function getActivePromotion(): ?array
    {
        if (!$this->pdo) {
            $p = $this->fallbackCatalogue['promotion'] ?? null;
            return ($p && !empty($p['is_active'])) ? $p : null;
        }

        $stmt = $this->pdo->query('SELECT * FROM promotions WHERE is_active = 1 ORDER BY id ASC LIMIT 1');
        $promo = $stmt->fetch();
        if (!$promo) {
            return null;
        }

        $applicableIds = json_decode((string)($promo['applicable_product_ids'] ?? '[]'), true);
        if (!is_array($applicableIds)) {
            $applicableIds = [];
        }

        return [
            'id' => (int)$promo['id'],
            'code' => (string)$promo['code'],
            'badge' => (string)$promo['badge_text'],
            'title' => (string)$promo['title'],
            'description' => (string)$promo['description'],
            'discount_percent' => (float)$promo['discount_percent'],
            'applicable_product_ids' => array_map('intval', $applicableIds),
            'valid_from' => $promo['valid_from'] ?? null,
            'valid_until' => $promo['valid_until'] ?? null,
            'terms_note' => (string)($promo['terms_note'] ?? ''),
            'is_active' => (bool)$promo['is_active'],
        ];
    }

    public function getProducts(): array
    {
        $enriched = $this->getProductEnrichments();

        if (!$this->pdo) {
            $list = [];
            foreach ($this->fallbackCatalogue['products'] as $p) {
                $slug = $p['slug'];
                $list[] = array_merge($p, $enriched[$slug] ?? []);
            }
            return $list;
        }

        $products = $this->pdo->query('SELECT * FROM products WHERE is_published = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
        $planStmt = $this->pdo->prepare('SELECT * FROM pricing_plans WHERE product_id = ? AND is_published = 1 ORDER BY sort_order ASC');
        $rowStmt = $this->pdo->prepare('SELECT * FROM pricing_comparison_rows WHERE product_id = ? ORDER BY sort_order ASC, id ASC');

        $result = [];
        foreach ($products as $prod) {
            $pid = (int)$prod['id'];
            $slug = (string)$prod['slug'];
            $planStmt->execute([$pid]);
            $plansRaw = $planStmt->fetchAll();
            $plans = [];
            foreach ($plansRaw as $pl) {
                $plans[] = [
                    'id' => (int)$pl['id'],
                    'tier' => (string)$pl['tier_slug'],
                    'name' => (string)$pl['plan_name'],
                    'price' => (float)$pl['annual_price_inr'],
                    'intended_for' => (string)$pl['intended_for'],
                    'user_limit' => (string)$pl['user_limit_label'],
                    'user_limit_verified' => (bool)$pl['user_limit_verified'],
                    'highlighted' => (bool)$pl['is_highlighted'],
                ];
            }

            $rowStmt->execute([$pid]);
            $comparisonRows = $rowStmt->fetchAll();

            $extra = $enriched[$slug] ?? [];
            $result[] = array_merge([
                'id' => $pid,
                'slug' => $slug,
                'name' => (string)$prod['name'],
                'tagline' => (string)$prod['tagline'],
                'category' => (string)$prod['category_label'],
                'accent' => (string)$prod['accent_color'],
                'badge_bg' => $extra['badge_bg'] ?? '#EFF6FF',
                'summary' => (string)$prod['summary'],
                'description' => (string)$prod['description'],
                'seo_title' => (string)($prod['seo_title'] ?: $prod['name'] . ' | WELDO'),
                'seo_description' => (string)($prod['seo_description'] ?: $prod['summary']),
                'plans' => $plans,
                'comparison_rows' => $comparisonRows,
            ], $extra);
        }

        return $result;
    }

    public function getProductBySlug(string $slug): ?array
    {
        foreach ($this->getProducts() as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return null;
    }

    public function getFaqs(?int $productId = null): array
    {
        if (!$this->pdo) {
            return [];
        }
        if ($productId !== null) {
            $stmt = $this->pdo->prepare('SELECT * FROM faqs WHERE is_published = 1 AND (product_id = ? OR product_id IS NULL) ORDER BY sort_order ASC');
            $stmt->execute([$productId]);
            return $stmt->fetchAll();
        }
        return $this->pdo->query('SELECT * FROM faqs WHERE is_published = 1 ORDER BY sort_order ASC')->fetchAll();
    }

    public function getPublishedTestimonials(): array
    {
        if (!$this->pdo) {
            return [];
        }
        try {
            return $this->pdo->query('
                SELECT t.*, p.name AS product_name
                FROM testimonials t
                LEFT JOIN products p ON p.id = t.product_id
                WHERE t.is_published = 1
                ORDER BY t.sort_order ASC, t.id DESC
                LIMIT 6
            ')->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getBlogPosts(int $limit = 12): array
    {
        if (!$this->pdo) {
            return [];
        }
        $stmt = $this->pdo->prepare('SELECT * FROM blog_posts WHERE status = "published" ORDER BY published_at DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBlogPostBySlug(string $slug): ?array
    {
        if (!$this->pdo) {
            return null;
        }
        $stmt = $this->pdo->prepare('SELECT * FROM blog_posts WHERE slug = ? AND status = "published" LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getIndustries(): array
    {
        return [
            [
                'slug' => 'retail-and-trading',
                'name' => 'Retail & Trading Businesses',
                'headline' => 'Streamline Counter Billing, Customer Accounts & Stock Visibility',
                'summary' => 'Help retail stores and trading houses replace scattered registers with cloud billing, customer account tracking, and dependable inventory control.',
                'challenges' => [
                    'Manual billing errors and slow customer checkout or invoice preparation',
                    'Difficulty tracking recurring customer balances and account history',
                    'Inconsistent visibility across fast-moving and slow-moving stock items',
                    'Fragmented team coordination across billing desks and staff schedules',
                ],
                'workflow' => ['Customer Purchase / Order', 'Cloud Billing & Account Entry', 'Inventory Stock Update', 'Account Follow-Up & Summary'],
                'benefits' => [
                    'Faster, cleaner billing and organized customer account records',
                    'Clear visibility into stock levels without manual ledger hunting',
                    '100% cloud access for business owners from anywhere',
                ],
                'recommended_slugs' => ['billing-account-crm', 'inventory-manufacturing-erp', 'business-crm'],
            ],
            [
                'slug' => 'manufacturing',
                'name' => 'Manufacturing Units',
                'headline' => 'Coordinate Inventory, Manufacturing Operations & Workforce in the Cloud',
                'summary' => 'Designed for manufacturing businesses seeking structured control over raw materials, stock movement, customer billing, and workforce organization.',
                'challenges' => [
                    'Lack of unified visibility between material stock and production coordination',
                    'Manual tracking of B2B customer accounts, orders, and billing cycles',
                    'Disconnected workforce records across shifts, departments, and administrative staff',
                    'Delayed operational clarity for plant owners and managers',
                ],
                'workflow' => ['Material & Stock Tracking', 'Manufacturing Coordination', 'B2B Billing & Accounts', 'Workforce & People Management'],
                'benefits' => [
                    'Structured inventory and manufacturing-related operational tracking',
                    'Centralized customer billing and B2B relationship continuity',
                    'Organized employee and workforce management under one cloud brand',
                ],
                'recommended_slugs' => ['inventory-manufacturing-erp', 'billing-account-crm', 'hrms-workforce-management'],
            ],
            [
                'slug' => 'distribution-and-wholesale',
                'name' => 'Distribution & Wholesale',
                'headline' => 'Keep Dealer Accounts, Stock Movement & Relationship Follow-Ups Aligned',
                'summary' => 'Equip distributors and wholesalers with clear cloud systems for account billing, dealer CRM coordination, and multi-item inventory management.',
                'challenges' => [
                    'Managing high-frequency dealer billing and pending account statements',
                    'Coordinating repeat orders and customer relationship follow-ups across sales reps',
                    'Tracking stock availability accurately before confirming dispatch commitments',
                ],
                'workflow' => ['Dealer Enquiry in Business CRM', 'Stock Check in Inventory ERP', 'Invoice & Account Recording', 'Ongoing Dealer Relationship'],
                'benefits' => [
                    'Stronger dealer relationships with structured interaction records',
                    'Accurate inventory visibility supporting timely dispatch coordination',
                    'Predictable annual cloud subscription with zero installation charges',
                ],
                'recommended_slugs' => ['business-crm', 'billing-account-crm', 'inventory-manufacturing-erp'],
            ],
            [
                'slug' => 'service-businesses',
                'name' => 'Service & Consulting Businesses',
                'headline' => 'Organize Client Relationships, Account Billing & Growing Teams',
                'summary' => 'Built for agencies, service providers, and B2B firms that rely on dependable client follow-ups, clean account billing, and productive teams.',
                'challenges' => [
                    'Client enquiries slipping through spreadsheets, chats, and personal phones',
                    'Time-consuming manual tracking of client billing and account status',
                    'Growing people-management overhead as service teams expand',
                ],
                'workflow' => ['Client Enquiry Capture', 'Relationship & Follow-Up Management', 'Client Billing & Accounts', 'Team & Workforce Organization'],
                'benefits' => [
                    'Consistent customer relationship management across the entire team',
                    'Organized client billing and account visibility in one cloud workspace',
                    'Structured HRMS & Workforce Management for growing service teams',
                ],
                'recommended_slugs' => ['business-crm', 'billing-account-crm', 'hrms-workforce-management'],
            ],
        ];
    }

    public function getIndustryBySlug(string $slug): ?array
    {
        foreach ($this->getIndustries() as $ind) {
            if ($ind['slug'] === $slug) {
                return $ind;
            }
        }
        return null;
    }

    public function getSolutions(): array
    {
        return [
            [
                'slug' => 'billing-and-accounts',
                'name' => 'Billing & Account Automation',
                'headline' => 'Bring Clarity to Billing, Customers & Accounts',
                'summary' => 'Replace disconnected invoicing files with a 100% cloud-based billing and account CRM built for everyday reliability.',
                'product_slug' => 'billing-account-crm',
            ],
            [
                'slug' => 'customer-relationship-management',
                'name' => 'Customer Relationship Growth',
                'headline' => 'Build Stronger, Longer-Lasting Customer Relationships',
                'summary' => 'Centralize customer conversations, team follow-ups, and business coordination with WELDO Business CRM.',
                'product_slug' => 'business-crm',
            ],
            [
                'slug' => 'inventory-and-manufacturing',
                'name' => 'Inventory & Manufacturing Control',
                'headline' => 'Track, Manage & Grow Your Inventory Operations',
                'summary' => 'Gain dependable cloud visibility over stock and manufacturing-related workflows with WELDO Inventory & Manufacturing ERP.',
                'product_slug' => 'inventory-manufacturing-erp',
            ],
            [
                'slug' => 'workforce-and-hr',
                'name' => 'Workforce & People Productivity',
                'headline' => 'Manage Your People and Build Everyday Productivity',
                'summary' => 'Streamline employee organization and workforce coordination with WELDO HRMS & Workforce Management.',
                'product_slug' => 'hrms-workforce-management',
            ],
        ];
    }

    private function getProductEnrichments(): array
    {
        return [
            'billing-account-crm' => [
                'badge_bg' => '#EFF6FF',
                'problems' => [
                    'Scattered spreadsheets and paper registers make customer account tracking error-prone.',
                    'Slow invoice preparation and unclear billing history delay day-to-day collections.',
                    'Business owners lack a single cloud view of billing activity and customer accounts.',
                ],
                'capabilities' => [
                    ['title' => 'Cloud-Based Billing Workspace', 'detail' => 'Organize daily customer billing activities in a reliable, 100% cloud-based system accessible across your team.'],
                    ['title' => 'Customer & Account Organization', 'detail' => 'Keep customer contact profiles and account records structured in one centralized place.'],
                    ['title' => 'Operational Visibility', 'detail' => 'Review billing and account summaries without hunting through disconnected files.'],
                    ['title' => 'Guided 2-Day Cloud Onboarding', 'detail' => 'Fast setup (~2 days, subject to confirmation) with zero separate installation charges.'],
                ],
                'workflow' => ['Add Customer & Account', 'Create & Record Billing', 'Track Account Status', 'Review Business Summary'],
                'user_roles' => ['Business Owner / Director', 'Billing & Accounts Executive', 'Finance Coordinator'],
                'benefits' => [
                    'Simplifies billing and customer account management from day one.',
                    'Eliminates manual duplication across disconnected spreadsheets.',
                    'Predictable annual cloud pricing starting at ₹5,000/year.',
                ],
                'ui_preview' => [
                    'header' => 'Billing & Account CRM — Cloud Workspace',
                    'metrics' => ['100% Cloud Access', 'Centralized Customer Accounts', 'Annual Subscription Model'],
                ],
            ],
            'business-crm' => [
                'badge_bg' => '#F0F9FF',
                'problems' => [
                    'Customer enquiries scattered across phone calls and personal notes lead to missed opportunities.',
                    'Sales and relationship teams struggle to coordinate follow-ups consistently.',
                    'Lack of centralized customer history weakens long-term client retention.',
                ],
                'capabilities' => [
                    ['title' => 'Centralized Customer Directory', 'detail' => 'Maintain structured customer profiles and interaction context in one cloud system.'],
                    ['title' => 'Relationship & Follow-Up Coordination', 'detail' => 'Help teams stay aligned on customer conversations and timely follow-up actions.'],
                    ['title' => 'Business Team Collaboration', 'detail' => 'Share visibility across sales and client-facing staff so no relationship depends on memory alone.'],
                    ['title' => 'Scalable Cloud Tiers', 'detail' => 'Start with Starter and scale seamlessly to Professional or Enterprise as your team grows.'],
                ],
                'workflow' => ['Capture Customer Enquiry', 'Coordinate Team Follow-Up', 'Nurture Client Relationship', 'Grow Repeat Business'],
                'user_roles' => ['Business Owner', 'Sales Manager', 'Sales & Client Relationship Executive'],
                'benefits' => [
                    'Builds stronger, more consistent customer relationships.',
                    'Improves accountability and team coordination across enquiries.',
                    'Transparent annual cloud pricing starting at ₹6,000/year.',
                ],
                'ui_preview' => [
                    'header' => 'Business CRM — Relationship Workspace',
                    'metrics' => ['Unified Customer View', 'Team Follow-Up Clarity', 'Cloud-Native Access'],
                ],
            ],
            'inventory-manufacturing-erp' => [
                'badge_bg' => '#F0FDFA',
                'problems' => [
                    'Manual stock registers create blind spots between actual inventory and recorded counts.',
                    'Coordinating manufacturing-related operations alongside inventory movement is slow and fragmented.',
                    'Growing product lines outgrow ad-hoc spreadsheets, causing avoidable operational delays.',
                ],
                'capabilities' => [
                    ['title' => 'Structured Inventory Tracking', 'detail' => 'Track and manage stock records in a centralized cloud ERP designed for operational clarity.'],
                    ['title' => 'Manufacturing Operations Coordination', 'detail' => 'Support manufacturing-related workflows alongside inventory records in one unified environment.'],
                    ['title' => 'Growth-Ready Cloud Foundation', 'detail' => 'Scale from Starter to Professional and Enterprise plans as stock volume and units expand.'],
                    ['title' => 'Zero Separate Installation Fees', 'detail' => 'Approx. 2-day onboarding (subject to confirmation) with a 50/50 payment structure.'],
                ],
                'workflow' => ['Organize Stock & Materials', 'Track Inventory Movement', 'Coordinate Manufacturing Operations', 'Monitor Operational Growth'],
                'user_roles' => ['Plant / Operations Manager', 'Inventory Controller', 'Business Owner / Director'],
                'benefits' => [
                    'Brings discipline and visibility to inventory and manufacturing operations.',
                    'Reduces reliance on error-prone manual stock registers.',
                    'Annual cloud ERP plans starting at ₹10,000/year.',
                ],
                'ui_preview' => [
                    'header' => 'Inventory & Manufacturing ERP — Control Center',
                    'metrics' => ['Stock Visibility', 'Manufacturing Coordination', 'Cloud ERP Architecture'],
                ],
            ],
            'hrms-workforce-management' => [
                'badge_bg' => '#EEF2FF',
                'problems' => [
                    'Managing growing teams with scattered files slows down everyday HR administration.',
                    'Lack of centralized workforce records creates friction for managers and employees alike.',
                    'Manual coordination takes valuable time away from building team productivity.',
                ],
                'capabilities' => [
                    ['title' => 'Centralized People Records', 'detail' => 'Keep employee and workforce information organized securely in a 100% cloud-based platform.'],
                    ['title' => 'Workforce Coordination', 'detail' => 'Support structured people operations across departments and expanding teams.'],
                    ['title' => 'Productivity-Focused Administration', 'detail' => 'Reduce administrative clutter so HR and leadership can focus on people and performance.'],
                    ['title' => 'Flexible Annual Plans', 'detail' => 'Clear Starter, Professional, and Enterprise tiers with CMS-confirmed package scope.'],
                ],
                'workflow' => ['Onboard Workforce Profiles', 'Organize People Operations', 'Coordinate Team Administration', 'Support Everyday Productivity'],
                'user_roles' => ['HR Manager', 'Operations & Admin Lead', 'Business Owner'],
                'benefits' => [
                    'Creates a dependable cloud foundation for managing people.',
                    'Saves administrative time and improves workforce organization.',
                    'Annual cloud plans starting at ₹5,000/year with zero installation fees.',
                ],
                'ui_preview' => [
                    'header' => 'HRMS & Workforce Management — People Hub',
                    'metrics' => ['Organized People Records', 'Workforce Coordination', '100% Cloud Access'],
                ],
            ],
        ];
    }
}
