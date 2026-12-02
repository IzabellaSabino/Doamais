<?php
/** Resgates de cupons (tabela resgates). */
class Resgate extends Modelo
{
    public function doUsuario(int $idUsuario, int $limite = 10): array
    {
        return $this->buscarTodos(
            'SELECT r.*, c.titulo AS cupom_titulo, c.pontos_necessarios, l.nome AS loja_nome
               FROM resgates r
               JOIN cupons c ON c.id = r.cupom_id
               JOIN lojas_parceiras l ON l.id = c.loja_id
              WHERE r.usuario_id = ? ORDER BY r.data_resgate DESC, r.id DESC LIMIT ' . (int) $limite,
            [$idUsuario]
        );
    }

    /**
     * Resgata um cupom: desconta os pontos e grava o resgate na mesma transação.
     * Retorna o código gerado, ou null se o usuário não tem pontos suficientes.
     */
    public function resgatar(int $idUsuario, array $cupom): ?string
    {
        $custo = (int) $cupom['pontos_necessarios'];
        $this->db->beginTransaction();
        try {
            if (!(new Usuario())->gastarPontos($idUsuario, $custo)) {
                $this->db->rollBack();
                return null;
            }
            $codigo   = 'DOA-' . strtoupper(bin2hex(random_bytes(4)));
            $dias     = (int) config('resgate.validade_dias', 30);
            $validade = (new \DateTime('today'))->modify("+{$dias} days")->format('Y-m-d');
            $this->executar(
                'INSERT INTO resgates (usuario_id, cupom_id, codigo_resgate, data_validade, status) VALUES (?, ?, ?, ?, ?)',
                [$idUsuario, (int) $cupom['id'], $codigo, $validade, 'Ativo']
            );
            $this->db->commit();
            return $codigo;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
