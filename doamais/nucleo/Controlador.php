<?php
/** Base de todos os controladores: login, permissões, redirecionamento e CSRF. */
abstract class Controlador
{
    protected Requisicao $requisicao;

    public function __construct(Requisicao $requisicao)
    {
        $this->requisicao = $requisicao;
    }

    protected function visao(string $visao, array $dados = [], string $layout = 'app'): void
    {
        Visao::renderizar($visao, $dados, $layout);
    }

    protected function redirecionar(string $caminho)
    {
        header('Location: ' . url($caminho));
        exit;
    }

    /** Exige usuário logado (qualquer perfil) e devolve seus dados. */
    protected function exigirLogin(): array
    {
        $usuario = Autenticacao::usuario();
        if (!$usuario) {
            $this->redirecionar('/entrar');
        }
        return $usuario;
    }

    /** Telas de doador. Quem é hospital/admin vai para o painel. */
    protected function exigirDoador(): array
    {
        $usuario = $this->exigirLogin();
        if ($usuario['perfil'] !== Usuario::PERFIL_DOADOR) {
            $this->redirecionar('/painel/doacoes');
        }
        return $usuario;
    }

    /** Telas do painel. Informe os perfis permitidos (padrão: hospital, admin e admin master). */
    protected function exigirPainel(array $perfis = Usuario::PERFIS_PAINEL): array
    {
        $usuario = $this->exigirLogin();
        if (!in_array($usuario['perfil'], $perfis, true)) {
            http_response_code(403);
            Visao::renderizar('erros/403', ['titulo' => 'Acesso negado'], 'auth');
            exit;
        }
        return $usuario;
    }

    protected function exigirVisitante(): void
    {
        $usuario = Autenticacao::usuario();
        if ($usuario) {
            $this->redirecionar(pagina_inicial($usuario));
        }
    }

    protected function verificarCsrf(string $alternativa = '/inicio'): void
    {
        if (!Csrf::verificar($this->requisicao->entrada('_token'))) {
            Sessao::aviso('error', 'Sua sessão expirou. Tente novamente.');
            $this->redirecionar($alternativa);
        }
    }

    /** Mensagem amigável para falhas de banco (o detalhe vai para error.log). */
    protected function erroBanco(\Throwable $e): string
    {
        error_log((string) $e);
        if (MODO_DEBUG) {
            return 'Erro no banco de dados: ' . $e->getMessage();
        }
        return 'Não foi possível acessar o banco de dados. Confira configuracao/config.local.php e se banco/banco.sql foi importado.';
    }
}
