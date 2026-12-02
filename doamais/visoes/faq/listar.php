<?php ?>
<section class="banner banner-page">
    <div><h1>FAQ <?= icone('help', 30, 'outline') ?></h1><p>Dúvidas frequentes sobre doação e o programa DoaMais.</p></div>
    <?php Visao::componente('mascote', ['heart' => true]); ?>
</section>

<section class="card faq">
    <?php foreach ($perguntas as $f): ?>
        <details>
            <summary><?= e($f['pergunta']) ?></summary>
            <p><?= e($f['resposta']) ?></p>
        </details>
    <?php endforeach; ?>
</section>
