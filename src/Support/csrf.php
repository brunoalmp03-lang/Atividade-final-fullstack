<?php
declare(strict_types=1);

function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void {
    $token = $_POST['_csrf'] ?? '';
    $session = $_SESSION['_csrf'] ?? '';
    if (!is_string($token) || !is_string($session) || $session === '' || !hash_equals($session, $token)) {
        http_response_code(403);
        exit('Requisição inválida (CSRF).');
    }
}
