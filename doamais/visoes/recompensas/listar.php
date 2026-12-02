<?php $pontos = (int) $usuario['pontos']; ?>
<section class="banner banner-page">
    <div><h1>Recompensas <?= icone('gift', 30, 'outline') ?></h1><p>Troque seus pontos por cupons das lojas parceiras.</p></div>
    <?php Visao::componente('mascote', ['heart' => true]); ?>
</section>

<div class="balance card"><?= icone('star', 34, 'gold') ?><div><small>Seu saldo</small><strong><?= $pontos ?> pontos</strong></div></div>

<?php if (!$cupons): ?><div class="card"><p class="muted">Nenhum cupom disponível no momento.</p></div><?php endif; ?>
<div class="cards-grid">
    <?php foreach ($cupons as $r): $can = $pontos >= (int) $r['pontos_necessarios']; ?>
        <article class="card reward-card">
            <span class="reward-ico"><?= icone('gift', 30) ?></span>
            <h3><?= e($r['titulo']) ?></h3>
            <p class="muted"><?= e($r['loja_nome']) ?> · <?= e($r['categoria']) ?></p>
            <div class="reward-foot">
                <strong><?= (int) $r['pontos_necessarios'] ?> pts</strong>
                <form method="post" action="<?= e(url('/recompensas/' . (int) $r['id'] . '/resgatar')) ?>">
                    <?= campo_csrf() ?>
                    <button class="btn btn-sm btn-primary" <?= $can ? '' : 'disabled' ?>><?= $can ? 'Resgatar' : 'Faltam ' . ((int) $r['pontos_necessarios'] - $pontos) ?></button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php if ($historico): ?>
<section class="card">
    <h3 class="title-ico"><?= icone('clock', 26) ?> Seus últimos resgates</h3>
    <ul class="history">
        <?php foreach ($historico as $h): ?>
            <li>
                <span class="hist-ico"><?= icone('gift', 22) ?></span>
                <div><strong><?= e($h['cupom_titulo']) ?></strong><small><?= e($h['loja_nome']) ?> · <?= e(date('d/m/Y', strtotime($h['data_resgate']))) ?> · código <code><?= e($h['codigo_resgate']) ?></code> · válido até <?= e(formatar_data($h['data_validade'])) ?></small></div>
                <span class="pill pill-green">-<?= (int) $h['pontos_necessarios'] ?> pts</span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>
