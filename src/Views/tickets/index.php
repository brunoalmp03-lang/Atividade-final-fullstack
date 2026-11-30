<?php /** @var array $tickets */ $user=current_user(); ?>
<div class="page-head">
  <div>
    <h1>Chamados</h1>
    <p><?= $user['perfil']==='admin' ? 'Gerencie todos os chamados, status e respostas.' : 'Consulte e gerencie seus chamados de suporte.' ?></p>
  </div>
  <?php if ($user['perfil']==='funcionario'): ?>
    <a href="/ticket_new.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Novo chamado</a>
  <?php endif; ?>
</div>

<div class="panel mb-4"><div class="panel-body">
  <form class="row g-2 align-items-end" method="get">
    <div class="col-md-4"><label class="form-label">Busca</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Título ou descrição"></div>
    <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="">Todos</option><?php foreach(['pendente','em_atendimento','resolvido'] as $s): ?><option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= e(ticket_status_label($s)) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">Prioridade</label><select class="form-select" name="prioridade"><option value="">Todas</option><?php foreach(['baixa','media','alta'] as $p): ?><option value="<?= $p ?>" <?= $prioridade===$p?'selected':'' ?>><?= e(ticket_priority_label($p)) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">Categoria</label><select class="form-select" name="categoria"><option value="">Todas</option><?php foreach(['hardware','software','rede','outros'] as $c): ?><option value="<?= $c ?>" <?= $categoria===$c?'selected':'' ?>><?= e(ticket_category_label($c)) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary w-100" type="submit">Filtrar</button><a class="btn btn-outline-dark w-100" href="/tickets.php">Limpar</a></div>
  </form>
</div></div>

<div class="panel">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>#</th><th>Chamado</th><?php if($user['perfil']==='admin'):?><th>Autor</th><?php endif; ?><th>Categoria</th><th>Prioridade</th><th>Status</th><th>Abertura</th><th></th></tr></thead>
      <tbody>
      <?php if (!$tickets): ?><tr><td colspan="<?= $user['perfil']==='admin'?8:7 ?>"><div class="empty"><i class="bi bi-inbox"></i>Nenhum chamado encontrado.</div></td></tr><?php endif; ?>
      <?php foreach ($tickets as $t): ?>
        <tr>
          <td class="mono">#<?= (int)$t['id'] ?></td>
          <td><div class="fw-semibold"><?= e($t['titulo']) ?></div><div class="small text-secondary text-truncate" style="max-width:320px"><?= e($t['descricao']) ?></div></td>
          <?php if($user['perfil']==='admin'):?><td><?= e($t['autor']) ?></td><?php endif; ?>
          <td><?= e(ticket_category_label($t['categoria'])) ?></td>
          <td><span class="badge <?= priority_badge_class($t['prioridade']) ?>"><?= e(ticket_priority_label($t['prioridade'])) ?></span></td>
          <td><span class="badge <?= status_badge_class($t['status']) ?>"><?= e(ticket_status_label($t['status'])) ?></span></td>
          <td class="text-secondary small"><?= e(date('d/m/Y H:i', strtotime($t['created_at']))) ?></td>
          <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="/ticket_view.php?id=<?= (int)$t['id'] ?>">Detalhes</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pages > 1): ?>
  <div class="panel-body border-top">
    <nav><ul class="pagination mb-0"><?php for($i=1;$i<=$pages;$i++): $qs=$_GET; $qs['page']=$i; ?><li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="/tickets.php?<?= e(http_build_query($qs)) ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav>
  </div>
  <?php endif; ?>
</div>
