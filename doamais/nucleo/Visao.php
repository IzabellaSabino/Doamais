<?php
/** Renderiza telas de visoes/ dentro de um layout. */
final class Visao
{
    public static function renderizar(string $visao, array $dados = [], string $layout = 'app'): void
    {
        $arquivoVisao  = RAIZ . '/visoes/' . $visao . '.php';
        $arquivoLayout = RAIZ . '/visoes/layouts/' . $layout . '.php';

        $GLOBALS['__antigo'] = Sessao::pegarCamposAntigos();

        extract($dados, EXTR_SKIP);
        ob_start();
        require $arquivoVisao;
        $conteudo = ob_get_clean();
        require $arquivoLayout;
    }

    public static function componente(string $nome, array $dados = []): void
    {
        extract($dados, EXTR_SKIP);
        require RAIZ . '/visoes/componentes/' . $nome . '.php';
    }
}
