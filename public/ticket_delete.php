<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_auth();
$user = current_user();
if (!is_post()) { redirect('/tickets.php'); }
csrf_verify();
$id = (int)($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM tickets WHERE id=? LIMIT 1');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) { http_response_code(404); set_flash('danger','Chamado não encontrado.'); redirect('/tickets.php'); }
if (!can_delete_ticket($user, $ticket)) { http_response_code(403); set_flash('danger','Você não pode excluir este chamado.'); redirect('/ticket_view.php?id='.$id); }
$del = db()->prepare($user['perfil']==='admin' ? 'DELETE FROM tickets WHERE id=?' : 'DELETE FROM tickets WHERE id=? AND user_id=? AND status=\'pendente\'');
$del->execute($user['perfil']==='admin' ? [$id] : [$id,(int)$user['id']]);
audit_log((int)$user['id'],'excluir_chamado','ticket',$id,'Exclusão de chamado');
set_flash('success','Chamado excluído.');
redirect('/tickets.php');
