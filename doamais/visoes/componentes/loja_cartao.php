<?php
/** @var array $p  loja parceira (lojas_parceiras) */
?>
<article class="partner-tile">
    <div class="brand">
        <?php if (!empty($p['logo_url'])): ?>
            <img src="<?= e($p['logo_url']) ?>" alt="<?= e($p['nome']) ?>" class="brand-logo">
        <?php else: ?>
            <?= e($p['nome']) ?>
        <?php endif; ?>
    </div>
    <p><?= e($p['categoria']) ?></p>
    <?php if (!empty($p['site_url'])): ?>
        <a class="btn btn-sm btn-primary" href="<?= e($p['site_url']) ?>" target="_blank" rel="noopener noreferrer">Ver cupons</a>
    <?php else: ?>
        <a class="btn btn-sm btn-primary" href="<?= e(url('/parcerias#loja-' . (int) $p['id'])) ?>">Ver cupons</a>
    <?php endif; ?>
</article>
