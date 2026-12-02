<h2>Cadastro de hospital</h2>
<p class="muted">Depois do envio, a administração analisa os dados. Você só consegue entrar após a aprovação.</p>
<form method="post" action="<?= e(url('/hospital/registro')) ?>" class="form" novalidate data-busca-hospital="<?= e(url('/hospital/verificar')) ?>">
    <?= campo_csrf() ?>

    <label>Nome do hospital
        <input type="text" name="nome" value="<?= e(antigo('nome')) ?>" required>
        <?= erro_campo('nome') ?>
        <small class="busca-msg" data-msg="nome" hidden></small>
    </label>
    <div class="form-row">
        <label>CNPJ
            <input type="text" name="cnpj" value="<?= e(antigo('cnpj')) ?>" required inputmode="numeric" placeholder="00.000.000/0000-00" maxlength="18" data-mascara="cnpj">
            <?= erro_campo('cnpj') ?>
            <small class="busca-msg" data-msg="cnpj" hidden></small>
        </label>
        <label>Telefone (com DDD)
            <input type="tel" name="telefone" value="<?= e(antigo('telefone')) ?>" required inputmode="tel" placeholder="(11) 90000-0000" maxlength="15" data-mascara="telefone" autocomplete="tel">
            <?= erro_campo('telefone') ?>
        </label>
    </div>
    <label>Nome do responsável
        <input type="text" name="responsavel" value="<?= e(antigo('responsavel')) ?>" required autocomplete="name">
        <?= erro_campo('responsavel') ?>
    </label>
    <label>E-mail institucional
        <input type="email" name="email" value="<?= e(antigo('email')) ?>" required autocomplete="email">
        <?= erro_campo('email') ?>
    </label>
    <label>Endereço
        <input type="text" name="endereco" value="<?= e(antigo('endereco')) ?>" required autocomplete="street-address">
        <?= erro_campo('endereco') ?>
    </label>
    <div class="form-row">
        <label>Cidade
            <input type="text" name="cidade" value="<?= e(antigo('cidade')) ?>" required autocomplete="address-level2">
            <?= erro_campo('cidade') ?>
        </label>
        <label>Estado
            <select name="uf" required>
                <option value="">Selecione</option>
                <?php foreach ($ufs as $uf): ?>
                    <option value="<?= e($uf) ?>" <?= antigo('uf') === $uf ? 'selected' : '' ?>><?= e($uf) ?></option>
                <?php endforeach; ?>
            </select>
            <?= erro_campo('uf') ?>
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
    <button class="btn btn-primary btn-block" type="submit">Enviar cadastro</button>
</form>
<p class="auth-alt">Hospital já aprovado? <a href="<?= e(url('/hospital/entrar')) ?>">Entrar</a></p>
