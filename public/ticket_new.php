<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_auth();
$user = current_user();
if ($user['perfil'] !== 'funcionario') { http_response_code(403); set_flash('danger','Apenas funcionários podem abrir chamados.'); redirect('/tickets.php'); }
$errors = [];
if (is_post()) {
    csrf_verify();
    [$errors, $data] = validate_ticket($_POST);
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade,status) VALUES (?,?,?,?,?,\'pendente\')');
        $stmt->execute([(int)$user['id'],$data['titulo'],$data['descricao'],$data['categoria'],$data['prioridade']]);
        $id = (int)db()->lastInsertId();
        audit_log((int)$user['id'],'criar_chamado','ticket',$id,$data['titulo']);
        set_flash('success','Chamado aberto com sucesso.');
        redirect('/ticket_view.php?id='.$id);
    }
    store_old($_POST);
}
render('tickets/form', ['title'=>'Novo chamado - '.config('app.name'),'errors'=>$errors,'ticket'=>null,'mode'=>'create']);
