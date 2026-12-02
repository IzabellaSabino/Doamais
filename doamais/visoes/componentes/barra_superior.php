<?php
$logado   = Autenticacao::usuario();
$ehDoador = ($logado['perfil'] ?? '') === Usuario::PERFIL_DOADOR;
?>
<header class="topbar">
    <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Abrir menu"><?= icone('menu', 24) ?></button>

    <?php if ($ehDoador): ?>
        <form class="search" method="get" action="<?= e(url('/buscar')) ?>" role="search">
            <?= icone('search', 22) ?>
            <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Buscar parceiros ou cupons..." maxlength="60" aria-label="Buscar">
        </form>
    <?php else: ?>
        <div class="search" style="visibility:hidden"></div>
    <?php endif; ?>

    <div class="topbar-right">
        <<?= $ehDoador ? 'a href="' . e(url('/perfil')) . '"' : 'div' ?> class="user-chip">
            <span class="avatar avatar-initials"><?= e(iniciais($logado['nome'])) ?></span>
            <span class="user-name"><?= e($logado['nome']) ?><?= $ehDoador ? '' : ' · ' . e(nome_perfil($logado['perfil'])) ?></span>
        </<?= $ehDoador ? 'a' : 'div' ?>>
    </div>
</header>
