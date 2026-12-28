<?php
declare(strict_types=1);

namespace App\Core;

final class Security
{
    public static function initSession(string $sessionName = 'WELDO_SID'): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (int)($_SERVER['SERVER_PORT'] ?? 80) === 443;

        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function escape(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(string $key = '_weldo_csrf'): string
    {
        if (empty($_SESSION[$key]) || !is_string($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$key];
    }

    public static function verifyCsrf(?string $token, string $key = '_weldo_csrf'): bool
    {
        if (empty($token) || empty($_SESSION[$key]) || !is_string($_SESSION[$key])) {
            return false;
        }
        return hash_equals($_SESSION[$key], $token);
    }

    public static function regenerateSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function formatInr(float|int $amount): string
    {
        return '₹' . number_format((float)$amount, 0, '.', ',');
    }
}
