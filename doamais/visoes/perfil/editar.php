<section class="banner banner-page slim">
    <div><h1>Editar Perfil</h1><p>Atualize seus dados pessoais.</p></div>
</section>

<section class="card form-card">
    <form method="post" action="<?= e(url('/perfil')) ?>" class="form" novalidate>
        <?= campo_csrf() ?>
        <div class="form-row">
            <label>Nome completo
                <input type="text" name="nome" value="<?= e(antigo('nome', $usuario['nome'])) ?>" required>
                <?= erro_campo('nome') ?>
            </label>
            <label>E-mail
                <input type="email" name="email" value="<?= e(antigo('email', $usuario['email'])) ?>" required>
                <?= erro_campo('email') ?>
            </label>
        </div>
        <div class="form-row">
            <label>Data de nascimento
                <input type="date" name="data_nascimento" value="<?= e(antigo('data_nascimento', $usuario['data_nascimento'])) ?>" max="<?= e(date('Y-m-d')) ?>" required>
                <?= erro_campo('data_nascimento') ?>
            </label>
            <label>Tipo sanguíneo
                <?php $bt = antigo('tipo_sanguineo', $usuario['tipo_sanguineo']); ?>
                <select name="tipo_sanguineo" required>
                    <?php foreach ($tiposSanguineos as $t): ?>
                        <option value="<?= e($t) ?>" <?= $bt === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erro_campo('tipo_sanguineo') ?>
            </label>
        </div>
        <div class="form-row">
            <label>Sexo
                <?php $sx = antigo('sexo', $usuario['sexo']); ?>
                <select name="sexo" required>
                    <?php foreach ($sexos as $k => $label): ?>
                        <option value="<?= e($k) ?>" <?= $sx === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erro_campo('sexo') ?>
            </label>
            <label>Peso (kg)
                <input type="number" name="peso" value="<?= e(antigo('peso', $usuario['peso'])) ?>" min="20" max="400" step="0.1" inputmode="decimal" required>
                <?= erro_campo('peso') ?>
            </label>
        </div>
        <div class="form-actions">
            <a class="btn btn-outline" href="<?= e(url('/perfil')) ?>">Cancelar</a>
            <button class="btn btn-primary" type="submit">Salvar alterações</button>
        </div>
    </form>
</section>
