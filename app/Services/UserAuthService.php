<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Security;
use PDO;

final class UserAuthService
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function currentUser(): ?array
    {
        return $_SESSION['weldo_user'] ?? null;
    }

    public function isAuthenticated(): bool
    {
        return !empty($_SESSION['weldo_user']['id']);
    }

    public function register(array $input): array
    {
        if (!$this->pdo) {
            return ['ok' => false, 'error' => 'Database connection unavailable.'];
        }

        $name = trim((string)($input['full_name'] ?? ''));
        $business = trim((string)($input['business_name'] ?? ''));
        $phone = trim((string)($input['phone'] ?? ''));
        $email = strtolower(trim((string)($input['email'] ?? '')));
        $password = (string)($input['password'] ?? '');
        $confirm = (string)($input['password_confirm'] ?? '');

        if (mb_strlen($name) < 2) {
            return ['ok' => false, 'error' => 'Please enter your full name.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Please enter a valid email address.'];
        }
        if (strlen($password) < 6) {
            return ['ok' => false, 'error' => 'Password must be at least 6 characters long.'];
        }
        if ($confirm !== '' && $password !== $confirm) {
            return ['ok' => false, 'error' => 'Passwords do not match.'];
        }

        $check = $this->pdo->prepare('SELECT id FROM website_users WHERE LOWER(email) = ? LIMIT 1');
        $check->execute([$email]);
        if ($check->fetch()) {
            return ['ok' => false, 'error' => 'An account with this email already exists. Please log in instead.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->pdo->prepare('INSERT INTO website_users (full_name, business_name, phone, email, password_hash, is_active) VALUES (?, ?, ?, ?, ?, 1)')
            ->execute([$name, $business, $phone, $email, $hash]);

        $id = (int)$this->pdo->lastInsertId();
        Security::regenerateSession();
        $_SESSION['weldo_user'] = [
            'id' => $id,
            'full_name' => $name,
            'business_name' => $business,
            'phone' => $phone,
            'email' => $email,
        ];

        return ['ok' => true];
    }

    public function login(string $email, string $password): array
    {
        if (!$this->pdo) {
            return ['ok' => false, 'error' => 'Database connection unavailable.'];
        }

        $email = strtolower(trim($email));
        $stmt = $this->pdo->prepare('SELECT * FROM website_users WHERE LOWER(email) = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            return ['ok' => false, 'error' => 'Invalid email or password. Try the demo credentials shown below.'];
        }

        $this->pdo->prepare('UPDATE website_users SET last_login_at = CURRENT_TIMESTAMP WHERE id = ?')
            ->execute([(int)$user['id']]);

        Security::regenerateSession();
        $_SESSION['weldo_user'] = [
            'id' => (int)$user['id'],
            'full_name' => (string)$user['full_name'],
            'business_name' => (string)($user['business_name'] ?? ''),
            'phone' => (string)($user['phone'] ?? ''),
            'email' => (string)$user['email'],
        ];

        return ['ok' => true];
    }

    public function logout(): void
    {
        unset($_SESSION['weldo_user']);
        Security::regenerateSession();
    }

    public function getUserLeads(string $email): array
    {
        if (!$this->pdo) {
            return [];
        }
        $stmt = $this->pdo->prepare('
            SELECT l.*, p.name AS product_name
            FROM leads l
            LEFT JOIN products p ON p.id = l.product_id
            WHERE LOWER(l.email) = ?
            ORDER BY l.id DESC
            LIMIT 20
        ');
        $stmt->execute([strtolower(trim($email))]);
        return $stmt->fetchAll();
    }
}
