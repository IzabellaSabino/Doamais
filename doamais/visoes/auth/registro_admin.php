<h2>Cadastro de administrador</h2>
<p class="muted">O pedido é analisado pelo administrador master. Você só consegue entrar após a aprovação.</p>
<form method="post" action="<?= e(url('/admin/registro')) ?>" class="form" novalidate>
    <?= campo_csrf() ?>

    <label>Nome completo
        <input type="text" name="nome" value="<?= e(antigo('nome')) ?>" required autocomplete="name">
        <?= erro_campo('nome') ?>
    </label>
    <div class="form-row">
        <label>CPF
            <input type="text" name="cpf" value="<?= e(antigo('cpf')) ?>" required inputmode="numeric" placeholder="000.000.000-00" maxlength="14" data-mascara="cpf">
            <?= erro_campo('cpf') ?>
        </label>
        <label>Telefone (com DDD)
            <input type="tel" name="telefone" value="<?= e(antigo('telefone')) ?>" required inputmode="tel" placeholder="(11) 90000-0000" maxlength="15" data-mascara="telefone" autocomplete="tel">
            <?= erro_campo('telefone') ?>
        </label>
    </div>
    <label>Cargo ou setor
        <input type="text" name="cargo" value="<?= e(antigo('cargo')) ?>" required>
        <?= erro_campo('cargo') ?>
    </label>
    <label>E-mail
        <input type="email" name="email" value="<?= e(antigo('email')) ?>" required autocomplete="email">
        <?= erro_campo('email') ?>
    </label>

    <div class="form-row">
        <label>Senha
            <input type="password" name="senha" required minlength="8" autocomplete="new-password">
            <?= erro_campo('senha') ?>
        </label>
        <label>Confirmar senha
            <input type="password" name="senha_confirmacao" required autocomplete="new-password">
            <?= erro_campo('senha_confirmacao') ?>
        </label>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Enviar cadastro</button>
</form>
<p class="auth-alt">Já foi aprovado? <a href="<?= e(url('/admin/entrar')) ?>">Entrar</a></p>
