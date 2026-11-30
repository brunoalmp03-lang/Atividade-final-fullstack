<?php
/** @var string $title */
/** @var string $content */
$user = current_user();
$flashes = get_flashes();
?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? config('app.name')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link href="/assets/app.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <nav class="navbar navbar-expand-lg border-bottom bg-white sticky-top">
    <div class="container-xl">
      <a class="navbar-brand d-flex align-items-center gap-2" href="/dashboard.php">
        <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
        <span><?= e(config('app.name')) ?></span>
      </a>
      <?php if ($user): ?>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="/dashboard.php"><i class="bi bi-grid me-1"></i>Painel</a></li>
          <li class="nav-item"><a class="nav-link" href="/tickets.php"><i class="bi bi-ticket-perforated me-1"></i>Chamados</a></li>
          <?php if ($user['perfil'] === 'funcionario'): ?>
            <li class="nav-item"><a class="nav-link" href="/ticket_new.php"><i class="bi bi-plus-circle me-1"></i>Novo chamado</a></li>
          <?php endif; ?>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <div class="text-end small lh-sm d-none d-md-block">
            <div class="fw-semibold"><?= e($user['nome']) ?></div>
            <div class="text-secondary"><?= $user['perfil'] === 'admin' ? 'Administrador' : 'Funcionário' ?></div>
          </div>
          <form method="post" action="/logout.php" class="m-0">
            <?= csrf_field() ?>
            <button class="btn btn-outline-dark btn-sm" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Sair</button>
          </form>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </nav>
  <main class="py-4 py-lg-5">
    <div class="container-xl">
      <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($f['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endforeach; ?>
      <?= $content ?>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
