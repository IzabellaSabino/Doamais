<?php
/** Rotas públicas: entrar, registro e sair (uma "porta" para cada tipo de usuário). @var Roteador $roteador */

$roteador->get('/', [AuthControlador::class, 'raiz']);

// Pessoa (doador)
$roteador->get('/entrar',    [AuthControlador::class, 'mostrarEntrar']);
$roteador->post('/entrar',   [AuthControlador::class, 'entrar']);
$roteador->get('/registro',  [AuthControlador::class, 'mostrarRegistro']);
$roteador->post('/registro', [AuthControlador::class, 'registrar']);

// Hospital
$roteador->get('/hospital/entrar',     [AuthControlador::class, 'mostrarEntrarHospital']);
$roteador->post('/hospital/entrar',    [AuthControlador::class, 'entrarHospital']);
$roteador->get('/hospital/registro',   [AuthControlador::class, 'mostrarRegistroHospital']);
$roteador->post('/hospital/registro',  [AuthControlador::class, 'registrarHospital']);
$roteador->get('/hospital/verificar',   [AuthControlador::class, 'verificarHospital']);

// Administrador (e administrador master)
$roteador->get('/admin/entrar',     [AuthControlador::class, 'mostrarEntrarAdmin']);
$roteador->post('/admin/entrar',    [AuthControlador::class, 'entrarAdmin']);
$roteador->get('/admin/registro',   [AuthControlador::class, 'mostrarRegistroAdmin']);
$roteador->post('/admin/registro',  [AuthControlador::class, 'registrarAdmin']);

$roteador->post('/sair', [AuthControlador::class, 'sair']);
