<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Security;
use PDO;

final class AdminAuthService
{
    private ?PDO $pdo;
    private array $securityConfig;

    private const ROLE_PERMISSIONS = [
        'super_admin' => ['*'],
        'website_admin' => ['dashboard.view', 'products.manage', 'pricing.manage', 'cms.manage', 'blog.manage', 'settings.manage'],
        'sales_manager' => ['dashboard.view', 'leads.view_all', 'leads.manage', 'leads.export'],
        'sales_executive' => ['dashboard.view', 'leads.manage'],
        'content_manager' => ['dashboard.view', 'cms.manage', 'blog.manage'],
    ];

    public function __construct(?PDO $pdo, array $securityConfig = [])
    {
        $this->pdo = $pdo;
        $this->securityConfig = $securityConfig;
    }

    public function currentUser(): ?array
    {
        return $_SESSION['weldo_admin'] ?? null;
    }

    public function isAuthenticated(): bool
    {
        return !empty($_SESSION['weldo_admin']['id']);
    }

    public function hasPermission(string $permission): bool
    {
        $user = $this->currentUser();
        if (!$user) {
            return false;
        }
        $role = (string)($user['role_slug'] ?? '');
        $perms = self::ROLE_PERMISSIONS[$role] ?? [];
        return in_array('*', $perms, true) || in_array($permission, $perms, true);
    }

    public function requireAuth(?string $permission = null): array
    {
        if (!$this->isAuthenticated()) {
            header('Location: /admin/login');
            exit;
        }
        if ($permission !== null && !$this->hasPermission($permission)) {
            http_response_code(403);
            echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>403 Forbidden — WELDO Admin</title></head><body style="font-family:system-ui,sans-serif;padding:3rem;text-align:center;"><h1>403 — Access Denied</h1><p>Your role does not have permission for this module.</p><a href="/admin">Back to Dashboard</a></body></html>';
            exit;
        }
        return $this->currentUser();
    }

    public function attemptLogin(string $email, string $password): array
    {
        if (!$this->pdo) {
            return ['ok' => false, 'error' => 'Database connection unavailable.'];
        }

        $email = strtolower(trim($email));
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $maxAttempts = (int)($this->securityConfig['max_login_attempts'] ?? 5);
        $lockMinutes = (int)($this->securityConfig['lockout_minutes'] ?? 15);

        // Login throttling check
        $since = date('Y-m-d H:i:s', time() - ($lockMinutes * 60));
        $throttle = $this->pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE (email = ? OR ip_address = ?) AND succeeded = 0 AND attempted_at >= ?');
        $throttle->execute([$email, $ip, $since]);
        if ((int)$throttle->fetchColumn() >= $maxAttempts) {
            $this->logAudit(null, 'login_throttled', 'admin_user', null, "Locked out login attempt for {$email}");
            return ['ok' => false, 'error' => "Too many failed login attempts. Please wait {$lockMinutes} minutes."];
        }

        $stmt = $this->pdo->prepare('
            SELECT u.*, r.slug AS role_slug, r.name AS role_name
            FROM admin_users u
            JOIN roles r ON r.id = u.role_id
            WHERE LOWER(u.email) = ? AND u.is_active = 1
            LIMIT 1
        ');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            $this->pdo->prepare('INSERT INTO login_attempts (email, ip_address, succeeded) VALUES (?, ?, 0)')
                ->execute([$email, $ip]);
            $this->logAudit($user ? (int)$user['id'] : null, 'login_failed', 'admin_user', $user ? (string)$user['id'] : null, "Failed login for {$email}");
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        // Record successful login
        $this->pdo->prepare('INSERT INTO login_attempts (email, ip_address, succeeded) VALUES (?, ?, 1)')
            ->execute([$email, $ip]);
        $this->pdo->prepare('UPDATE admin_users SET last_login_at = CURRENT_TIMESTAMP, last_login_ip = ? WHERE id = ?')
            ->execute([$ip, (int)$user['id']]);

        Security::regenerateSession();
        $_SESSION['weldo_admin'] = [
            'id' => (int)$user['id'],
            'full_name' => (string)$user['full_name'],
            'email' => (string)$user['email'],
            'role_slug' => (string)$user['role_slug'],
            'role_name' => (string)$user['role_name'],
        ];

        $this->logAudit((int)$user['id'], 'login_success', 'admin_user', (string)$user['id'], "Admin logged in: {$user['email']}");
        return ['ok' => true];
    }

    public function logout(): void
    {
        $user = $this->currentUser();
        if ($user) {
            $this->logAudit((int)$user['id'], 'logout', 'admin_user', (string)$user['id'], "Admin logged out: {$user['email']}");
        }
        unset($_SESSION['weldo_admin']);
        Security::regenerateSession();
    }

    public function logAudit(?int $adminId, string $eventType, ?string $entityType, ?string $entityId, string $summary): void
    {
        if (!$this->pdo) {
            return;
        }
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $this->pdo->prepare('INSERT INTO audit_logs (admin_user_id, event_type, entity_type, entity_id, summary, ip_address) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$adminId, $eventType, $entityType, $entityId, $summary, $ip]);
    }
}
