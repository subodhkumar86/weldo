<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class AdminDataService
{
    private ?PDO $pdo;

    public const LEAD_STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'demo_scheduled' => 'Demo Scheduled',
        'demo_completed' => 'Demo Completed',
        'proposal' => 'Proposal',
        'negotiation' => 'Negotiation',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getDashboardStats(): array
    {
        $stats = [
            'total_leads' => 0,
            'new_leads' => 0,
            'demo_requests' => 0,
            'pending_followups' => 0,
            'won_leads' => 0,
            'lost_leads' => 0,
            'status_counts' => array_fill_keys(array_keys(self::LEAD_STATUSES), 0),
            'product_counts' => [],
            'monthly_trends' => [],
            'recent_leads' => [],
            'recent_audit' => [],
        ];

        if (!$this->pdo) {
            return $stats;
        }

        $stats['total_leads'] = (int)$this->pdo->query('SELECT COUNT(*) FROM leads')->fetchColumn();
        $stats['new_leads'] = (int)$this->pdo->query('SELECT COUNT(*) FROM leads WHERE status = "new"')->fetchColumn();
        $stats['demo_requests'] = (int)$this->pdo->query('SELECT COUNT(*) FROM leads WHERE form_type = "demo"')->fetchColumn();
        $stats['pending_followups'] = (int)$this->pdo->query('SELECT COUNT(*) FROM leads WHERE next_followup_at IS NOT NULL AND next_followup_at != "" AND status NOT IN ("won","lost")')->fetchColumn();
        $stats['won_leads'] = (int)$this->pdo->query('SELECT COUNT(*) FROM leads WHERE status = "won"')->fetchColumn();
        $stats['lost_leads'] = (int)$this->pdo->query('SELECT COUNT(*) FROM leads WHERE status = "lost"')->fetchColumn();

        foreach ($this->pdo->query('SELECT status, COUNT(*) AS cnt FROM leads GROUP BY status')->fetchAll() as $r) {
            $stats['status_counts'][$r['status']] = (int)$r['cnt'];
        }

        $stats['product_counts'] = $this->pdo->query('
            SELECT COALESCE(p.name, "General / Unspecified") AS product_name, COUNT(l.id) AS cnt
            FROM leads l
            LEFT JOIN products p ON p.id = l.product_id
            GROUP BY product_name
            ORDER BY cnt DESC
        ')->fetchAll();

        // Monthly Lead Trends (last 6 months, compatible with both SQLite and MySQL)
        $months = [];
        for ($m = 5; $m >= 0; $m--) {
            $ym = date('Y-m', strtotime("-{$m} months"));
            $months[$ym] = ['label' => date('M Y', strtotime($ym . '-01')), 'count' => 0];
        }
        foreach ($this->pdo->query('SELECT substr(created_at, 1, 7) AS ym, COUNT(*) AS cnt FROM leads GROUP BY ym')->fetchAll() as $mr) {
            if (isset($months[$mr['ym']])) {
                $months[$mr['ym']]['count'] = (int)$mr['cnt'];
            }
        }
        $stats['monthly_trends'] = array_values($months);

        $stats['recent_leads'] = $this->pdo->query('
            SELECT l.*, p.name AS product_name
            FROM leads l
            LEFT JOIN products p ON p.id = l.product_id
            ORDER BY l.id DESC LIMIT 8
        ')->fetchAll();

        $stats['recent_audit'] = $this->pdo->query('
            SELECT a.*, u.full_name AS admin_name
            FROM audit_logs a
            LEFT JOIN admin_users u ON u.id = a.admin_user_id
            ORDER BY a.id DESC LIMIT 10
        ')->fetchAll();

        return $stats;
    }

    public function getLeads(array $filters = []): array
    {
        if (!$this->pdo) {
            return [];
        }

        $sql = 'SELECT l.*, p.name AS product_name, u.full_name AS assignee_name
                FROM leads l
                LEFT JOIN products p ON p.id = l.product_id
                LEFT JOIN admin_users u ON u.id = l.assigned_to
                WHERE 1=1';
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= ' AND l.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['form_type'])) {
            $sql .= ' AND l.form_type = ?';
            $params[] = $filters['form_type'];
        }
        if (!empty($filters['q'])) {
            $q = '%' . trim((string)$filters['q']) . '%';
            $sql .= ' AND (l.full_name LIKE ? OR l.business_name LIKE ? OR l.email LIKE ? OR l.phone LIKE ? OR l.lead_code LIKE ?)';
            array_push($params, $q, $q, $q, $q, $q);
        }

        $sql .= ' ORDER BY l.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getLeadById(int $id): ?array
    {
        if (!$this->pdo) {
            return null;
        }
        $stmt = $this->pdo->prepare('
            SELECT l.*, p.name AS product_name, u.full_name AS assignee_name
            FROM leads l
            LEFT JOIN products p ON p.id = l.product_id
            LEFT JOIN admin_users u ON u.id = l.assigned_to
            WHERE l.id = ?
            LIMIT 1
        ');
        $stmt->execute([$id]);
        $lead = $stmt->fetch();
        if (!$lead) {
            return null;
        }

        $nStmt = $this->pdo->prepare('SELECT n.*, u.full_name AS admin_name FROM lead_notes n LEFT JOIN admin_users u ON u.id = n.admin_user_id WHERE n.lead_id = ? ORDER BY n.id DESC');
        $nStmt->execute([$id]);
        $lead['notes'] = $nStmt->fetchAll();

        $aStmt = $this->pdo->prepare('SELECT a.*, u.full_name AS admin_name FROM lead_activities a LEFT JOIN admin_users u ON u.id = a.admin_user_id WHERE a.lead_id = ? ORDER BY a.id DESC');
        $aStmt->execute([$id]);
        $lead['activities'] = $aStmt->fetchAll();

        return $lead;
    }

    public function updateLead(int $id, array $data, int $adminId): void
    {
        if (!$this->pdo) {
            return;
        }
        $status = array_key_exists((string)($data['status'] ?? ''), self::LEAD_STATUSES) ? (string)$data['status'] : 'new';
        $assignedTo = !empty($data['assigned_to']) ? (int)$data['assigned_to'] : null;
        $followup = trim((string)($data['next_followup_at'] ?? '')) ?: null;

        $this->pdo->prepare('UPDATE leads SET status = ?, assigned_to = ?, next_followup_at = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?')
            ->execute([$status, $assignedTo, $followup, $id]);

        $this->pdo->prepare('INSERT INTO lead_activities (lead_id, admin_user_id, action, details) VALUES (?, ?, "lead_updated", ?)')
            ->execute([$id, $adminId, "Status set to {$status}" . ($followup ? ", follow-up: {$followup}" : '')]);

        $note = trim((string)($data['note'] ?? ''));
        if ($note !== '') {
            $this->pdo->prepare('INSERT INTO lead_notes (lead_id, admin_user_id, note) VALUES (?, ?, ?)')
                ->execute([$id, $adminId, $note]);
        }
    }

    public function getAllProductsWithPlans(): array
    {
        if (!$this->pdo) {
            return [];
        }
        $products = $this->pdo->query('SELECT * FROM products ORDER BY sort_order ASC, id ASC')->fetchAll();
        $planStmt = $this->pdo->prepare('SELECT * FROM pricing_plans WHERE product_id = ? ORDER BY sort_order ASC');
        $rowStmt = $this->pdo->prepare('SELECT * FROM pricing_comparison_rows WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
        foreach ($products as &$p) {
            $planStmt->execute([(int)$p['id']]);
            $p['plans'] = $planStmt->fetchAll();
            $rowStmt->execute([(int)$p['id']]);
            $p['comparison_rows'] = $rowStmt->fetchAll();
        }
        return $products;
    }

    public function updatePlan(int $planId, array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $price = max(0, (float)($data['annual_price_inr'] ?? 0));
        $intendedFor = trim((string)($data['intended_for'] ?? ''));
        $userLimit = trim((string)($data['user_limit_label'] ?? 'Confirm with Sales (CMS Editable)'));
        $verified = !empty($data['user_limit_verified']) ? 1 : 0;

        $this->pdo->prepare('UPDATE pricing_plans SET annual_price_inr = ?, intended_for = ?, user_limit_label = ?, user_limit_verified = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?')
            ->execute([$price, $intendedFor, $userLimit, $verified, $planId]);
    }

    public function updateComparisonRow(int $rowId, array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $this->pdo->prepare('UPDATE pricing_comparison_rows SET starter_value = ?, professional_value = ?, enterprise_value = ?, is_verified = ? WHERE id = ?')
            ->execute([
                trim((string)($data['starter_value'] ?? '')),
                trim((string)($data['professional_value'] ?? '')),
                trim((string)($data['enterprise_value'] ?? '')),
                !empty($data['is_verified']) ? 1 : 0,
                $rowId,
            ]);
    }

    public function getPromotion(): ?array
    {
        if (!$this->pdo) {
            return null;
        }
        $row = $this->pdo->query('SELECT * FROM promotions ORDER BY id ASC LIMIT 1')->fetch();
        if (!$row) {
            return null;
        }
        $ids = json_decode((string)($row['applicable_product_ids'] ?? '[]'), true);
        $row['applicable_product_ids_array'] = is_array($ids) ? array_map('intval', $ids) : [];
        return $row;
    }

    public function updatePromotion(int $id, array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $selectedIds = array_map('intval', (array)($data['applicable_product_ids'] ?? []));
        $this->pdo->prepare('
            UPDATE promotions
            SET title = ?, badge_text = ?, description = ?, discount_percent = ?,
                applicable_product_ids = ?, valid_from = ?, valid_until = ?, terms_note = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ')->execute([
            trim((string)($data['title'] ?? '')),
            trim((string)($data['badge_text'] ?? '10% Instant Discount')),
            trim((string)($data['description'] ?? '')),
            (float)($data['discount_percent'] ?? 10),
            json_encode(array_values($selectedIds)),
            trim((string)($data['valid_from'] ?? '')) ?: null,
            trim((string)($data['valid_until'] ?? '')) ?: null,
            trim((string)($data['terms_note'] ?? '')),
            !empty($data['is_active']) ? 1 : 0,
            $id,
        ]);
    }

    public function updateProduct(int $id, array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $this->pdo->prepare('
            UPDATE products
            SET tagline = ?, summary = ?, description = ?, seo_title = ?, seo_description = ?, is_published = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ')->execute([
            trim((string)($data['tagline'] ?? '')),
            trim((string)($data['summary'] ?? '')),
            trim((string)($data['description'] ?? '')),
            trim((string)($data['seo_title'] ?? '')),
            trim((string)($data['seo_description'] ?? '')),
            !empty($data['is_published']) ? 1 : 0,
            $id,
        ]);
    }

    public function getAdminUsers(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('
            SELECT u.*, r.name AS role_name, r.slug AS role_slug
            FROM admin_users u
            JOIN roles r ON r.id = u.role_id
            ORDER BY u.id ASC
        ')->fetchAll();
    }

    public function getRoles(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll();
    }

    public function createAdminUser(array $data): array
    {
        if (!$this->pdo) {
            return ['ok' => false, 'error' => 'DB unavailable'];
        }
        $name = trim((string)($data['full_name'] ?? ''));
        $email = strtolower(trim((string)($data['email'] ?? '')));
        $pass = (string)($data['password'] ?? '');
        $roleId = (int)($data['role_id'] ?? 2);

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            return ['ok' => false, 'error' => 'Name, valid email, and password (min 8 chars) are required.'];
        }

        try {
            $this->pdo->prepare('INSERT INTO admin_users (role_id, full_name, email, phone, password_hash, is_active) VALUES (?, ?, ?, ?, ?, 1)')
                ->execute([$roleId, $name, $email, trim((string)($data['phone'] ?? '')), password_hash($pass, PASSWORD_DEFAULT)]);
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Email already exists or invalid role.'];
        }
    }

    public function getBlogPosts(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('SELECT * FROM blog_posts ORDER BY id DESC')->fetchAll();
    }

    public function saveBlogPost(array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $title = trim((string)($data['title'] ?? ''));
        $slug = trim((string)($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = strtolower(trim((string)preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
        }
        $status = in_array(($data['status'] ?? 'draft'), ['draft', 'scheduled', 'published'], true) ? $data['status'] : 'draft';

        $this->pdo->prepare('INSERT INTO blog_posts (slug, category_name, title, excerpt, content, tags, status) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                $slug,
                trim((string)($data['category_name'] ?? 'Business Software')),
                $title,
                trim((string)($data['excerpt'] ?? '')),
                trim((string)($data['content'] ?? '')),
                trim((string)($data['tags'] ?? '')),
                $status,
            ]);
    }

    public function saveSettings(array $pairs): void
    {
        if (!$this->pdo) {
            return;
        }
        $stmt = $this->pdo->prepare('UPDATE website_settings SET setting_value = ?, updated_at = CURRENT_TIMESTAMP WHERE setting_key = ?');
        foreach ($pairs as $k => $v) {
            $stmt->execute([trim((string)$v), (string)$k]);
        }
    }

    public function getAuditLogs(int $limit = 100): array
    {
        if (!$this->pdo) {
            return [];
        }
        $stmt = $this->pdo->prepare('
            SELECT a.*, u.full_name AS admin_name, u.email AS admin_email
            FROM audit_logs a
            LEFT JOIN admin_users u ON u.id = a.admin_user_id
            ORDER BY a.id DESC LIMIT ?
        ');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDemoRequests(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('
            SELECT d.*, l.lead_code, l.full_name, l.business_name, l.phone, l.email, p.name AS product_name
            FROM demo_requests d
            JOIN leads l ON l.id = d.lead_id
            LEFT JOIN products p ON p.id = l.product_id
            ORDER BY d.id DESC
        ')->fetchAll();
    }

    public function updateDemoRequest(int $id, array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $allowed = ['requested', 'confirmed', 'completed', 'rescheduled', 'cancelled'];
        $status = in_array(($data['demo_status'] ?? ''), $allowed, true) ? (string)$data['demo_status'] : 'requested';
        $meetingLink = trim((string)($data['meeting_link'] ?? '')) ?: null;
        $date = trim((string)($data['preferred_date'] ?? '')) ?: null;
        $slot = trim((string)($data['preferred_slot'] ?? '')) ?: null;

        $this->pdo->prepare('UPDATE demo_requests SET demo_status = ?, meeting_link = ?, preferred_date = ?, preferred_slot = ? WHERE id = ?')
            ->execute([$status, $meetingLink, $date, $slot, $id]);
    }

    public function getAllFaqs(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('SELECT * FROM faqs ORDER BY sort_order ASC, id DESC')->fetchAll();
    }

    public function createFaq(array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $q = trim((string)($data['question'] ?? ''));
        $a = trim((string)($data['answer'] ?? ''));
        $scope = in_array(($data['scope'] ?? 'general'), ['general', 'pricing', 'product'], true) ? (string)$data['scope'] : 'general';
        if ($q === '' || $a === '') {
            return;
        }
        $this->pdo->prepare('INSERT INTO faqs (scope, question, answer, sort_order, is_published) VALUES (?, ?, ?, 10, 1)')
            ->execute([$scope, $q, $a]);
    }

    public function deleteFaq(int $id): void
    {
        if (!$this->pdo) {
            return;
        }
        $this->pdo->prepare('DELETE FROM faqs WHERE id = ?')->execute([$id]);
    }

    public function getMediaFiles(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('SELECT * FROM media_library ORDER BY id DESC')->fetchAll();
    }

    public function uploadMedia(array $file, string $altText, int $adminId): array
    {
        if (!$this->pdo) {
            return ['ok' => false, 'error' => 'Database unavailable.'];
        }
        if (empty($file['tmp_name']) || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Please choose a valid file to upload.'];
        }
        $maxBytes = 5 * 1024 * 1024;
        if ((int)$file['size'] > $maxBytes) {
            return ['ok' => false, 'error' => 'File exceeds maximum allowed size of 5 MB.'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($file['tmp_name']);
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        if (!isset($allowedMimes[$mime])) {
            return ['ok' => false, 'error' => 'Only JPG, PNG, WEBP, and GIF images are permitted.'];
        }

        $safeName = 'weldo-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
        $uploadDir = BASE_PATH . '/public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $dest = $uploadDir . '/' . $safeName;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'Failed to save uploaded file.'];
        }

        $webPath = '/uploads/' . $safeName;
        $this->pdo->prepare('INSERT INTO media_library (file_name, file_path, mime_type, file_size, alt_text, uploaded_by) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$safeName, $webPath, $mime, (int)$file['size'], trim($altText), $adminId]);

        return ['ok' => true, 'path' => $webPath];
    }

    public function getPipelineCounts(): array
    {
        $counts = array_fill_keys(array_keys(self::LEAD_STATUSES), 0);
        if (!$this->pdo) {
            return $counts;
        }
        foreach ($this->pdo->query('SELECT status, COUNT(*) AS cnt FROM leads GROUP BY status')->fetchAll() as $r) {
            if (isset($counts[$r['status']])) {
                $counts[$r['status']] = (int)$r['cnt'];
            }
        }
        return $counts;
    }

    public function getTestimonials(): array
    {
        if (!$this->pdo) {
            return [];
        }
        return $this->pdo->query('
            SELECT t.*, p.name AS product_name
            FROM testimonials t
            LEFT JOIN products p ON p.id = t.product_id
            ORDER BY t.id DESC
        ')->fetchAll();
    }

    public function createTestimonial(array $data): void
    {
        if (!$this->pdo) {
            return;
        }
        $name = trim((string)($data['client_name'] ?? ''));
        $company = trim((string)($data['company_name'] ?? ''));
        $quote = trim((string)($data['quote'] ?? ''));
        if ($name === '' || $company === '' || $quote === '') {
            return;
        }
        $pid = !empty($data['product_id']) ? (int)$data['product_id'] : null;
        $this->pdo->prepare('INSERT INTO testimonials (client_name, company_name, role_title, quote, product_id, is_published) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$name, $company, trim((string)($data['role_title'] ?? '')), $quote, $pid, !empty($data['is_published']) ? 1 : 0]);
    }

    public function deleteTestimonial(int $id): void
    {
        if (!$this->pdo) {
            return;
        }
        $this->pdo->prepare('DELETE FROM testimonials WHERE id = ?')->execute([$id]);
    }

    public function toggleBlogStatus(int $id): void
    {
        if (!$this->pdo) {
            return;
        }
        $stmt = $this->pdo->prepare('SELECT status FROM blog_posts WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $cur = (string)$stmt->fetchColumn();
        $next = ($cur === 'published') ? 'draft' : 'published';
        $this->pdo->prepare('UPDATE blog_posts SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$next, $id]);
    }

    public function deleteBlogPost(int $id): void
    {
        if (!$this->pdo) {
            return;
        }
        $this->pdo->prepare('DELETE FROM blog_posts WHERE id = ?')->execute([$id]);
    }

    public function toggleAdminUserActive(int $id, int $currentAdminId): bool
    {
        if (!$this->pdo || $id === $currentAdminId) {
            return false;
        }
        $stmt = $this->pdo->prepare('SELECT is_active FROM admin_users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $cur = (int)$stmt->fetchColumn();
        $next = $cur ? 0 : 1;
        $this->pdo->prepare('UPDATE admin_users SET is_active = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?')->execute([$next, $id]);
        return true;
    }

    public function getRegisteredMembers(): array
    {
        if (!$this->pdo) {
            return [];
        }
        try {
            return $this->pdo->query('SELECT id, full_name, business_name, phone, email, is_active, last_login_at, created_at FROM website_users ORDER BY id DESC')->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
