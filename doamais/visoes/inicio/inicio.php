<?php ?>
<div class="dash">
    <section class="banner banner-hero">
        <div>
            <h1>Olá, <?= e(primeiro_nome($usuario['nome'])) ?>! <?= icone('heart', 34, 'outline') ?></h1>
            <p class="strong">Obrigado por fazer parte do DoaMais!</p>
            <p>Sua doação salva vidas e agora você também pode aproveitar benefícios incríveis.</p>
        </div>
        <?php Visao::componente('mascote'); ?>
    </section>

    <section class="card points-card">
        <h3><span class="ico-gold"><?= icone('trophy', 28) ?></span> Seus Pontos</h3>
        <div class="points-value"><strong><?= (int) $pontos ?></strong><span class="coins" aria-hidden="true"></span></div>
        <div class="progress" role="progressbar" aria-valuenow="<?= (int) $progresso ?>" aria-valuemin="0" aria-valuemax="100">
            <span style="width: <?= (int) $progresso ?>%"></span>
        </div>
        <div class="points-foot">
            <p>
                <?php if ($faltam > 0): ?>
                    Faltam <?= (int) $faltam ?> pontos para desbloquear novos benefícios!
                <?php else: ?>
                    Você desbloqueou todos os benefícios! 🎉
                <?php endif; ?>
            </p>
            <a class="round-btn" href="<?= e(url('/recompensas')) ?>" aria-label="Ver recompensas"><?= icone('arrow', 22) ?></a>
        </div>
    </section>

    <div class="stack">
        <section class="card">
            <h3 class="title-ico"><?= icone('drop', 26) ?> Seu Impacto</h3>
            <div class="impact">
                <div class="impact-stats">
                    <div class="stat"><?= icone('pulse', 34) ?><strong><?= (int) $total ?></strong><span>Doações<br>realizadas</span></div>
                    <div class="stat"><?= icone('users', 34) ?><strong><?= (int) $vidas ?></strong><span>Vidas<br>impactadas</span></div>
                    <div class="stat stat-date"><?= icone('calendar', 30) ?><span>Última doação</span><strong class="sm"><?= e(formatar_data($ultimaData)) ?></strong></div>
                </div>
                <div class="impact-note"><?= icone('heart', 34) ?><strong>Você faz<br>a diferença!</strong></div>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <h3 class="title-ico"><?= icone('clock', 26) ?> Seu Histórico</h3>
                <a class="link-more" href="<?= e(url('/doacoes?todas=1')) ?>">Ver todas <?= icone('arrow', 16) ?></a>
            </div>
            <?php if (!$historico): ?>
                <p class="muted">Você ainda não registrou doações. <a href="<?= e(url('/doacoes#registrar')) ?>">Registre a primeira!</a></p>
            <?php endif; ?>
            <ul class="history">
                <?php foreach ($historico as $d): ?>
                    <?php [$stLabel, $stClass] = status_doacao($d['status']); ?>
                    <li>
                        <span class="hist-ico"><?= icone('drop', 22) ?></span>
                        <div><strong><?= e(formatar_data($d['data_doacao'])) ?></strong><small><?= e($d['local_coleta']) ?></small></div>
                        <span class="pill <?= e($stClass) ?>"><?= e($stLabel) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card" id="mapaHemocentros" data-mapa-hemocentros>
            <h3 class="title-ico"><?= icone('pin', 26) ?> Hemocentros perto de você</h3>
            <p class="muted" data-mapa-texto>Permita o acesso à sua localização para ver os pontos de doação de sangue mais próximos.</p>
            <button type="button" class="btn btn-primary" data-mapa-botao>Usar minha localização</button>
            <div class="mapa-caixa" data-mapa-caixa hidden></div>
            <ol class="mapa-lista" data-mapa-lista></ol>
            <small class="muted">Sua localização fica só no seu navegador e não é salva no DoaMais. Os dados dos locais vêm do OpenStreetMap e podem estar incompletos: confirme horário e requisitos com o local antes de ir.</small>
        </section>
    </div>

    <div class="stack">
        <section class="card">
            <div class="card-head">
                <h3 class="title-ico"><?= icone('handshake', 26) ?> Parcerias Especiais</h3>
                <a class="link-more" href="<?= e(url('/parcerias')) ?>">Ver todas <?= icone('arrow', 16) ?></a>
            </div>
            <div class="partners-grid">
                <?php foreach ($lojas as $p) Visao::componente('loja_cartao', ['p' => $p]); ?>
            </div>
        </section>

        <section class="banner banner-cta">
            <div>
                <h3>Doe, acumule pontos<br>e aproveite recompensas!</h3>
                <p>Quanto mais você doa, mais benefícios você conquista.</p>
                <a class="btn btn-dark" href="<?= e(url('/recompensas')) ?>">Saiba mais <?= icone('arrow', 18) ?></a>
            </div>
            <?php Visao::componente('mascote', ['heart' => true]); ?>
        </section>
    </div>
</div>
