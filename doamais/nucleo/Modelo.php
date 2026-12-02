<?php
/** Base dos modelos: pequenos atalhos para consultas PDO. */
abstract class Modelo
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = BancoDeDados::pdo();
    }

    protected function buscarTodos(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    protected function buscarUm(string $sql, array $params = []): ?array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $linha = $st->fetch();
        return $linha ?: null;
    }

    protected function executar(string $sql, array $params = []): int
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->rowCount();
    }
}
