<?php
declare(strict_types=1);

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function require_auth(): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Faça login para continuar.');
        redirect('/login.php');
    }
    enforce_session_timeout();
}

function require_role(string $role): void {
    require_auth();
    $user = current_user();
    if (!$user || ($user['perfil'] ?? '') !== $role) {
        http_response_code(403);
        set_flash('danger', 'Você não tem permissão para acessar esta área.');
        redirect('/dashboard.php');
    }
}

function login_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'nome' => $user['nome'],
        'email' => $user['email'],
        'perfil' => $user['perfil'],
    ];
    $_SESSION['last_activity'] = time();
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function enforce_session_timeout(int $seconds = 1800): void {
    $last = $_SESSION['last_activity'] ?? null;
    if ($last && (time() - (int)$last) > $seconds) {
        logout_user();
        session_start();
        set_flash('warning', 'Sessão expirada por inatividade. Faça login novamente.');
        redirect('/login.php');
    }
    $_SESSION['last_activity'] = time();
}
