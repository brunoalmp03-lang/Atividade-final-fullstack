<?php /** @var array $stats */ /** @var array $recent */ $user=current_user(); ?>
<div class="page-head">
  <div>
    <h1>Painel de acompanhamento</h1>
    <p><?= $user['perfil']==='admin' ? 'Visão geral de todos os chamados e do fluxo de atendimento.' : 'Acompanhe seus chamados e o andamento do suporte.' ?></p>
  </div>
  <?php if ($user['perfil']==='funcionario'): ?>
    <a href="/ticket_new.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Abrir chamado</a>
  <?php endif; ?>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="stat-card"><div class="stat-label">Pendentes</div><div class="stat-value"><?= (int)$stats['pendentes'] ?></div><div class="stat-meta">Aguardando atendimento</div></div></div>
  <div class="col-md-4"><div class="stat-card"><div class="stat-label">Em atendimento</div><div class="stat-value"><?= (int)$stats['em_atendimento'] ?></div><div class="stat-meta">Em análise ou execução</div></div></div>
  <div class="col-md-4"><div class="stat-card"><div class="stat-label">Resolvidos</div><div class="stat-value"><?= (int)$stats['resolvidos'] ?></div><div class="stat-meta">Concluídos</div></div></div>
</div>

<div class="panel">
  <div class="panel-body border-bottom d-flex justify-content-between align-items-center">
    <div>
      <h2 class="h5 mb-1">Chamados recentes</h2>
      <p class="text-secondary mb-0 small">Últimos registros visíveis para seu perfil.</p>
    </div>
    <a href="/tickets.php" class="btn btn-outline-dark btn-sm">Ver todos</a>
  </div>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>#</th><th>Chamado</th><?php if($user['perfil']==='admin'):?><th>Autor</th><?php endif; ?><th>Prioridade</th><th>Status</th><th>Abertura</th><th></th></tr></thead>
      <tbody>
      <?php if (!$recent): ?>
        <tr><td colspan="<?= $user['perfil']==='admin'?7:6 ?>"><div class="empty"><i class="bi bi-inbox"></i>Nenhum chamado encontrado.</div></td></tr>
      <?php endif; ?>
      <?php foreach ($recent as $t): ?>
        <tr>
          <td class="mono">#<?= (int)$t['id'] ?></td>
          <td class="fw-semibold"><?= e($t['titulo']) ?></td>
          <?php if($user['perfil']==='admin'):?><td><?= e($t['autor']) ?></td><?php endif; ?>
          <td><span class="badge <?= priority_badge_class($t['prioridade']) ?>"><?= e(ticket_priority_label($t['prioridade'])) ?></span></td>
          <td><span class="badge <?= status_badge_class($t['status']) ?>"><?= e(ticket_status_label($t['status'])) ?></span></td>
          <td class="text-secondary small"><?= e(date('d/m/Y H:i', strtotime($t['created_at']))) ?></td>
          <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="/ticket_view.php?id=<?= (int)$t['id'] ?>">Detalhes</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
