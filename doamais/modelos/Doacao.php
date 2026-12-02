<?php
/** Tabela doacoes. */
class Doacao extends Modelo
{
    public const PENDENTE = 'Pendente';
    public const APROVADA = 'Aprovada';
    public const RECUSADA = 'Recusada';

    private static ?bool $colunasLocal = null;

    /**
     * Garante as colunas local_cnpj / local_cidade / local_uf (hemocentro da doação).
     * Em bancos criados antes desta versão elas são adicionadas sozinhas, uma única vez.
     */
    public function temColunasLocal(): bool
    {
        if (self::$colunasLocal !== null) {
            return self::$colunasLocal;
        }
        try {
            if (!$this->buscarUm("SHOW COLUMNS FROM doacoes LIKE 'local_cnpj'")) {
                $this->db->exec('ALTER TABLE doacoes ADD COLUMN local_cnpj CHAR(14) NULL, ADD COLUMN local_cidade VARCHAR(80) NULL, ADD COLUMN local_uf CHAR(2) NULL');
            }
            return self::$colunasLocal = true;
        } catch (\Throwable $e) {
            error_log((string) $e);
            return self::$colunasLocal = false;
        }
    }

    /** Hospital só analisa doações feitas no seu CNPJ (ou sem CNPJ informado). Admin e master analisam todas. */
    public function podeAnalisar(array $doacao, array $usuario): bool
    {
        if ($usuario['perfil'] !== Usuario::PERFIL_HOSPITAL) {
            return true;
        }
        $cnpj = (string) ($doacao['local_cnpj'] ?? '');
        return $cnpj === '' || $cnpj === (string) ($usuario['cnpj'] ?? '');
    }

    public function buscar(int $id): ?array
    {
        return $this->buscarUm('SELECT * FROM doacoes WHERE id = ?', [$id]);
    }

    public function doUsuario(int $idUsuario, ?int $limite = null): array
    {
        $sql = 'SELECT * FROM doacoes WHERE usuario_id = ? ORDER BY data_doacao DESC, id DESC';
        if ($limite) {
            $sql .= ' LIMIT ' . (int) $limite;
        }
        return $this->buscarTodos($sql, [$idUsuario]);
    }

    /** Doações aprovadas (contam para impacto/estatísticas). */
    public function contarAprovadas(int $idUsuario): int
    {
        return (int) $this->buscarUm(
            'SELECT COUNT(*) AS c FROM doacoes WHERE usuario_id = ? AND status = ?',
            [$idUsuario, self::APROVADA]
        )['c'];
    }

    /** Última doação não recusada (pendentes também contam para o intervalo mínimo). */
    public function ultimaData(int $idUsuario): ?string
    {
        return $this->buscarUm(
            'SELECT MAX(data_doacao) AS d FROM doacoes WHERE usuario_id = ? AND status <> ?',
            [$idUsuario, self::RECUSADA]
        )['d'] ?? null;
    }

    /** $hemocentro: ['cnpj' => 14 dígitos ou '', 'cidade' => ..., 'uf' => ...] */
    public function criar(int $idUsuario, string $data, string $local, string $caminhoComprovante, array $hemocentro = []): int
    {
        if ($this->temColunasLocal()) {
            $this->executar(
                'INSERT INTO doacoes (usuario_id, data_doacao, local_coleta, local_cnpj, local_cidade, local_uf, comprovante_path, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $idUsuario, $data, $local,
                    ($hemocentro['cnpj'] ?? '') !== '' ? $hemocentro['cnpj'] : null,
                    ($hemocentro['cidade'] ?? '') !== '' ? $hemocentro['cidade'] : null,
                    ($hemocentro['uf'] ?? '') !== '' ? $hemocentro['uf'] : null,
                    $caminhoComprovante, self::PENDENTE,
                ]
            );
        } else {
            $this->executar(
                'INSERT INTO doacoes (usuario_id, data_doacao, local_coleta, comprovante_path, status) VALUES (?, ?, ?, ?, ?)',
                [$idUsuario, $data, $local, $caminhoComprovante, self::PENDENTE]
            );
        }
        return (int) $this->db->lastInsertId();
    }

    /** Doações para o painel (com nome do doador); pendentes primeiro. */
    public function listarPainel(?array $hospital = null): array
    {
        $temColunas = $this->temColunasLocal();
        $filtro = '';
        $params = [];
        if ($hospital && $hospital['perfil'] === Usuario::PERFIL_HOSPITAL && $temColunas) {
            $filtro   = "WHERE (d.local_cnpj IS NULL OR d.local_cnpj = '' OR d.local_cnpj = ?)";
            $params[] = (string) ($hospital['cnpj'] ?? '');
        }
        return $this->buscarTodos(
            "SELECT d.*, u.nome AS usuario_nome, u.email AS usuario_email
               FROM doacoes d JOIN usuarios u ON u.id = d.usuario_id
               $filtro
              ORDER BY (d.status = 'Pendente') DESC, d.data_doacao DESC, d.id DESC LIMIT 200",
            $params
        );
    }

    /**
     * Aprova ou recusa uma doação pendente. Ao aprovar, credita os pontos ao doador.
     * Retorna false se a doação não existe ou já foi analisada.
     */
    public function analisar(int $id, bool $aprovar, int $pontos): bool
    {
        $this->db->beginTransaction();
        try {
            $doacao = $this->buscarUm('SELECT * FROM doacoes WHERE id = ? FOR UPDATE', [$id]);
            if (!$doacao || $doacao['status'] !== self::PENDENTE) {
                $this->db->rollBack();
                return false;
            }
            $this->executar('UPDATE doacoes SET status = ? WHERE id = ?', [$aprovar ? self::APROVADA : self::RECUSADA, $id]);
            if ($aprovar) {
                $this->executar('UPDATE usuarios SET pontos = pontos + ? WHERE id = ?', [$pontos, $doacao['usuario_id']]);
            }
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Próxima data possível = última doação + intervalo configurado. */
    public function proximaDataPossivel(?string $ultimaData): ?string
    {
        if (!$ultimaData) {
            return null;
        }
        $meses = (int) config('doacao.intervalo_meses', 12);
        return (new \DateTime($ultimaData))->modify("+{$meses} months")->format('Y-m-d');
    }
}
