<?php
/** Dados da requisição HTTP atual. */
final class Requisicao
{
    public function metodo(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function caminho(): string
    {
        $uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = caminho_base();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');
        if (str_starts_with($uri, '/index.php')) {
            $uri = '/' . trim(substr($uri, strlen('/index.php')), '/');
        }
        return $uri;
    }

    public function entrada(string $chave, $padrao = null)
    {
        return $_POST[$chave] ?? $_GET[$chave] ?? $padrao;
    }

    public function consulta(string $chave, $padrao = null)
    {
        return $_GET[$chave] ?? $padrao;
    }

    public function arquivo(string $chave): ?array
    {
        return $_FILES[$chave] ?? null;
    }
}
