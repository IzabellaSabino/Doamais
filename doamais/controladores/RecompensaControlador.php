<?php
/** Cupons que a pessoa troca por pontos. */
class RecompensaControlador extends Controlador
{
    public function listar(): void
    {
        $usuario = $this->exigirDoador();
        $this->visao('recompensas/listar', [
            'titulo'    => 'Recompensas',
            'usuario'   => $usuario,
            'cupons'    => (new Cupom())->todos(),
            'historico' => (new Resgate())->doUsuario((int) $usuario['id'], 5),
        ]);
    }

    /** Resgata um cupom gastando os pontos do usuário. */
    public function resgatar(int $id): void
    {
        $usuario = $this->exigirDoador();
        $this->verificarCsrf('/recompensas');

        $cupom = (new Cupom())->buscar($id);
        if (!$cupom) {
            Sessao::aviso('error', 'Cupom não encontrado.');
            $this->redirecionar('/recompensas');
        }

        $codigo = (new Resgate())->resgatar((int) $usuario['id'], $cupom);
        if ($codigo === null) {
            Sessao::aviso('error', 'Pontos insuficientes para este cupom.');
            $this->redirecionar('/recompensas');
        }

        Autenticacao::atualizar();
        Sessao::aviso('success', "Cupom resgatado! Seu código: {$codigo}");
        $this->redirecionar('/recompensas');
    }
}
