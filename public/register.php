<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';

if (is_logged_in()) redirect('/dashboard.php');
$errors = [];
if (is_post()) {
    csrf_verify();
    [$errors, $data] = validate_register($_POST);
    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        } else {
            $hash = password_hash($data['senha'], PASSWORD_DEFAULT);
            $ins = db()->prepare('INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?,\'funcionario\')');
            $ins->execute([$data['nome'], $data['email'], $hash]);
            $id = (int)db()->lastInsertId();
            audit_log($id, 'registro', 'user', $id, 'Cadastro público como funcionário');
            set_flash('success', 'Cadastro realizado. Faça login para continuar.');
            redirect('/login.php');
        }
    }
    store_old($_POST);
}
render('auth/register', ['title' => 'Cadastro - ' . config('app.name'), 'errors' => $errors]);
