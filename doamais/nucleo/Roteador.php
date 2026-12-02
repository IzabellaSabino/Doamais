<?php
/** Liga cada endereço (GET/POST) a um método de um controlador. */
final class Roteador
{
    private array $rotas = [];

    public function get(string $caminho, array $acao): void  { $this->adicionar('GET', $caminho, $acao); }
    public function post(string $caminho, array $acao): void { $this->adicionar('POST', $caminho, $acao); }

    private function adicionar(string $metodo, string $caminho, array $acao): void
    {
        // {id} vira um grupo numérico
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $caminho) . '$#';
        $this->rotas[$metodo][] = [$regex, $acao];
    }

    public function despachar(Requisicao $requisicao): void
    {
        $metodo  = $requisicao->metodo();
        $caminho = $requisicao->caminho();

        foreach ($this->rotas[$metodo] ?? [] as [$regex, $acao]) {
            if (preg_match($regex, $caminho, $achados)) {
                [$classe, $metodoDaClasse] = $acao;
                $parametros = array_filter($achados, 'is_string', ARRAY_FILTER_USE_KEY);
                (new $classe($requisicao))->$metodoDaClasse(...array_values(array_map('intval', $parametros)));
                return;
            }
        }

        http_response_code(404);
        Visao::renderizar('erros/404', ['titulo' => 'Página não encontrada'], 'auth');
    }
}
