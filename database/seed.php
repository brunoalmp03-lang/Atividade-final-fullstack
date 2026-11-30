<?php
declare(strict_types=1);
// database/seed.php - run: php database/seed.php
$config = require __DIR__ . '/../config/app.php';
$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%d;charset=%s', $db['host'], $db['port'], $db['charset']);
$pdo = new PDO($dsn, $db['username'], $db['password'], [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$db['database']}`");
$schema = file_get_contents(__DIR__ . '/schema.sql');
$schema = preg_replace('/CREATE DATABASE.*?;\s*/is', '', $schema);
$schema = preg_replace('/USE .*?;\s*/is', '', $schema);
$pdo->exec($schema);

$users = [
  ['Roberto Admin', 'roberto@empresa.local', 'Admin@123', 'admin'],
  ['Carlos Silva', 'carlos@empresa.local', 'Func@123', 'funcionario'],
  ['Mariana Souza', 'mariana@empresa.local', 'Func@123', 'funcionario'],
];
$stmt = $pdo->prepare('INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?,?)');
foreach ($users as $u) {
  $stmt->execute([$u[0], $u[1], password_hash($u[2], PASSWORD_DEFAULT), $u[3]]);
}
$ids = $pdo->query('SELECT id,email FROM users')->fetchAll();
$map = [];
foreach ($ids as $r) { $map[$r['email']] = (int)$r['id']; }

$tickets = [
  [$map['carlos@empresa.local'],'Impressora indisponível','Impressora do setor financeiro não imprime desde ontem.','hardware','alta','pendente',null,'2026-11-20 09:10:00'],
  [$map['carlos@empresa.local'],'Computador lento','Estação demora para iniciar e abrir aplicativos.','hardware','media','em_atendimento','Estamos verificando uso de disco e memória.','2026-11-21 14:30:00'],
  [$map['mariana@empresa.local'],'Falha de conexão','Quedas intermitentes de rede no notebook.','rede','media','em_atendimento','Equipe de rede coletou logs para análise.','2026-11-22 08:45:00'],
  [$map['mariana@empresa.local'],'Instalação de software','Solicito instalação do editor de planilhas atualizado.','software','baixa','resolvido','Software instalado e validado com a usuária.','2026-11-23 11:00:00'],
  [$map['carlos@empresa.local'],'Erro no sistema interno','Mensagem de erro ao salvar relatório.','software','alta','pendente',null,'2026-11-24 16:20:00'],
];
$ts = $pdo->prepare('INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade,status,resposta,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?)');
foreach ($tickets as $t) {
  $ts->execute([$t[0],$t[1],$t[2],$t[3],$t[4],$t[5],$t[6],$t[7],$t[7]]);
}

echo "Seed concluído\n";
