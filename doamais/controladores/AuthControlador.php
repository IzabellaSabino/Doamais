<?php
/**
 * Entrar, criar conta e sair. Cada tipo de usuário tem a sua própria "porta":
 *   doador   → /entrar           e /registro
 *   hospital → /hospital/entrar  e /hospital/registro   (nome, CNPJ, responsável, endereço...)
 *   admin    → /admin/entrar     e /admin/registro      (nome, CPF, cargo...)
 * O administrador master entra pela porta do admin (é criado direto no banco).
 */
class AuthControlador extends Controlador
{
    public const TIPOS_SANGUINEOS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    public const SEXOS            = ['M' => 'Masculino', 'F' => 'Feminino'];
    public const UFS = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];

    /** Configuração de cada porta de entrada. */
    private const PORTAS = [
        'doador' => [
            'perfis' => [Usuario::PERFIL_DOADOR],
            'titulo' => 'Entrar', 'subtitulo' => 'Acesse sua conta DoaMais.',
            'entrar' => '/entrar', 'registro' => '/registro',
            'rotulo' => 'E-mail', 'tipo_campo' => 'email', 'autocomplete' => 'email',
        ],
        'hospital' => [
            'perfis' => [Usuario::PERFIL_HOSPITAL],
            'titulo' => 'Entrada do hospital', 'subtitulo' => 'Use o CNPJ ou o e-mail cadastrado.',
            'entrar' => '/hospital/entrar', 'registro' => '/hospital/registro',
            'rotulo' => 'CNPJ ou e-mail', 'tipo_campo' => 'text', 'autocomplete' => 'username',
        ],
        'admin' => [
            'perfis' => [Usuario::PERFIL_ADMIN, Usuario::PERFIL_MASTER],
            'titulo' => 'Entrada da administração', 'subtitulo' => 'Área restrita a administradores.',
            'entrar' => '/admin/entrar', 'registro' => '/admin/registro',
            'rotulo' => 'E-mail', 'tipo_campo' => 'email', 'autocomplete' => 'email',
        ],
    ];

    public function raiz(): void
    {
        $usuario = Autenticacao::usuario();
        if ($usuario) {
            $this->redirecionar(pagina_inicial($usuario));
        }
        $this->visao('auth/portal', ['titulo' => 'Bem-vindo'], 'auth');
    }

    // ---------- Entrar ----------

    public function mostrarEntrar(): void          { $this->mostrarPorta('doador'); }
    public function mostrarEntrarHospital(): void  { $this->mostrarPorta('hospital'); }
    public function mostrarEntrarAdmin(): void     { $this->mostrarPorta('admin'); }
    public function entrar(): void                 { $this->entrarPorta('doador'); }
    public function entrarHospital(): void         { $this->entrarPorta('hospital'); }
    public function entrarAdmin(): void            { $this->entrarPorta('admin'); }

    private function mostrarPorta(string $porta): void
    {
        $this->exigirVisitante();
        $this->visao('auth/entrar', ['titulo' => self::PORTAS[$porta]['titulo'], 'porta' => $porta, 'config' => self::PORTAS[$porta]], 'auth');
    }

    private function entrarPorta(string $porta): void
    {
        $cfg = self::PORTAS[$porta];
        $this->exigirVisitante();
        $this->verificarCsrf($cfg['entrar']);

        $identificador = trim((string) $this->requisicao->entrada('identificador', ''));
        $senha         = (string) $this->requisicao->entrada('senha', '');
        $falhar = function (string $mensagem) use ($identificador, $cfg): void {
            Sessao::guardarCampos(['identificador' => $identificador]);
            Sessao::aviso('error', $mensagem);
            $this->redirecionar($cfg['entrar']);
        };

        try {
            $usuarios = new Usuario();
            $cnpj     = Validador::digitos($identificador);
            $usuario  = ($porta === 'hospital' && strlen($cnpj) === 14 && !str_contains($identificador, '@'))
                ? $usuarios->buscarPorCnpj($cnpj)
                : $usuarios->buscarPorEmail(mb_strtolower($identificador));
        } catch (Throwable $e) {
            Sessao::aviso('error', $this->erroBanco($e));
            $this->redirecionar($cfg['entrar']);
        }

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $falhar($porta === 'hospital' ? 'CNPJ/e-mail ou senha inválidos.' : 'E-mail ou senha inválidos.');
        }

        // A senha está certa, mas a conta é de outro tipo: indica a porta correta.
        if (!in_array($usuario['perfil'], $cfg['perfis'], true)) {
            $falhar('Esta conta é do tipo "' . nome_perfil($usuario['perfil']) . '". Use a entrada correspondente, logo abaixo.');
        }

        if ($usuario['status_conta'] === Usuario::STATUS_PENDENTE) {
            $falhar('Seu cadastro ainda está aguardando aprovação. Tente novamente mais tarde.');
        }
        if ($usuario['status_conta'] === Usuario::STATUS_RECUSADO) {
            $falhar('Seu cadastro não foi aprovado.');
        }

        Autenticacao::entrar((int) $usuario['id']);
        $this->redirecionar(pagina_inicial($usuario));
    }

    // ---------- Registro ----------

    public function mostrarRegistro(): void
    {
        $this->exigirVisitante();
        $this->visao('auth/registro', [
            'titulo' => 'Criar conta', 'tiposSanguineos' => self::TIPOS_SANGUINEOS, 'sexos' => self::SEXOS,
        ], 'auth');
    }

    public function mostrarRegistroHospital(): void
    {
        $this->exigirVisitante();
        $this->visao('auth/registro_hospital', ['titulo' => 'Cadastro de hospital', 'ufs' => self::UFS], 'auth');
    }

    public function mostrarRegistroAdmin(): void
    {
        $this->exigirVisitante();
        $this->visao('auth/registro_admin', ['titulo' => 'Cadastro de administrador'], 'auth');
    }

    /** Pessoa (doador): entra na hora. */
    public function registrar(): void
    {
        $this->exigirVisitante();
        $this->verificarCsrf('/registro');

        $d = [
            'nome'            => trim((string) $this->requisicao->entrada('nome', '')),
            'email'           => mb_strtolower(trim((string) $this->requisicao->entrada('email', ''))),
            'data_nascimento' => (string) $this->requisicao->entrada('data_nascimento', ''),
            'tipo_sanguineo'  => (string) $this->requisicao->entrada('tipo_sanguineo', ''),
            'sexo'            => (string) $this->requisicao->entrada('sexo', ''),
            'peso'            => str_replace(',', '.', trim((string) $this->requisicao->entrada('peso', ''))),
        ];
        $erros = self::validarDadosDoador($d) + $this->validarSenha();

        $id = $this->gravar('/registro', $d, $erros, Usuario::PERFIL_DOADOR, fn (Usuario $u) => [
            'tipo_sanguineo' => $d['tipo_sanguineo'], 'sexo' => $d['sexo'],
            'data_nascimento' => $d['data_nascimento'], 'peso' => (float) $d['peso'],
        ]);

        Autenticacao::entrar($id);
        Sessao::aviso('success', 'Conta criada com sucesso. Bem-vindo(a) ao DoaMais!');
        $this->redirecionar('/inicio');
    }

    /** Usado pelo formulário de hospital: diz se o CNPJ ou o nome já têm cadastro (só sim/não). */
    public function verificarHospital(): void
    {
        $cnpj = Validador::digitos((string) $this->requisicao->consulta('cnpj', ''));
        $nome = trim((string) $this->requisicao->consulta('nome', ''));

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        try {
            echo json_encode((new Usuario())->hospitalJaCadastrado(strlen($cnpj) === 14 ? $cnpj : '', $nome));
        } catch (Throwable $e) {
            error_log((string) $e);
            echo json_encode(['cnpj' => false, 'nome' => false]);
        }
        exit;
    }

    /** Hospital: nome, CNPJ, responsável, contato e endereço. Fica pendente até a administração aprovar. */
    public function registrarHospital(): void
    {
        $this->exigirVisitante();
        $this->verificarCsrf('/hospital/registro');

        $d = [
            'nome'        => trim((string) $this->requisicao->entrada('nome', '')),
            'cnpj'        => trim((string) $this->requisicao->entrada('cnpj', '')),
            'responsavel' => trim((string) $this->requisicao->entrada('responsavel', '')),
            'telefone'    => trim((string) $this->requisicao->entrada('telefone', '')),
            'email'       => mb_strtolower(trim((string) $this->requisicao->entrada('email', ''))),
            'endereco'    => trim((string) $this->requisicao->entrada('endereco', '')),
            'cidade'      => trim((string) $this->requisicao->entrada('cidade', '')),
            'uf'          => strtoupper(trim((string) $this->requisicao->entrada('uf', ''))),
        ];

        $erros = self::validarNomeEmail($d, 'Informe o nome do hospital.');
        if (!Validador::cnpj($d['cnpj'])) {
            $erros['cnpj'] = 'CNPJ inválido.';
        }
        if (mb_strlen($d['responsavel']) < 3) {
            $erros['responsavel'] = 'Informe o nome do responsável.';
        }
        if (!Validador::telefone($d['telefone'])) {
            $erros['telefone'] = 'Informe o telefone com DDD.';
        }
        if (mb_strlen($d['endereco']) < 5) {
            $erros['endereco'] = 'Informe o endereço.';
        }
        if (mb_strlen($d['cidade']) < 2) {
            $erros['cidade'] = 'Informe a cidade.';
        }
        if (!in_array($d['uf'], self::UFS, true)) {
            $erros['uf'] = 'Selecione o estado.';
        }
        $erros += $this->validarSenha();

        $d['cnpj']     = Validador::digitos($d['cnpj']);
        $d['telefone'] = Validador::digitos($d['telefone']);

        $this->gravar('/hospital/registro', $d, $erros, Usuario::PERFIL_HOSPITAL, fn (Usuario $u) => [
            'cnpj' => $d['cnpj'], 'responsavel' => $d['responsavel'], 'telefone' => $d['telefone'],
            'endereco' => $d['endereco'], 'cidade' => $d['cidade'], 'uf' => $d['uf'],
        ], function (Usuario $u, array $d, array &$erros): void {
            if (!isset($erros['cnpj']) && $u->buscarPorCnpj($d['cnpj'])) {
                $erros['cnpj'] = 'Este CNPJ já está cadastrado.';
            }
        });

        Sessao::aviso('success', 'Cadastro enviado! Assim que a administração aprovar o hospital, você poderá entrar.');
        $this->redirecionar('/hospital/entrar');
    }

    /** Administrador: nome, CPF, cargo e contato. Fica pendente até o administrador master aprovar. */
    public function registrarAdmin(): void
    {
        $this->exigirVisitante();
        $this->verificarCsrf('/admin/registro');

        $d = [
            'nome'     => trim((string) $this->requisicao->entrada('nome', '')),
            'cpf'      => trim((string) $this->requisicao->entrada('cpf', '')),
            'cargo'    => trim((string) $this->requisicao->entrada('cargo', '')),
            'telefone' => trim((string) $this->requisicao->entrada('telefone', '')),
            'email'    => mb_strtolower(trim((string) $this->requisicao->entrada('email', ''))),
        ];

        $erros = self::validarNomeEmail($d, 'Informe o nome completo.');
        if (!Validador::cpf($d['cpf'])) {
            $erros['cpf'] = 'CPF inválido.';
        }
        if (mb_strlen($d['cargo']) < 2) {
            $erros['cargo'] = 'Informe o cargo ou setor.';
        }
        if (!Validador::telefone($d['telefone'])) {
            $erros['telefone'] = 'Informe o telefone com DDD.';
        }
        $erros += $this->validarSenha();

        $d['cpf']      = Validador::digitos($d['cpf']);
        $d['telefone'] = Validador::digitos($d['telefone']);

        $this->gravar('/admin/registro', $d, $erros, Usuario::PERFIL_ADMIN, fn (Usuario $u) => [
            'cpf' => $d['cpf'], 'cargo' => $d['cargo'], 'telefone' => $d['telefone'],
        ], function (Usuario $u, array $d, array &$erros): void {
            if (!isset($erros['cpf']) && $u->buscarPorCpf($d['cpf'])) {
                $erros['cpf'] = 'Este CPF já está cadastrado.';
            }
        });

        Sessao::aviso('success', 'Cadastro enviado! Assim que o administrador master aprovar, você poderá entrar.');
        $this->redirecionar('/admin/entrar');
    }

    /**
     * Confere e-mail repetido (e o que mais o chamador pedir), volta ao formulário se houver erro
     * e, se estiver tudo certo, cria a conta e devolve o id. A senha nunca volta para o formulário.
     */
    private function gravar(string $voltarPara, array $d, array $erros, string $perfil, callable $camposExtras, ?callable $conferirRepetidos = null): int
    {
        try {
            $usuarios = new Usuario();
            if (!isset($erros['email']) && $usuarios->buscarPorEmail($d['email'])) {
                $erros['email'] = 'Este e-mail já está cadastrado.';
            }
            if ($conferirRepetidos) {
                $conferirRepetidos($usuarios, $d, $erros);
            }

            if ($erros) {
                Sessao::guardarCampos($d, $erros);
                Sessao::aviso('error', 'Corrija os campos destacados.');
                $this->redirecionar($voltarPara);
            }

            return $usuarios->criar([
                'perfil' => $perfil, 'nome' => $d['nome'], 'email' => $d['email'],
                'senha'  => (string) $this->requisicao->entrada('senha', ''),
            ] + $camposExtras($usuarios));
        } catch (PDOException $e) {
            Sessao::guardarCampos($d);
            Sessao::aviso('error', $this->erroBanco($e));
            $this->redirecionar($voltarPara);
        }
    }

    private function validarSenha(): array
    {
        $senha = (string) $this->requisicao->entrada('senha', '');
        $conf  = (string) $this->requisicao->entrada('senha_confirmacao', '');
        if (strlen($senha) < 8) {
            return ['senha' => 'A senha deve ter no mínimo 8 caracteres.'];
        }
        return $senha !== $conf ? ['senha_confirmacao' => 'As senhas não conferem.'] : [];
    }

    public function sair(): void
    {
        $this->verificarCsrf();
        Autenticacao::sair();
        Sessao::iniciar();
        Sessao::aviso('success', 'Você saiu da sua conta.');
        $this->redirecionar('/entrar');
    }

    /** Nome e e-mail (todos os tipos de conta). */
    public static function validarNomeEmail(array $d, string $mensagemNome = 'Informe o nome completo.'): array
    {
        $erros = [];
        if (mb_strlen($d['nome']) < 3) {
            $erros['nome'] = $mensagemNome;
        }
        if (!Validador::email($d['email'])) {
            $erros['email'] = 'E-mail inválido.';
        }
        return $erros;
    }

    /** Dados de doador: nome, e-mail, nascimento, tipo sanguíneo, sexo e peso. */
    public static function validarDadosDoador(array $d): array
    {
        $erros = self::validarNomeEmail($d);
        $idadeMinima = (int) config('doacao.idade_minima', 16);
        if (!Validador::data($d['data_nascimento'])) {
            $erros['data_nascimento'] = 'Data de nascimento inválida.';
        } elseif (Validador::idade($d['data_nascimento']) < $idadeMinima) {
            $erros['data_nascimento'] = "É necessário ter pelo menos {$idadeMinima} anos.";
        }
        if (!in_array($d['tipo_sanguineo'], self::TIPOS_SANGUINEOS, true)) {
            $erros['tipo_sanguineo'] = 'Selecione seu tipo sanguíneo.';
        }
        if (!array_key_exists($d['sexo'], self::SEXOS)) {
            $erros['sexo'] = 'Selecione uma opção.';
        }
        if (!is_numeric($d['peso']) || (float) $d['peso'] < 20 || (float) $d['peso'] > 400) {
            $erros['peso'] = 'Informe um peso válido (em kg).';
        }
        return $erros;
    }
}
