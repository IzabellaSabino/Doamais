<?php $pontos = (int) $usuario['pontos']; ?>
<section class="banner banner-page">
    <div><h1>Parcerias <?= icone('handshake', 30, 'outline') ?></h1><p>Descontos exclusivos para quem doa sangue.</p></div>
    <?php Visao::componente('mascote', ['heart' => true]); ?>
</section>

<section class="card">
    <h3 class="title-ico"><?= icone('handshake', 26) ?> Lojas parceiras</h3>
    <p class="muted">Você tem <strong><?= $pontos ?> pontos</strong>. Escolha um cupom e resgate.</p>
    <?php if (!$lojas): ?><p class="muted">Nenhuma loja parceira cadastrada.</p><?php endif; ?>
    <div class="store-list">
        <?php foreach ($lojas as $p): ?>
            <article class="store" id="loja-<?= (int) $p['id'] ?>">
                <header class="store-head">
                    <?php if (!empty($p['logo_url'])): ?>
                        <img src="<?= e($p['logo_url']) ?>" alt="" class="brand-logo">
                    <?php else: ?>
                        <span class="store-badge"><?= e(iniciais($p['nome'])) ?></span>
                    <?php endif; ?>
                    <div><strong><?= e($p['nome']) ?></strong><small><?= e($p['categoria']) ?></small></div>
                    <?php if (!empty($p['site_url'])): ?>
                        <a class="store-site" href="<?= e($p['site_url']) ?>" target="_blank" rel="noopener noreferrer">Visitar site →</a>
                    <?php endif; ?>
                </header>
                <?php $list = $cupons[(int) $p['id']] ?? []; ?>
                <?php if (!$list): ?><p class="muted">Nenhum cupom disponível no momento.</p><?php endif; ?>
                <ul class="coupon-list">
                    <?php foreach ($list as $c): $can = $pontos >= (int) $c['pontos_necessarios']; ?>
                        <li>
                            <div><strong><?= e($c['titulo']) ?></strong><small><?= (int) $c['pontos_necessarios'] ?> pontos</small></div>
                            <form method="post" action="<?= e(url('/recompensas/' . (int) $c['id'] . '/resgatar')) ?>">
                                <?= campo_csrf() ?>
                                <button class="btn btn-sm btn-primary" type="submit" <?= $can ? '' : 'disabled title="Faltam ' . ((int) $c['pontos_necessarios'] - $pontos) . ' pontos"' ?>>
                                    <?= $can ? 'Resgatar' : 'Bloqueado' ?>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($historico): ?>
<section class="card">
    <h3 class="title-ico"><?= icone('clock', 26) ?> Seus últimos cupons</h3>
    <ul class="history">
        <?php foreach ($historico as $h): ?>
            <li>
                <span class="hist-ico"><?= icone('gift', 22) ?></span>
                <div><strong><?= e($h['cupom_titulo']) ?></strong><small><?= e($h['loja_nome']) ?> · código <code><?= e($h['codigo_resgate']) ?></code> · válido até <?= e(formatar_data($h['data_validade'])) ?></small></div>
                <span class="pill <?= $h['status'] === 'Ativo' ? 'pill-green' : 'pill-pink' ?>"><?= e($h['status']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>
