<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_auth();
$user = current_user();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT t.*, u.nome autor, u.email autor_email FROM tickets t JOIN users u ON u.id=t.user_id WHERE t.id=? LIMIT 1');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) { http_response_code(404); exit('Chamado não encontrado.'); }
if ($user['perfil'] !== 'admin' && (int)$ticket['user_id'] !== (int)$user['id']) { http_response_code(403); exit('Acesso negado.'); }
render('tickets/view', ['title'=>'Chamado #'.$id.' - '.config('app.name'), 'ticket'=>$ticket]);
