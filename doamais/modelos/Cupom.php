<?php
/** Cupons (tabela cupons), sempre ligados a uma loja parceira. */
class Cupom extends Modelo
{
    private const BASE = 'SELECT c.*, l.nome AS loja_nome, l.logo_url, l.categoria
                            FROM cupons c JOIN lojas_parceiras l ON l.id = c.loja_id';

    public function todos(): array
    {
        return $this->buscarTodos(self::BASE . ' ORDER BY c.pontos_necessarios ASC, c.titulo ASC');
    }

    /** Cupons agrupados por loja: [loja_id => [cupom, ...]]. */
    public function agrupadosPorLoja(): array
    {
        $saida = [];
        foreach ($this->todos() as $c) {
            $saida[(int) $c['loja_id']][] = $c;
        }
        return $saida;
    }

    public function buscar(int $id): ?array
    {
        return $this->buscarUm(self::BASE . ' WHERE c.id = ?', [$id]);
    }

    public function pesquisar(string $termo): array
    {
        $like = '%' . $termo . '%';
        return $this->buscarTodos(
            self::BASE . ' WHERE c.titulo LIKE ? OR l.nome LIKE ? ORDER BY c.pontos_necessarios',
            [$like, $like]
        );
    }
}
