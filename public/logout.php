<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
if (is_post()) {
    csrf_verify();
    $user = current_user();
    if ($user) audit_log((int)$user['id'], 'logout', 'user', (int)$user['id'], 'Logout');
    logout_user();
    session_start();
    set_flash('success', 'Sessão encerrada com segurança.');
}
redirect('/login.php');
