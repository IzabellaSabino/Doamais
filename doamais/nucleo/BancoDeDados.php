<?php
/** Conexão PDO única com o MySQL. */
final class BancoDeDados
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $c   = Configuracao::obter('banco');
            $local = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1', '::1'], true);
            if (!$local && $c['host'] === 'localhost' && $c['usuario'] === 'root') {
                throw new RuntimeException('Banco não configurado: crie configuracao/config.local.php (copie o config.local.example.php) com host, banco, usuário e senha do InfinityFree.');
            }
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $c['host'], $c['porta'], $c['nome'], $c['charset']);
            self::$pdo = new PDO($dsn, $c['usuario'], $c['senha'], [
                PDO::ATTR_TIMEOUT            => 5,
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}
