<?php
/**
 * Painel de gestão.
 *  - Doações: hospital, admin e admin master aprovam/recusam comprovantes.
 *  - Contas:  admin master aprova administradores e hospitais; admin aprova hospitais.
 */
class PainelControlador extends Controlador
{
    // ---------- Doações ----------

    public function doacoes(): void
    {
        $usuario = $this->exigirPainel();
        $this->visao('painel/doacoes', [
            'titulo'   => 'Aprovar doações', 'usuario' => $usuario,
            'doacoes'  => (new Doacao())->listarPainel($usuario),
            'pontos'   => (int) config('pontos.por_doacao', 100),
        ]);
    }

    public function aprovarDoacao(int $id): void
    {
        $this->analisarDoacao($id, true);
    }

    public function recusarDoacao(int $id): void
    {
        $this->analisarDoacao($id, false);
    }

    private function analisarDoacao(int $id, bool $aprovar): void
    {
        $usuario = $this->exigirPainel();
        $this->verificarCsrf('/painel/doacoes');

        $modelo  = new Doacao();
        $doacao  = $modelo->buscar($id);
        if ($doacao && !$modelo->podeAnalisar($doacao, $usuario)) {
            Sessao::aviso('error', 'Esta doação foi feita em outro hospital. Só ele (ou a administração) pode analisá-la.');
            $this->redirecionar('/painel/doacoes');
        }

        $ok = $modelo->analisar($id, $aprovar, (int) config('pontos.por_doacao', 100));
        if ($ok) {
            Sessao::aviso('success', $aprovar ? 'Doação aprovada e pontos creditados.' : 'Doação recusada.');
        } else {
            Sessao::aviso('error', 'Esta doação não está mais pendente.');
        }
        $this->redirecionar('/painel/doacoes');
    }

    // ---------- Contas (hospitais e administradores) ----------

    /** Perfis de conta que o usuário logado pode aprovar. */
    private function perfisQuePodeAprovar(array $usuario): array
    {
        if ($usuario['perfil'] === Usuario::PERFIL_MASTER) {
            return [Usuario::PERFIL_ADMIN, Usuario::PERFIL_HOSPITAL];
        }
        if ($usuario['perfil'] === Usuario::PERFIL_ADMIN) {
            return [Usuario::PERFIL_HOSPITAL];
        }
        return [];
    }

    public function contas(): void
    {
        $usuario = $this->exigirPainel([Usuario::PERFIL_ADMIN, Usuario::PERFIL_MASTER]);
        $this->visao('painel/contas', [
            'titulo'    => 'Aprovar contas', 'usuario' => $usuario,
            'pendentes' => (new Usuario())->pendentes($this->perfisQuePodeAprovar($usuario)),
        ]);
    }

    public function aprovarConta(int $id): void
    {
        $this->analisarConta($id, Usuario::STATUS_ATIVO);
    }

    public function recusarConta(int $id): void
    {
        $this->analisarConta($id, Usuario::STATUS_RECUSADO);
    }

    private function analisarConta(int $id, string $novoStatus): void
    {
        $usuario = $this->exigirPainel([Usuario::PERFIL_ADMIN, Usuario::PERFIL_MASTER]);
        $this->verificarCsrf('/painel/contas');

        $modelo = new Usuario();
        $alvo   = $modelo->buscar($id);

        // Só quem tem permissão sobre aquele perfil pode decidir (admin não aprova admin).
        if (!$alvo || !in_array($alvo['perfil'], $this->perfisQuePodeAprovar($usuario), true)) {
            Sessao::aviso('error', 'Você não pode analisar esta conta.');
            $this->redirecionar('/painel/contas');
        }

        if ($modelo->definirStatusConta($id, $novoStatus)) {
            Sessao::aviso('success', $novoStatus === Usuario::STATUS_ATIVO ? 'Conta aprovada.' : 'Conta recusada.');
        } else {
            Sessao::aviso('error', 'Esta conta não está mais pendente.');
        }
        $this->redirecionar('/painel/contas');
    }
}
