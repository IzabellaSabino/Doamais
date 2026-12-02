<?php
/** Tabela usuarios: doadores, hospitais, administradores e o administrador master. */
class Usuario extends Modelo
{
    public const PERFIL_DOADOR   = 'doador';
    public const PERFIL_HOSPITAL = 'hospital';
    public const PERFIL_ADMIN    = 'admin';
    public const PERFIL_MASTER   = 'admin_master';

    /** Perfis que acessam o painel (/painel). */
    public const PERFIS_PAINEL = ['hospital', 'admin', 'admin_master'];

    public const STATUS_ATIVO     = 'ativo';
    public const STATUS_PENDENTE  = 'pendente';
    public const STATUS_RECUSADO  = 'recusado';

    public function buscar(int $id): ?array
    {
        return $this->buscarUm('SELECT * FROM usuarios WHERE id = ?', [$id]);
    }

    public function buscarPorEmail(string $email): ?array
    {
        return $this->buscarUm('SELECT * FROM usuarios WHERE email = ?', [$email]);
    }

    public function buscarPorCnpj(string $cnpj): ?array
    {
        return $this->buscarUm('SELECT * FROM usuarios WHERE cnpj = ?', [$cnpj]);
    }

    /** Hospital já cadastrado (pendente ou ativo) com este CNPJ ou este nome? Só devolve sim/não. */
    public function hospitalJaCadastrado(string $cnpj, string $nome): array
    {
        $porCnpj = $cnpj !== '' && $this->buscarUm(
            "SELECT id FROM usuarios WHERE perfil = 'hospital' AND status_conta <> 'recusado' AND cnpj = ?", [$cnpj]
        );
        $porNome = mb_strlen($nome) >= 3 && $this->buscarUm(
            "SELECT id FROM usuarios WHERE perfil = 'hospital' AND status_conta <> 'recusado' AND nome = ?", [$nome]
        );
        return ['cnpj' => (bool) $porCnpj, 'nome' => (bool) $porNome];
    }

    /** Hospitais aprovados no DoaMais que combinam com o texto (nome, cidade ou CNPJ). */
    public function buscarHospitais(string $termo, int $limite = 8): array
    {
        $digitos = preg_replace('/\D/', '', $termo);
        $like    = '%' . addcslashes($termo, '%_\\') . '%';
        return $this->buscarTodos(
            "SELECT nome, cnpj, endereco, cidade, uf FROM usuarios
              WHERE perfil = 'hospital' AND status_conta = 'ativo'
                AND (nome LIKE ? OR cidade LIKE ? OR (? <> '' AND cnpj LIKE ?))
              ORDER BY nome LIMIT " . (int) $limite,
            [$like, $like, $digitos, '%' . $digitos . '%']
        );
    }

    public function buscarPorCpf(string $cpf): ?array
    {
        return $this->buscarUm('SELECT * FROM usuarios WHERE cpf = ?', [$cpf]);
    }

    /**
     * Cria a conta. Doador entra ativo; hospital e admin ficam 'pendente' até serem aprovados.
     * Cada perfil usa só os seus campos (doador: saúde; hospital: CNPJ e endereço; admin: CPF e cargo).
     */
    public function criar(array $d): int
    {
        $perfil = $d['perfil'] ?? self::PERFIL_DOADOR;
        $status = $perfil === self::PERFIL_DOADOR ? self::STATUS_ATIVO : self::STATUS_PENDENTE;

        $this->executar(
            'INSERT INTO usuarios (nome, email, senha, tipo_sanguineo, sexo, data_nascimento, peso,
                                   cnpj, responsavel, endereco, cidade, uf, cpf, cargo, telefone, perfil, status_conta)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['nome'], $d['email'], password_hash($d['senha'], PASSWORD_DEFAULT),
                $d['tipo_sanguineo'] ?? null, $d['sexo'] ?? null, $d['data_nascimento'] ?? null, $d['peso'] ?? null,
                $d['cnpj'] ?? null, $d['responsavel'] ?? null, $d['endereco'] ?? null, $d['cidade'] ?? null, $d['uf'] ?? null,
                $d['cpf'] ?? null, $d['cargo'] ?? null, $d['telefone'] ?? null,
                $perfil, $status,
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function atualizarPerfil(int $id, array $d): void
    {
        $this->executar(
            'UPDATE usuarios SET nome = ?, email = ?, tipo_sanguineo = ?, sexo = ?, data_nascimento = ?, peso = ? WHERE id = ?',
            [$d['nome'], $d['email'], $d['tipo_sanguineo'], $d['sexo'], $d['data_nascimento'], $d['peso'], $id]
        );
    }

    public function trocarSenha(int $id, string $novaSenha): void
    {
        $this->executar('UPDATE usuarios SET senha = ? WHERE id = ?', [password_hash($novaSenha, PASSWORD_DEFAULT), $id]);
    }

    public function adicionarPontos(int $id, int $pontos): void
    {
        $this->executar('UPDATE usuarios SET pontos = pontos + ? WHERE id = ?', [$pontos, $id]);
    }

    /** Desconta pontos apenas se houver saldo (operação atômica). */
    public function gastarPontos(int $id, int $pontos): bool
    {
        return $this->executar('UPDATE usuarios SET pontos = pontos - ? WHERE id = ? AND pontos >= ?', [$pontos, $id, $pontos]) === 1;
    }

    /** Contas aguardando aprovação dos perfis informados (mais antigas primeiro). */
    public function pendentes(array $perfis): array
    {
        if (!$perfis) {
            return [];
        }
        $marcadores = implode(',', array_fill(0, count($perfis), '?'));
        return $this->buscarTodos(
            "SELECT id, nome, email, perfil, cnpj, responsavel, endereco, cidade, uf, cpf, cargo, telefone, criado_em FROM usuarios
              WHERE status_conta = 'pendente' AND perfil IN ($marcadores) ORDER BY id ASC",
            array_values($perfis)
        );
    }

    /** Aprova ou recusa uma conta que ainda está pendente. Retorna false se já foi analisada. */
    public function definirStatusConta(int $id, string $novoStatus): bool
    {
        return $this->executar(
            "UPDATE usuarios SET status_conta = ? WHERE id = ? AND status_conta = 'pendente'",
            [$novoStatus, $id]
        ) === 1;
    }
}
