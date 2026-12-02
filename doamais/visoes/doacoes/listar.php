<?php
$thanks = ['Obrigado por doar!', 'Juntos por mais vidas!', 'Você é parte dessa corrente!'];
?>
<section class="banner banner-page">
    <div><h1>Minhas Doações <?= icone('heart', 30, 'outline') ?></h1><p>Confira seu histórico de doações e acompanhe sua jornada solidária!</p></div>
    <?php Visao::componente('mascote', ['heart' => true]); ?>
</section>

<div class="stat-cards">
    <div class="card stat-card"><?= icone('drop', 44) ?><div><small>Doações aprovadas</small><strong><?= (int) $total ?></strong></div></div>
    <div class="card stat-card"><?= icone('calendar', 44) ?><div><small>Última doação</small><strong><?= e(formatar_data($ultima)) ?></strong></div></div>
    <div class="card stat-card pink"><?= icone('heart', 40) ?><strong class="sm">Sua solidariedade faz a diferença!</strong></div>
</div>

<section class="card">
    <div class="card-head">
        <h3 class="title-ico"><?= icone('clock', 26) ?> Seu Histórico</h3>
        <?php if (!$mostrarTodas): ?>
            <a class="link-more pill-link" href="<?= e(url('/doacoes?todas=1')) ?>">Ver todas <?= icone('arrow', 16) ?></a>
        <?php endif; ?>
    </div>
    <?php if (!$historico): ?><p class="muted">Nenhuma doação registrada ainda.</p><?php endif; ?>
    <ul class="history history-lg">
        <?php foreach ($historico as $i => $d): ?>
            <?php [$stLabel, $stClass] = status_doacao($d['status']); ?>
            <li>
                <span class="hist-ico"><?= icone('drop', 26) ?></span>
                <div class="hist-main">
                    <strong><?= e(formatar_data($d['data_doacao'])) ?></strong>
                    <small><?= icone('pin', 15) ?> <?= e($d['local_coleta']) ?><?= !empty($d['local_cidade']) ? ' · ' . e($d['local_cidade']) . (!empty($d['local_uf']) ? '/' . e($d['local_uf']) : '') : '' ?><?= !empty($d['local_cnpj']) ? ' · CNPJ ' . e(formatar_cnpj($d['local_cnpj'])) : '' ?></small>
                </div>
                <span class="pill <?= e($stClass) ?>"><?= e($stLabel) ?></span>
                <a class="link-more" href="<?= e(url('/doacoes/' . (int) $d['id'] . '/comprovante')) ?>" target="_blank" rel="noopener">Comprovante</a>
                <?php if ($d['status'] === Doacao::APROVADA): ?>
                    <span class="thanks"><?= e($thanks[$i % count($thanks)]) ?> <?= icone('heart', 20) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="banner banner-next">
    <div class="next-block"><?= icone('calendar', 44) ?>
        <div>
            <small>Próxima doação possível</small>
            <strong><?= $proxima ? e(formatar_data($proxima)) : 'Agora mesmo!' ?></strong>
            <?php if ($proxima): ?><small>(após <?= (int) $intervalo ?> meses da última doação)</small><?php endif; ?>
        </div>
    </div>
    <div class="next-msg"><?= icone('heart', 34) ?><strong>Continue fazendo parte<br>dessa corrente do bem!</strong></div>
    <?php Visao::componente('mascote', ['heart' => true]); ?>
</section>

<section class="card form-card" id="registrar">
    <h3 class="title-ico"><?= icone('plus', 26) ?> Registrar nova doação</h3>
    <?php if ($abaixoDoPeso): ?>
        <p class="muted">Para doar é preciso ter mais de <strong><?= (int) $pesoMinimo ?> kg</strong>. Se seu peso mudou, atualize-o em <a href="<?= e(url('/perfil/editar')) ?>">Editar Perfil</a>.</p>
    <?php elseif (!$podeDoar): ?>
        <p class="muted">Você poderá registrar uma nova doação a partir de <strong><?= e(formatar_data($proxima)) ?></strong>.</p>
    <?php else: ?>
        <form method="post" action="<?= e(url('/doacoes')) ?>" enctype="multipart/form-data" class="form" novalidate>
            <?= campo_csrf() ?>
            <div class="local-busca" data-local-doacao data-url-doamais="<?= e(url('/hemocentros/buscar')) ?>">
                <label>Onde você doou? Hemocentro ou hospital
                    <input type="text" name="local_coleta" value="<?= e(antigo('local_coleta')) ?>" required autocomplete="off"
                           placeholder="Digite o nome, a cidade ou o CNPJ" data-local-campo>
                    <?= erro_campo('local_coleta') ?>
                </label>
                <input type="hidden" name="local_cnpj" value="<?= e(antigo('local_cnpj')) ?>">
                <input type="hidden" name="local_cidade" value="<?= e(antigo('local_cidade')) ?>">
                <input type="hidden" name="local_uf" value="<?= e(antigo('local_uf')) ?>">
                <ul class="local-sugestoes" role="listbox" data-local-lista hidden></ul>
                <div class="local-escolhido" data-local-escolhido hidden></div>
                <small class="busca-msg" data-local-msg>Pesquisamos em todos os hemocentros do Brasil e, pelo CNPJ, trazemos os dados oficiais.</small>
                <button type="button" class="btn btn-outline btn-sm" data-local-perto><?= icone('pin', 16) ?> Ver hemocentros perto de mim</button>
            </div>
            <div class="form-row">
                <label>Data da doação
                    <input type="date" name="data_doacao" value="<?= e(antigo('data_doacao', date('Y-m-d'))) ?>" max="<?= e(date('Y-m-d')) ?>" required>
                    <?= erro_campo('data_doacao') ?>
                </label>
                <label>Comprovante (JPG, PNG, WEBP ou PDF)
                    <input type="file" name="comprovante" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                    <?= erro_campo('comprovante') ?>
                </label>
            </div>
            <p class="muted">Seus <?= (int) config('pontos.por_doacao') ?> pontos são creditados assim que o comprovante for aprovado.</p>
            <div class="form-actions"><button class="btn btn-primary" type="submit">Enviar doação</button></div>
        </form>
    <?php endif; ?>
</section>
