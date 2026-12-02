<h2>Criar conta</h2>
<p class="muted">Cadastro de pessoa doadora. Leva menos de um minuto.</p>
<form method="post" action="<?= e(url('/registro')) ?>" class="form" novalidate>
    <?= campo_csrf() ?>

    <label>Nome completo
        <input type="text" name="nome" value="<?= e(antigo('nome')) ?>" required autocomplete="name">
        <?= erro_campo('nome') ?>
    </label>
    <label>E-mail
        <input type="email" name="email" value="<?= e(antigo('email')) ?>" required autocomplete="email">
        <?= erro_campo('email') ?>
    </label>

    <div class="form-row">
        <label>Nascimento
            <input type="date" name="data_nascimento" value="<?= e(antigo('data_nascimento')) ?>" max="<?= e(date('Y-m-d')) ?>">
            <?= erro_campo('data_nascimento') ?>
        </label>
        <label>Tipo sanguíneo
            <select name="tipo_sanguineo">
                <option value="">Selecione</option>
                <?php foreach ($tiposSanguineos as $t): ?>
                    <option value="<?= e($t) ?>" <?= antigo('tipo_sanguineo') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo('tipo_sanguineo') ?>
        </label>
    </div>
    <div class="form-row">
        <label>Sexo
            <select name="sexo">
                <option value="">Selecione</option>
                <?php foreach ($sexos as $k => $rotulo): ?>
                    <option value="<?= e($k) ?>" <?= antigo('sexo') === $k ? 'selected' : '' ?>><?= e($rotulo) ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo('sexo') ?>
        </label>
        <label>Peso (kg)
            <input type="number" name="peso" value="<?= e(antigo('peso')) ?>" min="20" max="400" step="0.1" inputmode="decimal">
            <?= erro_campo('peso') ?>
        </label>
    </div>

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
    <button class="btn btn-primary btn-block" type="submit">Criar conta</button>
</form>
<p class="auth-alt">Já tem conta? <a href="<?= e(url('/entrar')) ?>">Entrar</a></p>
<p class="auth-alt">É um hospital? <a href="<?= e(url('/hospital/registro')) ?>">Cadastre-se aqui</a></p>
