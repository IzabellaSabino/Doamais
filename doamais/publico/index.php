<?php
/**
 * ÚNICO ponto de entrada do DoaMais: todo endereço passa por aqui.
 * As rotas ficam em rotas/ (uma lista por área do sistema).
 */
if (PHP_VERSION_ID < 70400) {
    http_response_code(500);
    exit('O DoaMais precisa de PHP 7.4 ou mais novo. Versão deste servidor: ' . PHP_VERSION
        . '. No InfinityFree, troque em Control Panel > Software > PHP Version (ou "Select PHP Version").');
}

try {
    require dirname(__DIR__) . '/nucleo/iniciar.php';
} catch (Throwable $e) {
    @error_log((string) $e);
    http_response_code(500);
    $detalhe = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true)
        ? '<pre style="white-space:pre-wrap">' . htmlspecialchars((string) $e) . '</pre>'
        : '<p>Abra <code>/diagnostico.php</code> para ver o que está faltando (e apague esse arquivo depois).</p>';
    exit('<!doctype html><meta charset="utf-8"><title>Erro</title><body style="font-family:sans-serif;padding:24px"><h1>Erro ao iniciar o DoaMais</h1>' . $detalhe);
}

try {
    $roteador = new Roteador();
    require RAIZ . '/rotas/AuthIndex.php';    // entrar, registro, sair
    require RAIZ . '/rotas/DoadorIndex.php';  // telas da pessoa doadora
    require RAIZ . '/rotas/AdminIndex.php';   // painel: hospital, admin e admin master
    $roteador->despachar(new Requisicao());
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    if (MODO_DEBUG) {
        echo '<pre style="padding:20px;white-space:pre-wrap">' . e((string) $e) . '</pre>';
    } else {
        Visao::renderizar('erros/500', ['titulo' => 'Erro interno'], 'auth');
    }
}
