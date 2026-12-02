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
<body class="auth-body">
<div class="auth-wrap">
    <section class="auth-hero">
        <?php Visao::componente('logo'); ?>
        <h1>Sua doação salva vidas.<br>E agora também <span>rende benefícios.</span></h1>
        <p>Doe sangue, acumule pontos e aproveite recompensas de parceiros especiais.</p>
        <?php Visao::componente('mascote', ['heart' => true]); ?>
    </section>

    <section class="auth-card">
        <?php foreach ($avisos as $a): ?>
            <div class="flash flash-<?= e($a['tipo']) ?>"><?= e($a['mensagem']) ?></div>
        <?php endforeach; ?>
        <?= $conteudo ?>
    </section>
</div>
<script src="<?= e(recurso('js/app.js')) ?>" defer></script>
</body>
</html>
