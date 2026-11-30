<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
if (is_logged_in()) redirect('/dashboard.php');
$error = '';
if (is_post()) {
    csrf_verify();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $senha = (string)($_POST['senha'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
        $error = 'Informe e-mail e senha válidos.';
    } elseif (login_throttled($email, $ip)) {
        $error = 'Muitas tentativas inválidas. Aguarde 15 minutos e tente novamente.';
        audit_log(null, 'login_bloqueado', 'user', null, $email);
    } else {
        $stmt = db()->prepare('SELECT id, nome, email, password_hash, perfil FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($senha, $user['password_hash'])) {
            record_login_attempt($email, $ip, true);
            login_user($user);
            audit_log((int)$user['id'], 'login', 'user', (int)$user['id'], 'Login bem-sucedido');
            clear_old();
            redirect('/dashboard.php');
        } else {
            record_login_attempt($email, $ip, false);
            audit_log($user ? (int)$user['id'] : null, 'login_falhou', 'user', $user ? (int)$user['id'] : null, $email);
            $error = 'Credenciais inválidas.';
        }
    }
    store_old(['email' => $email]);
}
render('auth/login', ['title' => 'Login - ' . config('app.name'), 'error' => $error]);
