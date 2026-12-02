<?php
/** Rotas do painel (hospital, admin e admin master). @var Roteador $roteador */

$roteador->get('/painel/doacoes',                 [PainelControlador::class, 'doacoes']);
$roteador->post('/painel/doacoes/{id}/aprovar',   [PainelControlador::class, 'aprovarDoacao']);
$roteador->post('/painel/doacoes/{id}/recusar',   [PainelControlador::class, 'recusarDoacao']);

$roteador->get('/painel/contas',                  [PainelControlador::class, 'contas']);
$roteador->post('/painel/contas/{id}/aprovar',    [PainelControlador::class, 'aprovarConta']);
$roteador->post('/painel/contas/{id}/recusar',    [PainelControlador::class, 'recusarConta']);

// Troca de senha (qualquer perfil logado)
$roteador->get('/conta/senha',  [SenhaControlador::class, 'mostrar']);
$roteador->post('/conta/senha', [SenhaControlador::class, 'salvar']);
