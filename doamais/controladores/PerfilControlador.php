<?php
/** Perfil da pessoa doadora. */
class PerfilControlador extends Controlador
{
    public function ver(): void
    {
        $usuario = $this->exigirDoador();
        $this->visao('perfil/ver', ['titulo' => 'Meu Perfil', 'usuario' => $usuario, 'sexos' => AuthControlador::SEXOS]);
    }

    public function editar(): void
    {
        $usuario = $this->exigirDoador();
        $this->visao('perfil/editar', [
            'titulo' => 'Editar Perfil', 'usuario' => $usuario,
            'tiposSanguineos' => AuthControlador::TIPOS_SANGUINEOS, 'sexos' => AuthControlador::SEXOS,
        ]);
    }

    public function atualizar(): void
    {
        $usuario = $this->exigirDoador();
        $this->verificarCsrf('/perfil/editar');
        $modelo = new Usuario();

        $d = [
            'nome'            => trim((string) $this->requisicao->entrada('nome', '')),
            'email'           => mb_strtolower(trim((string) $this->requisicao->entrada('email', ''))),
            'data_nascimento' => (string) $this->requisicao->entrada('data_nascimento', ''),
            'tipo_sanguineo'  => (string) $this->requisicao->entrada('tipo_sanguineo', ''),
            'sexo'            => (string) $this->requisicao->entrada('sexo', ''),
            'peso'            => str_replace(',', '.', trim((string) $this->requisicao->entrada('peso', ''))),
        ];
        $erros = AuthControlador::validarDadosDoador($d);

        if (!isset($erros['email'])) {
            $outro = $modelo->buscarPorEmail($d['email']);
            if ($outro && (int) $outro['id'] !== (int) $usuario['id']) {
                $erros['email'] = 'Este e-mail já está em uso.';
            }
        }

        if ($erros) {
            Sessao::guardarCampos($d, $erros);
            $this->redirecionar('/perfil/editar');
        }

        $d['peso'] = (float) $d['peso'];
        $modelo->atualizarPerfil((int) $usuario['id'], $d);
        Autenticacao::atualizar();
        Sessao::aviso('success', 'Perfil atualizado com sucesso!');
        $this->redirecionar('/perfil');
    }
}
