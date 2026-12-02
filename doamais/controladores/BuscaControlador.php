<?php
/** Busca na barra superior: lojas e cupons. */
class BuscaControlador extends Controlador
{
    public function buscar(): void
    {
        $usuario = $this->exigirDoador();
        $q       = mb_substr(trim((string) $this->requisicao->consulta('q', '')), 0, 60);

        $this->visao('busca/resultados', [
            'titulo'  => 'Busca',
            'usuario' => $usuario,
            'q'       => $q,
            'lojas'   => $q !== '' ? (new Loja())->pesquisar($q) : [],
            'cupons'  => $q !== '' ? (new Cupom())->pesquisar($q) : [],
        ]);
    }
}
