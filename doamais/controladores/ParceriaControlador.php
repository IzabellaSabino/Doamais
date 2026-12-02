<?php
/** Lojas parceiras e seus cupons. */
class ParceriaControlador extends Controlador
{
    public function listar(): void
    {
        $usuario = $this->exigirDoador();
        $this->visao('parcerias/listar', [
            'titulo'    => 'Parcerias',
            'usuario'   => $usuario,
            'lojas'     => (new Loja())->todas(),
            'cupons'    => (new Cupom())->agrupadosPorLoja(),
            'historico' => (new Resgate())->doUsuario((int) $usuario['id'], 5),
        ]);
    }
}
