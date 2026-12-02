<section class="card">
    <h3 class="title-ico"><?= icone('search', 26) ?> Resultados<?= $q !== '' ? ' para “' . e($q) . '”' : '' ?></h3>
    <?php if ($q === ''): ?>
        <p class="muted">Digite algo na busca acima.</p>
    <?php elseif (!$lojas && !$cupons): ?>
        <p class="muted">Nada encontrado. Tente outro termo.</p>
    <?php endif; ?>

    <?php if ($lojas): ?><h4>Parceiros</h4>
        <ul class="plain"><?php foreach ($lojas as $p): ?>
            <li><a href="<?= e(url('/parcerias#loja-' . (int) $p['id'])) ?>"><?= e($p['nome']) ?></a> — <?= e($p['categoria']) ?></li>
        <?php endforeach; ?></ul>
    <?php endif; ?>
    <?php if ($cupons): ?><h4>Cupons</h4>
        <ul class="plain"><?php foreach ($cupons as $r): ?>
            <li><a href="<?= e(url('/recompensas')) ?>"><?= e($r['titulo']) ?></a> — <?= (int) $r['pontos_necessarios'] ?> pts</li>
        <?php endforeach; ?></ul>
    <?php endif; ?>
</section>
