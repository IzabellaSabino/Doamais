<?php
/** Rotas da pessoa doadora. @var Roteador $roteador */

$roteador->get('/inicio',          [InicioControlador::class, 'index']);

$roteador->get('/perfil',          [PerfilControlador::class, 'ver']);
$roteador->get('/perfil/editar',   [PerfilControlador::class, 'editar']);
$roteador->post('/perfil',         [PerfilControlador::class, 'atualizar']);

$roteador->get('/doacoes',                  [DoacaoControlador::class, 'listar']);
$roteador->post('/doacoes',                 [DoacaoControlador::class, 'salvar']);
$roteador->get('/doacoes/{id}/comprovante', [DoacaoControlador::class, 'comprovante']);

$roteador->get('/recompensas',                [RecompensaControlador::class, 'listar']);
$roteador->post('/recompensas/{id}/resgatar', [RecompensaControlador::class, 'resgatar']);

$roteador->get('/parcerias', [ParceriaControlador::class, 'listar']);
$roteador->get('/faq',       [FaqControlador::class, 'listar']);
$roteador->get('/buscar',    [BuscaControlador::class, 'buscar']);
$roteador->get('/hemocentros/buscar', [HemocentroControlador::class, 'buscar']);
