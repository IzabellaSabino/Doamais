<?php
/** Quem está logado. Só contas com status_conta = 'ativo' permanecem logadas. */
final class Autenticacao
{
    private static ?array $usuario = null;

    public static function entrar(int $idUsuario): void
    {
        Sessao::regenerar();
        Sessao::definir('usuario_id', $idUsuario);
        self::$usuario = null;
    }

    public static function sair(): void
    {
        self::$usuario = null;
        Sessao::destruir();
    }

    public static function id(): ?int
    {
        $id = Sessao::obter('usuario_id');
        return $id ? (int) $id : null;
    }

    public static function verificar(): bool
    {
        return self::usuario() !== null;
    }

    public static function usuario(): ?array
    {
        if (self::$usuario === null && self::id()) {
            $u = (new Usuario())->buscar(self::id());
            if ($u === null || $u['status_conta'] !== Usuario::STATUS_ATIVO) {
                Sessao::esquecer('usuario_id');
            } else {
                self::$usuario = $u;
            }
        }
        return self::$usuario;
    }

    /** Recarrega o usuário do banco (após mudar pontos/perfil). */
    public static function atualizar(): void
    {
        self::$usuario = null;
    }
}
