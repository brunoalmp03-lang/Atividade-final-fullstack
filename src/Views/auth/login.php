<?php /** @var string $error */ ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-kicker"><i class="bi bi-shield-lock"></i> Acesso seguro</div>
    <h1>Entrar</h1>
    <p class="mb-4">Acesse o painel para abrir ou atender chamados.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" id="email" name="email" type="email" required maxlength="190" value="<?= old('email') ?>" autocomplete="username">
      </div>
      <div class="mb-4">
        <label class="form-label" for="senha">Senha</label>
        <input class="form-control" id="senha" name="senha" type="password" required autocomplete="current-password">
      </div>
      <button class="btn btn-primary w-100" type="submit">Entrar</button>
    </form>
    <p class="small text-secondary mt-4 mb-0">Não tem conta? <a href="/register.php">Cadastrar</a></p>
  </div>
</div>
