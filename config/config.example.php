<?php
/**
 * WELDO.IN Configuration Example
 * Copy this file to config/config.php (outside public document root) and update credentials.
 */

return [
    'app' => [
        'name' => 'WELDO',
        'tagline' => 'Smart Software. Better Business.',
        'url' => 'https://weldo.in',
        'panel_url' => 'https://panel.weldo.in',
        'env' => 'development', // 'production' on VPS
        'debug' => true,        // false in production
        'timezone' => 'Asia/Kolkata',
    ],
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'weldo_website',
        'user' => 'weldo_db_user',
        'pass' => 'CHANGE_ME_STRONG_PASSWORD',
        'charset' => 'utf8mb4',
    ],
    'security' => [
        'session_name' => 'WELDO_SID',
        'csrf_token_name' => '_weldo_csrf',
        'max_login_attempts' => 5,
        'lockout_minutes' => 15,
    ],
    'mail' => [
        'enabled' => false,
        'from_email' => 'no-reply@weldo.in',
        'from_name' => 'WELDO Software',
        'admin_notify_email' => 'sales@weldo.in',
    ],
];
