<?php /** @var array $ticket */ $user=current_user(); $canEdit=can_edit_ticket($user,$ticket); $canDelete=can_delete_ticket($user,$ticket); ?>
<div class="page-head">
  <div>
    <h1>Chamado #<?= (int)$ticket['id'] ?></h1>
    <p><?= e($ticket['titulo']) ?></p>
  </div>
  <div class="d-flex gap-2">
    <?php if($canEdit): ?><a class="btn btn-outline-dark" href="/ticket_edit.php?id=<?= (int)$ticket['id'] ?>"><i class="bi bi-pencil me-1"></i>Editar</a><?php endif; ?>
    <?php if($canDelete): ?>
      <form method="post" action="/ticket_delete.php" onsubmit="return confirm('Confirmar exclusão deste chamado?');" class="m-0">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>">
        <button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Excluir</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="panel mb-4"><div class="panel-body">
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge <?= status_badge_class($ticket['status']) ?>"><?= e(ticket_status_label($ticket['status'])) ?></span>
        <span class="badge <?= priority_badge_class($ticket['prioridade']) ?>"><?= e(ticket_priority_label($ticket['prioridade'])) ?></span>
        <span class="badge text-bg-light border"><?= e(ticket_category_label($ticket['categoria'])) ?></span>
      </div>
      <h2 class="h6 text-uppercase text-secondary">Descrição</h2>
      <p class="mb-0" style="white-space:pre-wrap"><?= e($ticket['descricao']) ?></p>
    </div></div>

    <div class="panel"><div class="panel-body">
      <h2 class="h6 text-uppercase text-secondary">Resposta do administrador</h2>
      <?php if (trim((string)$ticket['resposta']) !== ''): ?>
        <p class="mb-0" style="white-space:pre-wrap"><?= e($ticket['resposta']) ?></p>
      <?php else: ?>
        <p class="text-secondary mb-0">Nenhuma resposta registrada ainda.</p>
      <?php endif; ?>
    </div></div>
  </div>

  <div class="col-lg-4">
    <div class="panel mb-4"><div class="panel-body">
      <h2 class="h6 text-uppercase text-secondary mb-3">Informações</h2>
      <dl class="row mb-0 small">
        <dt class="col-5 text-secondary">Autor</dt><dd class="col-7"><?= e($ticket['autor']) ?></dd>
        <dt class="col-5 text-secondary">E-mail</dt><dd class="col-7"><?= e($ticket['autor_email']) ?></dd>
        <dt class="col-5 text-secondary">Abertura</dt><dd class="col-7"><?= e(date('d/m/Y H:i', strtotime($ticket['created_at']))) ?></dd>
        <dt class="col-5 text-secondary">Atualização</dt><dd class="col-7 mb-0"><?= e(date('d/m/Y H:i', strtotime($ticket['updated_at']))) ?></dd>
      </dl>
    </div></div>

    <?php if ($user['perfil']==='admin'): ?>
    <div class="panel"><div class="panel-body">
      <h2 class="h6 text-uppercase text-secondary mb-3">Atendimento</h2>
      <form method="post" action="/ticket_update_status.php">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>">
        <div class="mb-3">
          <label class="form-label" for="status">Status</label>
          <select class="form-select" id="status" name="status">
            <?php foreach(['pendente','em_atendimento','resolvido'] as $s): ?>
              <option value="<?= $s ?>" <?= $ticket['status']===$s?'selected':'' ?>><?= e(ticket_status_label($s)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label" for="resposta">Resposta</label>
          <textarea class="form-control" id="resposta" name="resposta" rows="4" maxlength="5000"><?= e($ticket['resposta'] ?? '') ?></textarea>
        </div>
        <button class="btn btn-primary w-100" type="submit">Salvar atendimento</button>
      </form>
    </div></div>
    <?php endif; ?>
  </div>
</div>
