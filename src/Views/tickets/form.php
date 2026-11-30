<?php /** @var array $errors */ /** @var ?array $ticket */ /** @var string $mode */ $isEdit=$mode==='edit'; ?>
<div class="page-head">
  <div>
    <h1><?= $isEdit ? 'Editar chamado' : 'Novo chamado' ?></h1>
    <p><?= $isEdit ? 'Atualize as informações enquanto o chamado estiver pendente.' : 'Descreva o problema para que o suporte possa atender.' ?></p>
  </div>
</div>
<div class="panel"><div class="panel-body">
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label" for="titulo">Título</label>
      <input class="form-control <?= isset($errors['titulo'])?'is-invalid':'' ?>" id="titulo" name="titulo" required maxlength="160" value="<?= e($_POST['titulo'] ?? $ticket['titulo'] ?? '') ?>">
      <?php if(isset($errors['titulo'])): ?><div class="invalid-feedback"><?= e($errors['titulo']) ?></div><?php endif; ?>
    </div>
    <div class="mb-3">
      <label class="form-label" for="descricao">Descrição</label>
      <textarea class="form-control <?= isset($errors['descricao'])?'is-invalid':'' ?>" id="descricao" name="descricao" rows="5" required><?= e($_POST['descricao'] ?? $ticket['descricao'] ?? '') ?></textarea>
      <?php if(isset($errors['descricao'])): ?><div class="invalid-feedback"><?= e($errors['descricao']) ?></div><?php endif; ?>
    </div>
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <label class="form-label" for="categoria">Categoria</label>
        <select class="form-select <?= isset($errors['categoria'])?'is-invalid':'' ?>" id="categoria" name="categoria" required>
          <?php $cat=$_POST['categoria'] ?? $ticket['categoria'] ?? ''; foreach(['hardware'=>'Hardware','software'=>'Software','rede'=>'Rede','outros'=>'Outros'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $cat===$k?'selected':'' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <?php if(isset($errors['categoria'])): ?><div class="invalid-feedback"><?= e($errors['categoria']) ?></div><?php endif; ?>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="prioridade">Prioridade</label>
        <select class="form-select <?= isset($errors['prioridade'])?'is-invalid':'' ?>" id="prioridade" name="prioridade" required>
          <?php $pri=$_POST['prioridade'] ?? $ticket['prioridade'] ?? ''; foreach(['baixa'=>'Baixa','media'=>'Média','alta'=>'Alta'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $pri===$k?'selected':'' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <?php if(isset($errors['prioridade'])): ?><div class="invalid-feedback"><?= e($errors['prioridade']) ?></div><?php endif; ?>
      </div>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Salvar alterações' : 'Abrir chamado' ?></button>
      <a class="btn btn-outline-dark" href="<?= $isEdit ? '/ticket_view.php?id='.(int)$ticket['id'] : '/tickets.php' ?>">Cancelar</a>
    </div>
  </form>
</div></div>
