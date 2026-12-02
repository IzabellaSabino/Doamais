<?php
/**
 * Inicialização do DoaMais: constantes, carregamento de classes, configuração,
 * erros e sessão. É carregado por publico/index.php (o único ponto de entrada).
 */
define('RAIZ', dirname(__DIR__));
define('PASTA_PUBLICA', RAIZ . '/publico');

// Carrega a classe procurando nas pastas nucleo/, controladores/ e modelos/
spl_autoload_register(static function (string $classe): void {
    foreach (['nucleo', 'controladores', 'modelos'] as $pasta) {
        $arquivo = RAIZ . '/' . $pasta . '/' . $classe . '.php';
        if (is_file($arquivo)) {
            require $arquivo;
            return;
        }
    }
});

require RAIZ . '/nucleo/auxiliares.php';

Configuracao::carregar(RAIZ);
date_default_timezone_set((string) Configuracao::obter('app.fuso_horario', 'America/Sao_Paulo'));

// debug = null → liga sozinho apenas em localhost
$__debug = Configuracao::obter('app.debug');
if ($__debug === null) {
    $__debug = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
}
define('MODO_DEBUG', (bool) $__debug);

error_reporting(E_ALL);
ini_set('display_errors', MODO_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
if (is_writable(RAIZ)) {
    ini_set('error_log', RAIZ . '/error.log');
}

Sessao::iniciar();

if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
