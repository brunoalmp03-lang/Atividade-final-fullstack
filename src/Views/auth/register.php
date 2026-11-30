<?php /** @var array $errors */ ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-kicker"><i class="bi bi-person-plus"></i> Cadastro</div>
    <h1>Criar conta</h1>
    <p class="mb-4">Cadastre-se para abrir e acompanhar chamados de suporte.</p>
    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="nome">Nome</label>
        <input class="form-control <?= isset($errors['nome'])?'is-invalid':'' ?>" id="nome" name="nome" required maxlength="120" value="<?= old('nome') ?>">
        <?php if(isset($errors['nome'])): ?><div class="invalid-feedback"><?= e($errors['nome']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>" id="email" name="email" type="email" required maxlength="190" value="<?= old('email') ?>">
        <?php if(isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label" for="senha">Senha</label>
        <input class="form-control <?= isset($errors['senha'])?'is-invalid':'' ?>" id="senha" name="senha" type="password" required minlength="8">
        <div class="form-text">Mínimo de 8 caracteres.</div>
        <?php if(isset($errors['senha'])): ?><div class="invalid-feedback"><?= e($errors['senha']) ?></div><?php endif; ?>
      </div>
      <div class="mb-4">
        <label class="form-label" for="confirmacao_senha">Confirmação de senha</label>
        <input class="form-control <?= isset($errors['confirmacao_senha'])?'is-invalid':'' ?>" id="confirmacao_senha" name="confirmacao_senha" type="password" required minlength="8">
        <?php if(isset($errors['confirmacao_senha'])): ?><div class="invalid-feedback"><?= e($errors['confirmacao_senha']) ?></div><?php endif; ?>
      </div>
      <button class="btn btn-primary w-100" type="submit">Cadastrar</button>
    </form>
    <p class="small text-secondary mt-4 mb-0">Já tem conta? <a href="/login.php">Entrar</a></p>
  </div>
</div>
