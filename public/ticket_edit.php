<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_auth();
$user = current_user();
$id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));
$stmt = db()->prepare('SELECT * FROM tickets WHERE id=? LIMIT 1');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) { http_response_code(404); exit('Chamado não encontrado.'); }
if (!can_edit_ticket($user, $ticket)) { http_response_code(403); set_flash('danger','Você não pode editar este chamado.'); redirect('/ticket_view.php?id='.$id); }
$errors = [];
if (is_post()) {
    csrf_verify();
    [$errors, $data] = validate_ticket($_POST);
    if (!$errors) {
        $up = db()->prepare('UPDATE tickets SET titulo=?,descricao=?,categoria=?,prioridade=? WHERE id=? AND user_id=? AND status=\'pendente\'');
        $up->execute([$data['titulo'],$data['descricao'],$data['categoria'],$data['prioridade'],$id,(int)$user['id']]);
        audit_log((int)$user['id'],'editar_chamado','ticket',$id,$data['titulo']);
        set_flash('success','Chamado atualizado.');
        redirect('/ticket_view.php?id='.$id);
    }
    store_old($_POST);
}
render('tickets/form', ['title'=>'Editar chamado - '.config('app.name'),'errors'=>$errors,'ticket'=>$ticket,'mode'=>'edit']);
