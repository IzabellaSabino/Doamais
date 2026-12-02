<section class="banner banner-page slim">
    <div>
        <h1>Alterar senha</h1>
        <p>Use uma senha forte, com pelo menos 8 caracteres.</p>
    </div>
</section>

<section class="card">
    <form method="post" action="<?= e(url('/conta/senha')) ?>" class="form" novalidate style="max-width:420px">
        <?= campo_csrf() ?>
        <label>Senha atual
            <input type="password" name="senha_atual" required autocomplete="current-password">
            <?= erro_campo('senha_atual') ?>
        </label>
        <label>Nova senha
            <input type="password" name="senha_nova" required minlength="8" autocomplete="new-password">
            <?= erro_campo('senha_nova') ?>
        </label>
        <label>Confirmar nova senha
            <input type="password" name="senha_confirmacao" required autocomplete="new-password">
            <?= erro_campo('senha_confirmacao') ?>
        </label>
        <button class="btn btn-primary" type="submit">Salvar nova senha</button>
    </form>
</section>
