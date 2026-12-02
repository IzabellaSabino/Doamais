<section class="banner banner-page slim">
    <div>
        <h1>Aprovar contas</h1>
        <p><?= $usuario['perfil'] === Usuario::PERFIL_MASTER
            ? 'Como administrador master, você aprova administradores e hospitais.'
            : 'Você aprova os cadastros de hospitais. Administradores são aprovados pelo administrador master.' ?></p>
    </div>
</section>

<section class="card">
    <?php if (!$pendentes): ?><p class="muted">Nenhum cadastro aguardando aprovação.</p><?php endif; ?>
    <ul class="history history-lg">
        <?php foreach ($pendentes as $c): ?>
            <li>
                <span class="hist-ico"><?= icone($c['perfil'] === 'hospital' ? 'pulse' : 'user', 26) ?></span>
                <div class="hist-main">
                    <strong><?= e($c['nome']) ?></strong>
                    <small><?= e(nome_perfil($c['perfil'])) ?> · <?= e($c['email']) ?> · pedido em <?= e(formatar_data($c['criado_em'])) ?></small>
                    <?php if ($c['perfil'] === Usuario::PERFIL_HOSPITAL): ?>
                        <small class="detalhes-conta">
                            <span>CNPJ <?= e(formatar_cnpj($c['cnpj'])) ?></span>
                            <span>Responsável: <?= e($c['responsavel']) ?></span>
                            <span>Tel. <?= e(formatar_telefone($c['telefone'])) ?></span>
                            <span><?= e($c['endereco']) ?>, <?= e($c['cidade']) ?>/<?= e($c['uf']) ?></span>
                        </small>
                    <?php else: ?>
                        <small class="detalhes-conta">
                            <span>CPF <?= e(formatar_cpf($c['cpf'])) ?></span>
                            <span>Cargo: <?= e($c['cargo']) ?></span>
                            <span>Tel. <?= e(formatar_telefone($c['telefone'])) ?></span>
                        </small>
                    <?php endif; ?>
                </div>
                <form method="post" action="<?= e(url('/painel/contas/' . (int) $c['id'] . '/aprovar')) ?>" class="inline-form">
                    <?= campo_csrf() ?><button class="btn btn-sm btn-primary" type="submit">Aprovar</button>
                </form>
                <form method="post" action="<?= e(url('/painel/contas/' . (int) $c['id'] . '/recusar')) ?>" class="inline-form">
                    <?= campo_csrf() ?><button class="btn btn-sm btn-outline" type="submit">Recusar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
