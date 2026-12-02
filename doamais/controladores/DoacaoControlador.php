<?php
/** Doações da pessoa doadora: histórico, envio com comprovante e download do comprovante. */
class DoacaoControlador extends Controlador
{
    private const TIPOS_COMPROVANTE = [
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
        'application/pdf' => 'pdf',
    ];

    public function listar(): void
    {
        $usuario = $this->exigirDoador();
        $doacoes = new Doacao();
        $todas   = $this->requisicao->consulta('todas') === '1';

        $ultima  = $doacoes->ultimaData((int) $usuario['id']);
        $proxima = $doacoes->proximaDataPossivel($ultima);
        $pesoMinimo = (int) config('doacao.peso_minimo', 50);

        $this->visao('doacoes/listar', [
            'titulo'      => 'Minhas Doações',
            'usuario'     => $usuario,
            'total'       => $doacoes->contarAprovadas((int) $usuario['id']),
            'ultima'      => $ultima,
            'proxima'     => $proxima,
            'podeDoar'    => !$proxima || $proxima <= date('Y-m-d'),
            'abaixoDoPeso'=> (float) $usuario['peso'] < $pesoMinimo,
            'pesoMinimo'  => $pesoMinimo,
            'intervalo'   => (int) config('doacao.intervalo_meses', 12),
            'historico'   => $doacoes->doUsuario((int) $usuario['id'], $todas ? null : 5),
            'mostrarTodas'=> $todas,
        ]);
    }

    public function salvar(): void
    {
        $usuario = $this->exigirDoador();
        $this->verificarCsrf('/doacoes');
        $modelo = new Doacao();

        $data    = (string) $this->requisicao->entrada('data_doacao', '');
        $local   = trim((string) $this->requisicao->entrada('local_coleta', ''));
        $arquivo = $this->requisicao->arquivo('comprovante');
        $erros   = [];

        if (!Validador::data($data))   $erros['data_doacao'] = 'Data inválida.';
        elseif ($data > date('Y-m-d')) $erros['data_doacao'] = 'A data não pode ser futura.';
        if (mb_strlen($local) < 3)     $erros['local_coleta'] = 'Informe o local da doação.';

        // Dados do hemocentro escolhidos na busca (opcionais; o CNPJ, quando vem, precisa ser válido)
        $hemocentro = [
            'cnpj'   => Validador::digitos((string) $this->requisicao->entrada('local_cnpj', '')),
            'cidade' => mb_substr(trim((string) $this->requisicao->entrada('local_cidade', '')), 0, 80),
            'uf'     => strtoupper(trim((string) $this->requisicao->entrada('local_uf', ''))),
        ];
        if ($hemocentro['cnpj'] !== '' && !Validador::cnpj($hemocentro['cnpj'])) {
            $erros['local_coleta'] = 'O CNPJ do hemocentro é inválido. Escolha o local na lista ou confira o número.';
        }
        if (!in_array($hemocentro['uf'], AuthControlador::UFS, true)) {
            $hemocentro['uf'] = '';
        }
        $camposLocal = ['local_cnpj' => $hemocentro['cnpj'], 'local_cidade' => $hemocentro['cidade'], 'local_uf' => $hemocentro['uf']];

        $extensao = null;
        if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
            $erros['comprovante'] = 'Anexe o comprovante da doação.';
        } elseif ($arquivo['error'] !== UPLOAD_ERR_OK) {
            $erros['comprovante'] = ($arquivo['error'] === UPLOAD_ERR_INI_SIZE || $arquivo['error'] === UPLOAD_ERR_FORM_SIZE)
                ? 'O arquivo é maior que o permitido.' : 'Não foi possível enviar o arquivo. Tente novamente.';
        } elseif ($arquivo['size'] > (int) config('upload.tamanho_maximo')) {
            $erros['comprovante'] = 'O comprovante deve ter no máximo ' . round((int) config('upload.tamanho_maximo') / 1048576) . ' MB.';
        } else {
            $mime     = (new \finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
            $extensao = self::TIPOS_COMPROVANTE[$mime] ?? null;
            if (!$extensao) {
                $erros['comprovante'] = 'Formato inválido. Envie JPG, PNG, WEBP ou PDF.';
            }
        }

        if (!$erros) {
            $pesoMinimo = (int) config('doacao.peso_minimo', 50);
            if ((float) $usuario['peso'] < $pesoMinimo) {
                $erros['data_doacao'] = "É necessário ter mais de {$pesoMinimo} kg para doar. Atualize seu peso no perfil, se mudou.";
            } else {
                // respeita o intervalo mínimo em relação às doações já registradas (exceto recusadas)
                $proxima = $modelo->proximaDataPossivel($modelo->ultimaData((int) $usuario['id']));
                if ($proxima && $data < $proxima) {
                    $erros['data_doacao'] = 'Respeite o intervalo mínimo: próxima data possível ' . formatar_data($proxima) . '.';
                }
            }
        }

        if ($erros) {
            Sessao::guardarCampos(['data_doacao' => $data, 'local_coleta' => $local] + $camposLocal, $erros);
            $this->redirecionar('/doacoes#registrar');
        }

        $pasta = RAIZ . '/armazenamento/comprovantes';
        if (!is_dir($pasta)) {
            mkdir($pasta, 0755, true);
        }
        $nome = 'u' . $usuario['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $extensao;
        if (!move_uploaded_file($arquivo['tmp_name'], $pasta . '/' . $nome)) {
            Sessao::guardarCampos(['data_doacao' => $data, 'local_coleta' => $local] + $camposLocal);
            Sessao::aviso('error', 'Falha ao salvar o comprovante no servidor (verifique as permissões de armazenamento/comprovantes).');
            $this->redirecionar('/doacoes#registrar');
        }

        $modelo->criar((int) $usuario['id'], $data, mb_substr($local, 0, 150), 'comprovantes/' . $nome, $hemocentro);

        Sessao::aviso('success', 'Doação enviada! Assim que o comprovante for aprovado, você recebe os pontos.');
        $this->redirecionar('/doacoes');
    }

    /** Entrega o comprovante apenas ao dono da doação ou ao painel (hospital/admin/master). */
    public function comprovante(int $id): void
    {
        $usuario = $this->exigirLogin();
        $doacao  = (new Doacao())->buscar($id);
        $ehDono  = $doacao && (int) $doacao['usuario_id'] === (int) $usuario['id'];

        $podePainel = $doacao && in_array($usuario['perfil'], Usuario::PERFIS_PAINEL, true)
            && (new Doacao())->podeAnalisar($doacao, $usuario);

        if (!$doacao || (!$ehDono && !$podePainel)) {
            http_response_code(404);
            Visao::renderizar('erros/404', ['titulo' => 'Página não encontrada'], 'auth');
            return;
        }

        $arquivo = RAIZ . '/armazenamento/comprovantes/' . basename((string) $doacao['comprovante_path']);
        if (!is_file($arquivo)) {
            http_response_code(404);
            Visao::renderizar('erros/404', ['titulo' => 'Comprovante não encontrado'], 'auth');
            return;
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($arquivo) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($arquivo));
        header('Content-Disposition: inline; filename="comprovante-' . (int) $id . '.' . pathinfo($arquivo, PATHINFO_EXTENSION) . '"');
        header('Cache-Control: private, max-age=0');
        readfile($arquivo);
    }
}
