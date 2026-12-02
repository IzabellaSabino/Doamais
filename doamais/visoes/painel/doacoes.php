<section class="banner banner-page slim">
    <div><h1>Aprovar doações</h1><p>Confira os comprovantes. Ao aprovar, o doador recebe <?= (int) $pontos ?> pontos.<?= ($usuario['perfil'] === Usuario::PERFIL_HOSPITAL) ? ' Aqui aparecem as doações feitas no seu CNPJ e as sem CNPJ informado.' : '' ?></p></div>
</section>

<section class="card">
    <?php if (!$doacoes): ?><p class="muted">Nenhuma doação registrada.</p><?php endif; ?>
    <ul class="history history-lg">
        <?php foreach ($doacoes as $d): ?>
            <?php [$stLabel, $stClass] = status_doacao($d['status']); ?>
            <li>
                <span class="hist-ico"><?= icone('drop', 26) ?></span>
                <div class="hist-main">
                    <strong><?= e($d['usuario_nome']) ?> · <?= e(formatar_data($d['data_doacao'])) ?></strong>
                    <small><?= icone('pin', 15) ?> <?= e($d['local_coleta']) ?><?= !empty($d['local_cidade']) ? ' · ' . e($d['local_cidade']) . (!empty($d['local_uf']) ? '/' . e($d['local_uf']) : '') : '' ?><?= !empty($d['local_cnpj']) ? ' · CNPJ ' . e(formatar_cnpj($d['local_cnpj'])) : ' · CNPJ não informado' ?></small>
                    <small><?= e($d['usuario_email']) ?></small>
                </div>
                <span class="pill <?= e($stClass) ?>"><?= e($stLabel) ?></span>
                <a class="link-more" href="<?= e(url('/doacoes/' . (int) $d['id'] . '/comprovante')) ?>" target="_blank" rel="noopener">Comprovante</a>
                <?php if ($d['status'] === Doacao::PENDENTE): ?>
                    <form method="post" action="<?= e(url('/painel/doacoes/' . (int) $d['id'] . '/aprovar')) ?>" class="inline-form">
                        <?= campo_csrf() ?><button class="btn btn-sm btn-primary" type="submit">Aprovar</button>
                    </form>
                    <form method="post" action="<?= e(url('/painel/doacoes/' . (int) $d['id'] . '/recusar')) ?>" class="inline-form">
                        <?= campo_csrf() ?><button class="btn btn-sm btn-outline" type="submit">Recusar</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
