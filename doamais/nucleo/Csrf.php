<?php
/** Proteção contra envio forjado de formulários. */
final class Csrf
{
    public static function token(): string
    {
        if (!Sessao::obter('_csrf')) {
            Sessao::definir('_csrf', bin2hex(random_bytes(32)));
        }
        return Sessao::obter('_csrf');
    }

    public static function verificar(?string $token): bool
    {
        return is_string($token) && hash_equals((string) Sessao::obter('_csrf', ''), $token);
    }
}
