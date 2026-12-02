<?php
/** Página inicial da pessoa doadora. */
class InicioControlador extends Controlador
{
    public function index(): void
    {
        $usuario  = $this->exigirDoador();
        $doacoes  = new Doacao();

        $total  = $doacoes->contarAprovadas((int) $usuario['id']);
        $meta   = (int) config('pontos.proximo_nivel', 500);
        $pontos = (int) $usuario['pontos'];

        $this->visao('inicio/inicio', [
            'titulo'    => 'Início',
            'usuario'   => $usuario,
            'total'     => $total,
            'vidas'     => $total * (int) config('doacao.vidas_por_doacao', 3),
            'ultimaData'=> $doacoes->ultimaData((int) $usuario['id']),
            'historico' => $doacoes->doUsuario((int) $usuario['id'], 2),
            'lojas'     => (new Loja())->destaques(4),
            'pontos'    => $pontos,
            'meta'      => $meta,
            'faltam'    => max(0, $meta - $pontos),
            'progresso' => $meta > 0 ? min(100, (int) round($pontos / $meta * 100)) : 100,
        ]);
    }
}
