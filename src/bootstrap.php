<?php
declare(strict_types=1);
$config = require __DIR__ . '/../config/app.php';
require_once __DIR__ . '/Support/session.php';
require_once __DIR__ . '/Support/helpers.php';
require_once __DIR__ . '/Database/connection.php';
require_once __DIR__ . '/Support/csrf.php';
require_once __DIR__ . '/Support/auth.php';
require_once __DIR__ . '/Support/security.php';
require_once __DIR__ . '/Support/validation.php';
require_once __DIR__ . '/Support/tickets.php';
require_once __DIR__ . '/render.php';

function config(string $key, $default = null) {
    global $config;
    $parts = explode('.', $key);
    $value = $config;
    foreach ($parts as $p) {
        if (!is_array($value) || !array_key_exists($p, $value)) return $default;
        $value = $value[$p];
    }
    return $value;
}



