<?php
declare(strict_types=1);

function validate_register(array $input): array {
    $errors = [];
    $nome = trim((string)($input['nome'] ?? ''));
    $email = strtolower(trim((string)($input['email'] ?? '')));
    $senha = (string)($input['senha'] ?? '');
    $confirmacao = (string)($input['confirmacao_senha'] ?? '');

    if ($nome === '' || mb_strlen($nome) < 3 || mb_strlen($nome) > 120) $errors['nome'] = 'Informe um nome com 3 a 120 caracteres.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors['email'] = 'Informe um e-mail válido.';
    if (mb_strlen($senha) < 8) $errors['senha'] = 'A senha deve ter pelo menos 8 caracteres.';
    if ($senha !== $confirmacao) $errors['confirmacao_senha'] = 'A confirmação de senha não confere.';
    return [$errors, compact('nome','email','senha')];
}

function validate_ticket(array $input): array {
    $errors = [];
    $titulo = trim((string)($input['titulo'] ?? ''));
    $descricao = trim((string)($input['descricao'] ?? ''));
    $categoria = (string)($input['categoria'] ?? '');
    $prioridade = (string)($input['prioridade'] ?? '');
    $categorias = ['hardware','software','rede','outros'];
    $prioridades = ['baixa','media','alta'];
    if ($titulo === '' || mb_strlen($titulo) < 5 || mb_strlen($titulo) > 160) $errors['titulo'] = 'Título deve ter 5 a 160 caracteres.';
    if ($descricao === '' || mb_strlen($descricao) < 10) $errors['descricao'] = 'Descrição deve ter pelo menos 10 caracteres.';
    if (!in_array($categoria, $categorias, true)) $errors['categoria'] = 'Categoria inválida.';
    if (!in_array($prioridade, $prioridades, true)) $errors['prioridade'] = 'Prioridade inválida.';
    return [$errors, compact('titulo','descricao','categoria','prioridade')];
}
