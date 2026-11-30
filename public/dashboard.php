<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_auth();
$user = current_user();
$params = [];
$where = '';
if ($user['perfil'] !== 'admin') {
    $where = 'WHERE t.user_id = ?';
    $params[] = (int)$user['id'];
}
$sql = "SELECT 
    SUM(CASE WHEN status='pendente' THEN 1 ELSE 0 END) pendentes,
    SUM(CASE WHEN status='em_atendimento' THEN 1 ELSE 0 END) em_atendimento,
    SUM(CASE WHEN status='resolvido' THEN 1 ELSE 0 END) resolvidos
    FROM tickets t $where";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$stats = $stmt->fetch() ?: ['pendentes'=>0,'em_atendimento'=>0,'resolvidos'=>0];

$listSql = "SELECT t.id,t.titulo,t.prioridade,t.status,t.created_at,u.nome autor FROM tickets t JOIN users u ON u.id=t.user_id $where ORDER BY t.created_at DESC LIMIT 8";
$ls = db()->prepare($listSql);
$ls->execute($params);
$recent = $ls->fetchAll();
render('tickets/dashboard', ['title'=>'Painel - '.config('app.name'), 'stats'=>$stats, 'recent'=>$recent]);
