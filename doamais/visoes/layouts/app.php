<?php
$avisos = Sessao::pegarAvisos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'DoaMais') ?> · <?= e(config('app.nome')) ?></title>
    <meta name="theme-color" content="#c8102e">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(recurso('css/estilo.css')) ?>">
</head>
<body>
<div class="app">
    <?php Visao::componente('menu_lateral'); ?>
    <div class="sidebar-backdrop" id="backdrop"></div>

    <div class="main">
        <?php Visao::componente('barra_superior'); ?>

        <?php if ($avisos): ?>
            <div class="flashes" role="status">
                <?php foreach ($avisos as $a): ?>
                    <div class="flash flash-<?= e($a['tipo']) ?>"><?= e($a['mensagem']) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <main class="content"><?= $conteudo ?></main>
    </div>
</div>
<script src="<?= e(recurso('js/app.js')) ?>" defer></script>
</body>
</html>
