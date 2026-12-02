<?php
/** Busca de hemocentros/hospitais cadastrados no DoaMais (usada no autocomplete da doação). */
class HemocentroControlador extends Controlador
{
    public function buscar(): void
    {
        $this->exigirDoador();
        $termo = trim((string) $this->requisicao->consulta('q', ''));

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        if (mb_strlen($termo) < 2) {
            echo '[]';
            exit;
        }
        try {
            $lista = array_map(static fn (array $h) => [
                'nome'     => $h['nome'],
                'cnpj'     => (string) $h['cnpj'],
                'endereco' => (string) $h['endereco'],
                'cidade'   => (string) $h['cidade'],
                'uf'       => (string) $h['uf'],
                'origem'   => 'doamais',
            ], (new Usuario())->buscarHospitais($termo));
            echo json_encode($lista, JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            error_log((string) $e);
            echo '[]';
        }
        exit;
    }
}
