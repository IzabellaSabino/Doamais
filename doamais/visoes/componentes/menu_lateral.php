<?php
$logado = Autenticacao::usuario();

if (($logado['perfil'] ?? '') === Usuario::PERFIL_DOADOR) {
    $menu = [
        ['/inicio',      'Início',         'home'],
        ['/perfil',      'Meu Perfil',     'user'],
        ['/doacoes',     'Minhas Doações', 'drop'],
        ['/recompensas', 'Recompensas',    'gift'],
        ['/parcerias',   'Parcerias',      'handshake'],
        ['/faq',         'FAQ',            'help'],
    ];
} else {
    // hospital, admin e admin master
    $menu = [['/painel/doacoes', 'Aprovar doações', 'drop']];
    if (in_array($logado['perfil'] ?? '', [Usuario::PERFIL_ADMIN, Usuario::PERFIL_MASTER], true)) {
        $menu[] = ['/painel/contas', 'Aprovar contas', 'users'];
    }
}
$menu[] = ['/conta/senha', 'Alterar senha', 'lock'];
?>
<aside class="sidebar" id="sidebar">
    <?php Visao::componente('logo'); ?>
    <nav class="nav" aria-label="Menu principal">
        <?php foreach ($menu as [$caminho, $rotulo, $icone]): ?>
            <a href="<?= e(url($caminho)) ?>" class="nav-link<?= esta_ativo($caminho) ?>">
                <?= icone($icone, 24) ?><span><?= e($rotulo) ?></span>
            </a>
        <?php endforeach; ?>
        <hr>
        <form method="post" action="<?= e(url('/sair')) ?>">
            <?= campo_csrf() ?>
            <button type="submit" class="nav-link nav-button"><?= icone('logout', 24) ?><span>Sair</span></button>
        </form>
    </nav>
    <div class="sidebar-deco" aria-hidden="true">
        <svg viewBox="0 0 200 150">
            <path d="M100 138C30 92 14 66 14 44a34 34 0 0 1 86-4a34 34 0 0 1 86 4c0 22-16 48-86 94z" fill="none" stroke="#f7b7c4" stroke-width="10"/>
            <path d="M100 52C100 52 82 74 82 88a18 18 0 0 0 36 0C118 74 100 52 100 52z" fill="#d6142f"/>
        </svg>
    </div>
</aside>
