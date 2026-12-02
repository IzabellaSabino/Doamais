<?php
/** Lê configuracao/config.php e, se existir, sobrescreve com configuracao/config.local.php. */
final class Configuracao
{
    private static array $itens = [];

    public static function carregar(string $raiz): void
    {
        $itens = require $raiz . '/configuracao/config.php';
        $local = $raiz . '/configuracao/config.local.php';
        if (is_file($local)) {
            $itens = array_replace_recursive($itens, require $local);
        }
        self::$itens = $itens;
    }

    /** Ex.: Configuracao::obter('banco.host') */
    public static function obter(string $chave, $padrao = null)
    {
        $valor = self::$itens;
        foreach (explode('.', $chave) as $parte) {
            if (!is_array($valor) || !array_key_exists($parte, $valor)) {
                return $padrao;
            }
            $valor = $valor[$parte];
        }
        return $valor;
    }
}
