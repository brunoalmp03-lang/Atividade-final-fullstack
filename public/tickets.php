<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';
require_auth();
$user = current_user();

$status = (string)($_GET['status'] ?? '');
$prioridade = (string)($_GET['prioridade'] ?? '');
$categoria = (string)($_GET['categoria'] ?? '');
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($user['perfil'] !== 'admin') { $where[] = 't.user_id = ?'; $params[] = (int)$user['id']; }
if (in_array($status, ['pendente','em_atendimento','resolvido'], true)) { $where[] = 't.status = ?'; $params[] = $status; }
if (in_array($prioridade, ['baixa','media','alta'], true)) { $where[] = 't.prioridade = ?'; $params[] = $prioridade; }
if (in_array($categoria, ['hardware','software','rede','outros'], true)) { $where[] = 't.categoria = ?'; $params[] = $categoria; }
if ($q !== '') { $where[] = '(t.titulo LIKE ? OR t.descricao LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = db()->prepare("SELECT COUNT(*) c FROM tickets t $whereSql");
$countStmt->execute($params);
$total = (int)($countStmt->fetch()['c'] ?? 0);
$pages = max(1, (int)ceil($total / $perPage));

$listStmt = db()->prepare("SELECT t.*, u.nome autor FROM tickets t JOIN users u ON u.id=t.user_id $whereSql ORDER BY t.created_at DESC LIMIT $perPage OFFSET $offset");
$listStmt->execute($params);
$tickets = $listStmt->fetchAll();

render('tickets/index', compact('tickets','total','page','pages','status','prioridade','categoria','q') + ['title'=>'Chamados - '.config('app.name')]);
