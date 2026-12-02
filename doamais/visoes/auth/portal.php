<h2>Bem-vindo ao DoaMais</h2>
<p class="muted">Como você quer continuar?</p>

<div class="portal">
    <div class="portal-card">
        <span class="portal-ico"><?= icone('drop', 34) ?></span>
        <div class="portal-info">
            <strong>Sou doador</strong>
            <small>Registre suas doações, acumule pontos e troque por cupons.</small>
            <div class="portal-acoes">
                <a class="btn btn-primary btn-sm" href="<?= e(url('/entrar')) ?>">Entrar</a>
                <a class="btn btn-outline btn-sm" href="<?= e(url('/registro')) ?>">Criar conta</a>
            </div>
        </div>
    </div>

    <div class="portal-card">
        <span class="portal-ico"><?= icone('pulse', 34) ?></span>
        <div class="portal-info">
            <strong>Sou hospital ou hemocentro</strong>
            <small>Confirme as doações feitas na sua unidade usando o CNPJ.</small>
            <div class="portal-acoes">
                <a class="btn btn-primary btn-sm" href="<?= e(url('/hospital/entrar')) ?>">Entrar</a>
                <a class="btn btn-outline btn-sm" href="<?= e(url('/hospital/registro')) ?>">Cadastrar hospital</a>
            </div>
        </div>
    </div>
</div>

<p class="auth-alt"><a href="<?= e(url('/admin/entrar')) ?>"><?= icone('lock', 14) ?> Acesso da administração</a></p>
