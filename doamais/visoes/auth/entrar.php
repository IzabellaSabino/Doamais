<?php
$abas = [
    'doador'   => ['/entrar',          'Doador',   'drop'],
    'hospital' => ['/hospital/entrar', 'Hospital', 'pulse'],
    'admin'    => ['/admin/entrar',    'Admin',    'lock'],
];
$dicas = [
    'doador'   => ['E-mail', 'voce@email.com'],
    'hospital' => ['CNPJ ou e-mail', '00.000.000/0000-00 ou e-mail'],
    'admin'    => ['E-mail', 'admin@email.com'],
];
?>
<nav class="auth-tabs" aria-label="Tipo de conta">
    <?php foreach ($abas as $chave => [$caminho, $rotulo, $ico]): ?>
        <a href="<?= e(url($caminho)) ?>" class="<?= $chave === $porta ? 'on' : '' ?>" <?= $chave === $porta ? 'aria-current="page"' : '' ?>>
            <?= icone($ico, 18) ?> <?= e($rotulo) ?>
        </a>
    <?php endforeach; ?>
</nav>

<h2><?= e($config['titulo']) ?></h2>
<p class="muted"><?= e($config['subtitulo']) ?></p>
<form method="post" action="<?= e(url($config['entrar'])) ?>" class="form" novalidate data-lembrar="<?= e($porta) ?>">
    <?= campo_csrf() ?>
    <label><?= e($dicas[$porta][0]) ?>
        <input type="<?= e($config['tipo_campo']) ?>" name="identificador" value="<?= e(antigo('identificador')) ?>" required autofocus
               autocomplete="<?= e($config['autocomplete']) ?>" placeholder="<?= e($dicas[$porta][1]) ?>"
               <?= $porta === 'hospital' ? 'data-mascara="cnpj-ou-email" inputmode="email"' : '' ?>>
    </label>
    <label>Senha
        <input type="password" name="senha" required autocomplete="current-password" placeholder="Sua senha">
    </label>
    <label class="check">
        <input type="checkbox" name="lembrar" value="1" data-lembrar-check> Lembrar <?= $porta === 'hospital' ? 'o CNPJ/e-mail' : 'meu e-mail' ?> neste aparelho
    </label>
    <button class="btn btn-primary btn-block" type="submit">Entrar</button>
</form>

<p class="auth-ajuda muted">
    <?php if ($porta === 'hospital'): ?>
        Esqueceu a senha? Peça ao administrador do DoaMais para conferir seu cadastro.
    <?php elseif ($porta === 'doador'): ?>
        Esqueceu a senha? Fale com a administração do DoaMais para redefinir.
    <?php else: ?>
        Área restrita. Contas de administrador são aprovadas pelo administrador master.
    <?php endif; ?>
</p>

<?php if ($porta !== 'admin'): ?>
    <p class="auth-alt">Ainda não tem conta? <a href="<?= e(url($config['registro'])) ?>"><?= $porta === 'hospital' ? 'Cadastre seu hospital' : 'Cadastre-se' ?></a></p>
<?php else: ?>
    <p class="auth-alt">Quer ser administrador? <a href="<?= e(url($config['registro'])) ?>">Solicite o cadastro</a></p>
<?php endif; ?>
<p class="auth-alt auth-voltar"><a href="<?= e(url('/')) ?>">&larr; Voltar ao início</a></p>
