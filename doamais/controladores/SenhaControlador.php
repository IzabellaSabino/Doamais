<?php
/** Troca de senha (qualquer perfil logado). */
class SenhaControlador extends Controlador
{
    public function mostrar(): void
    {
        $usuario = $this->exigirLogin();
        $this->visao('conta/senha', ['titulo' => 'Alterar senha', 'usuario' => $usuario]);
    }

    public function salvar(): void
    {
        $usuario = $this->exigirLogin();
        $this->verificarCsrf('/conta/senha');

        $atual = (string) $this->requisicao->entrada('senha_atual', '');
        $nova  = (string) $this->requisicao->entrada('senha_nova', '');
        $conf  = (string) $this->requisicao->entrada('senha_confirmacao', '');

        $erros = [];
        if (!password_verify($atual, $usuario['senha'])) {
            $erros['senha_atual'] = 'Senha atual incorreta.';
        }
        if (strlen($nova) < 8) {
            $erros['senha_nova'] = 'A nova senha deve ter no mínimo 8 caracteres.';
        } elseif ($nova !== $conf) {
            $erros['senha_confirmacao'] = 'As senhas não conferem.';
        }

        if ($erros) {
            Sessao::guardarCampos([], $erros);
            Sessao::aviso('error', 'Corrija os campos destacados.');
            $this->redirecionar('/conta/senha');
        }

        (new Usuario())->trocarSenha((int) $usuario['id'], $nova);
        Autenticacao::atualizar();
        Sessao::aviso('success', 'Senha alterada com sucesso.');
        $this->redirecionar('/conta/senha');
    }
}
