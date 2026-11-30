<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_role('admin');
if (!is_post()) { redirect('/tickets.php'); }
csrf_verify();
$id = (int)($_POST['id'] ?? 0);
$status = (string)($_POST['status'] ?? '');
$resposta = trim((string)($_POST['resposta'] ?? ''));
$allowed = ['pendente','em_atendimento','resolvido'];
if (!in_array($status, $allowed, true)) { http_response_code(422); set_flash('danger','Status inválido.'); redirect('/ticket_view.php?id='.$id); }
if (mb_strlen($resposta) > 5000) { set_flash('danger','Resposta muito longa.'); redirect('/ticket_view.php?id='.$id); }
$stmt = db()->prepare('SELECT id FROM tickets WHERE id=? LIMIT 1');
$stmt->execute([$id]);
if (!$stmt->fetch()) { http_response_code(404); set_flash('danger','Chamado não encontrado.'); redirect('/tickets.php'); }
$up = db()->prepare('UPDATE tickets SET status=?, resposta=? WHERE id=?');
$up->execute([$status, ($resposta === '' ? null : $resposta), $id]);
audit_log((int)current_user()['id'],'atualizar_atendimento','ticket',$id,"status=$status");
set_flash('success','Atendimento atualizado.');
redirect('/ticket_view.php?id='.$id);
