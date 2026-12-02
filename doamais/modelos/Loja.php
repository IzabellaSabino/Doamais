<?php
/** Lojas parceiras (tabela lojas_parceiras). */
class Loja extends Modelo
{
    public function todas(?int $limite = null): array
    {
        $sql = 'SELECT * FROM lojas_parceiras ORDER BY nome ASC';
        if ($limite) {
            $sql .= ' LIMIT ' . (int) $limite;
        }
        return $this->buscarTodos($sql);
    }

    /** Lojas em destaque na tela inicial: o conjunto muda a cada dia. */
    public function destaques(int $limite = 4): array
    {
        return $this->buscarTodos(
            'SELECT * FROM lojas_parceiras ORDER BY MD5(CONCAT(id, CURDATE())) LIMIT ' . (int) $limite
        );
    }

    public function buscar(int $id): ?array
    {
        return $this->buscarUm('SELECT * FROM lojas_parceiras WHERE id = ?', [$id]);
    }

    public function pesquisar(string $termo): array
    {
        $like = '%' . $termo . '%';
        return $this->buscarTodos(
            'SELECT * FROM lojas_parceiras WHERE nome LIKE ? OR categoria LIKE ? ORDER BY nome',
            [$like, $like]
        );
    }
}
