<section class="banner banner-page">
    <div><h1>Meu Perfil <?= icone('heart', 30, 'outline') ?></h1><p>Confira e edite suas informações pessoais.</p></div>
    <?php Visao::componente('mascote', ['heart' => true]); ?>
</section>

<div class="profile-grid">
    <aside class="card profile-card">
        <div class="avatar-xl-wrap">
            <span class="avatar-xl avatar-initials"><?= e(iniciais($usuario['nome'])) ?></span>
        </div>
        <h2><?= e($usuario['nome']) ?></h2>

        <ul class="mini-info">
            <li><?= icone('mail', 22) ?> <?= e($usuario['email']) ?></li>
            <li><?= icone('calendar', 22) ?> <?= e(formatar_data($usuario['data_nascimento'])) ?></li>
            <li><?= icone('drop', 22) ?> Tipo <?= e($usuario['tipo_sanguineo']) ?></li>
        </ul>
        <a class="btn btn-outline btn-block" href="<?= e(url('/perfil/editar')) ?>"><?= icone('pencil', 18) ?> Editar Perfil</a>
    </aside>

    <div class="stack">
        <section class="card">
            <h3 class="title-ico"><?= icone('heart', 26) ?> Meu sistema de recompensas</h3>
            <p class="muted">Participe, acumule pontos e troque por benefícios exclusivos!</p>
            <div class="reward-row">
                <div class="reward-points"><?= icone('star', 40, 'gold') ?><strong><?= (int) $usuario['pontos'] ?></strong> pontos</div>
                <div class="reward-cta"><?= icone('gift', 36) ?><a href="<?= e(url('/recompensas')) ?>"><strong>Troque por benefícios<br>em nossas campanhas!</strong></a></div>
            </div>
            <p class="muted">Saldo de cashback: <strong>R$ <?= e(number_format((float) $usuario['saldo_cashback'], 2, ',', '.')) ?></strong></p>
        </section>

        <section class="card">
            <h3 class="title-ico"><?= icone('heart', 26) ?> Suas informações</h3>
            <div class="info-grid">
                <div class="info"><?= icone('user', 22) ?><div><small>Nome completo:</small><strong><?= e($usuario['nome']) ?></strong></div></div>
                <div class="info"><?= icone('mail', 22) ?><div><small>E-mail:</small><strong><?= e($usuario['email']) ?></strong></div></div>
                <div class="info"><?= icone('calendar', 22) ?><div><small>Data de nascimento:</small><strong><?= e(formatar_data($usuario['data_nascimento'])) ?></strong></div></div>
                <div class="info"><?= icone('drop', 22) ?><div><small>Tipo sanguíneo:</small><strong><?= e($usuario['tipo_sanguineo']) ?></strong></div></div>
                <div class="info"><?= icone('user', 22) ?><div><small>Sexo:</small><strong><?= e($sexos[$usuario['sexo']] ?? '—') ?></strong></div></div>
                <div class="info"><?= icone('pulse', 22) ?><div><small>Peso:</small><strong><?= e(rtrim(rtrim(number_format((float) $usuario['peso'], 2, ',', ''), '0'), ',')) ?> kg</strong></div></div>
            </div>
        </section>

        <section class="banner banner-note">
            <?= icone('megaphone', 44) ?>
            <div><h3>Mantenha seus dados atualizados!</h3><p>Seu peso e tipo sanguíneo ajudam a confirmar sua aptidão para doar.</p></div>
        </section>
    </div>
</div>
