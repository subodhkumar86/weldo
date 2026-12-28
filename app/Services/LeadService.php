<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class LeadService
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createLead(array $input): array
    {
        $fullName = trim((string)($input['full_name'] ?? ''));
        $businessName = trim((string)($input['business_name'] ?? ''));
        $phone = trim((string)($input['phone'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        $location = trim((string)($input['location'] ?? ''));
        $productId = !empty($input['product_id']) ? (int)$input['product_id'] : null;
        $planTier = trim((string)($input['plan_tier'] ?? ''));
        $industryName = trim((string)($input['industry_name'] ?? ''));
        $businessSize = trim((string)($input['business_size'] ?? ''));
        $requirements = trim((string)($input['requirements'] ?? ''));
        $formType = (string)($input['form_type'] ?? 'general');
        $allowedTypes = ['demo', 'quote', 'general', 'product', 'sales', 'support', 'partnership', 'career', 'subscription'];
        if (!in_array($formType, $allowedTypes, true)) {
            $formType = 'general';
        }

        $errors = [];
        if (mb_strlen($fullName) < 2) {
            $errors[] = 'Please enter your full name.';
        }
        if (mb_strlen($phone) < 7) {
            $errors[] = 'Please enter a valid phone number.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid business email address.';
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $leadCode = 'WLD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $sourceUrl = (string)($input['source_url'] ?? ($_SERVER['HTTP_REFERER'] ?? '/'));

        if (!$this->pdo) {
            return [
                'ok' => true,
                'lead_code' => $leadCode,
                'is_duplicate' => false,
                'message' => 'Thank you! Your request has been received (Reference: ' . $leadCode . ').',
            ];
        }

        // Duplicate detection by email or phone
        $dupStmt = $this->pdo->prepare('SELECT id, lead_code FROM leads WHERE email = ? OR phone = ? ORDER BY id ASC LIMIT 1');
        $dupStmt->execute([$email, $phone]);
        $existing = $dupStmt->fetch();
        $isDuplicate = $existing ? 1 : 0;
        $dupOfId = $existing ? (int)$existing['id'] : null;

        $stmt = $this->pdo->prepare('
            INSERT INTO leads (
                lead_code, form_type, full_name, business_name, phone, email, location,
                product_id, plan_tier, industry_name, business_size, requirements,
                enquiry_source, source_url, is_duplicate, duplicate_of_lead_id, status, ip_address
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "new", ?)
        ');
        $stmt->execute([
            $leadCode, $formType, $fullName, $businessName, $phone, $email, $location,
            $productId, $planTier !== '' ? $planTier : null, $industryName, $businessSize, $requirements,
            (string)($input['enquiry_source'] ?? 'website'), $sourceUrl, $isDuplicate, $dupOfId, $ip,
        ]);

        $leadId = (int)$this->pdo->lastInsertId();

        // If demo request, also record in demo_requests
        if ($formType === 'demo') {
            $demoStmt = $this->pdo->prepare('INSERT INTO demo_requests (lead_id, preferred_date, preferred_slot, demo_mode, demo_status) VALUES (?, ?, ?, ?, "requested")');
            $demoStmt->execute([
                $leadId,
                !empty($input['preferred_date']) ? (string)$input['preferred_date'] : null,
                !empty($input['preferred_slot']) ? (string)$input['preferred_slot'] : null,
                in_array(($input['demo_mode'] ?? 'online'), ['online', 'phone', 'onsite'], true) ? $input['demo_mode'] : 'online',
            ]);
        }

        // Record activity log
        $actStmt = $this->pdo->prepare('INSERT INTO lead_activities (lead_id, action, details) VALUES (?, ?, ?)');
        $actStmt->execute([
            $leadId,
            'lead_created',
            'Submitted via ' . $formType . ' form' . ($isDuplicate ? ' (flagged as repeat enquiry)' : ''),
        ]);

        return [
            'ok' => true,
            'lead_id' => $leadId,
            'lead_code' => $leadCode,
            'is_duplicate' => (bool)$isDuplicate,
            'message' => 'Thank you, ' . $fullName . '! Your enquiry has been logged under Reference ID ' . $leadCode . '. Our team will reach out shortly.',
        ];
    }
}
