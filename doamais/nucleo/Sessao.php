<?php
/** Sessão, mensagens de aviso (flash) e dados antigos de formulário. */
final class Sessao
{
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        // Hospedagem sem pasta de sessão gravável: usa armazenamento/sessoes
        $pasta = (string) session_save_path();
        if ($pasta === '' || !is_writable($pasta)) {
            $alternativa = RAIZ . '/armazenamento/sessoes';
            if (is_dir($alternativa) || @mkdir($alternativa, 0755, true)) {
                session_save_path($alternativa);
            }
        }
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_name('doamais_sessao');
        session_start();
    }

    public static function obter(string $chave, $padrao = null)
    {
        return $_SESSION[$chave] ?? $padrao;
    }

    public static function definir(string $chave, $valor): void
    {
        $_SESSION[$chave] = $valor;
    }

    public static function esquecer(string $chave): void
    {
        unset($_SESSION[$chave]);
    }

    /** Guarda uma mensagem para a próxima tela. $tipo: 'success' ou 'error'. */
    public static function aviso(string $tipo, string $mensagem): void
    {
        $_SESSION['_avisos'][] = ['tipo' => $tipo, 'mensagem' => $mensagem];
    }

    public static function pegarAvisos(): array
    {
        $a = $_SESSION['_avisos'] ?? [];
        unset($_SESSION['_avisos']);
        return $a;
    }

    /** Guarda o que a pessoa digitou (menos senhas) para repopular o formulário após um erro. */
    public static function guardarCampos(array $dados, array $erros = []): void
    {
        unset($dados['senha'], $dados['senha_confirmacao'], $dados['_token']);
        $_SESSION['_antigo'] = $dados;
        $_SESSION['_erros']  = $erros;
    }

    public static function pegarCamposAntigos(): array
    {
        $r = ['dados' => $_SESSION['_antigo'] ?? [], 'erros' => $_SESSION['_erros'] ?? []];
        unset($_SESSION['_antigo'], $_SESSION['_erros']);
        return $r;
    }

    public static function regenerar(): void
    {
        session_regenerate_id(true);
    }

    public static function destruir(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
