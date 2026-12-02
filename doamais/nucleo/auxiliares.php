<?php
/**
 * Funções auxiliares usadas nas telas e no núcleo.
 * (e = escapar HTML, url, recurso, icone, formatar_data, etc.)
 */

// Funções do PHP 8 para servidores que ainda rodam PHP 7.4
if (!function_exists('str_starts_with')) { function str_starts_with($s, $p) { return $p === '' || strncmp((string) $s, (string) $p, strlen($p)) === 0; } }
if (!function_exists('str_ends_with'))   { function str_ends_with($s, $p) { return $p === '' || substr((string) $s, -strlen($p)) === (string) $p; } }
if (!function_exists('str_contains'))    { function str_contains($s, $p) { return $p === '' || strpos((string) $s, (string) $p) !== false; } }

// Alternativas caso a extensão mbstring não esteja ativa no servidor
if (!function_exists('mb_strlen'))      { function mb_strlen($s) { return (int) preg_match_all('/./us', (string) $s); } }
if (!function_exists('mb_substr'))      { function mb_substr($s, $inicio, $tam = null) { return implode('', array_slice(preg_split('//u', (string) $s, -1, PREG_SPLIT_NO_EMPTY) ?: [], $inicio, $tam)); } }
if (!function_exists('mb_strtolower'))  { function mb_strtolower($s) { return strtolower((string) $s); } }
if (!function_exists('mb_strtoupper'))  { function mb_strtoupper($s) { return strtoupper((string) $s); } }

/** Escapa HTML (use SEMPRE ao imprimir dados do usuário). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $chave, $padrao = null)
{
    return Configuracao::obter($chave, $padrao);
}

/** Caminho base quando o site está numa subpasta (ex.: /doamais). */
function caminho_base(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $configurado = (string) Configuracao::obter('app.url_base', '');
    if ($configurado !== '') {
        return $base = rtrim(parse_url($configurado, PHP_URL_PATH) ?: '', '/');
    }
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $uri  = $_SERVER['REQUEST_URI'] ?? '';
    // Se o .htaccess da raiz redireciona para /publico, a URL pública não contém "/publico"
    if (str_ends_with($base, '/publico') && !str_starts_with($uri, $base)) {
        $base = substr($base, 0, -strlen('/publico'));
    }
    return $base;
}

function url(string $caminho = ''): string
{
    return caminho_base() . '/' . ltrim($caminho, '/');
}

/** Endereço de um arquivo em publico/recursos (css, js, imagens). */
function recurso(string $caminho): string
{
    return url('recursos/' . ltrim($caminho, '/'));
}

function campo_csrf(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Valor digitado antes de um erro de validação. */
function antigo(string $chave, $padrao = '')
{
    global $__antigo;
    return $__antigo['dados'][$chave] ?? $padrao;
}

function erro_campo(string $chave): string
{
    global $__antigo;
    $msg = $__antigo['erros'][$chave] ?? '';
    return $msg ? '<span class="field-error">' . e($msg) . '</span>' : '';
}

function formatar_data(?string $data): string
{
    return $data ? date('d/m/Y', strtotime($data)) : '—';
}

function formatar_cnpj(?string $v): string
{
    $d = Validador::digitos((string) $v);
    return strlen($d) === 14 ? preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $d) : '—';
}

function formatar_cpf(?string $v): string
{
    $d = Validador::digitos((string) $v);
    return strlen($d) === 11 ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $d) : '—';
}

function formatar_telefone(?string $v): string
{
    $d = Validador::digitos((string) $v);
    if (strlen($d) === 11) {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $d);
    }
    if (strlen($d) === 10) {
        return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $d);
    }
    return '—';
}

function primeiro_nome(string $nome): string
{
    return explode(' ', trim($nome))[0] ?? $nome;
}

function iniciais(string $nome): string
{
    $partes   = preg_split('/\s+/', trim($nome));
    $primeira = mb_substr($partes[0] ?? '', 0, 1);
    $ultima   = count($partes) > 1 ? mb_substr(end($partes), 0, 1) : '';
    return mb_strtoupper($primeira . $ultima);
}

function esta_ativo(string $prefixo): string
{
    $caminho = (new Requisicao())->caminho();
    return ($caminho === $prefixo || str_starts_with($caminho, $prefixo . '/')) ? ' active' : '';
}

/** Para onde cada perfil vai depois de entrar. */
function pagina_inicial(array $usuario): string
{
    return $usuario['perfil'] === Usuario::PERFIL_DOADOR ? '/inicio' : '/painel/doacoes';
}

/** Nome amigável do perfil. */
function nome_perfil(string $perfil): string
{
    return [
        'doador'       => 'Pessoa (doador)',
        'hospital'     => 'Hospital',
        'admin'        => 'Administrador',
        'admin_master' => 'Administrador master',
    ][$perfil] ?? $perfil;
}

/** [rótulo, classe CSS] do status de uma doação (Pendente / Aprovada / Recusada). */
function status_doacao(string $status): array
{
    if ($status === 'Aprovada') {
        return ['Aprovada', 'pill-green'];
    }
    if ($status === 'Recusada') {
        return ['Recusada', 'pill-red'];
    }
    return ['Pendente', 'pill-pink'];
}

/** Ícones SVG inline (estilo traço). */
function icone(string $name, int $size = 22, string $class = ''): string
{
    static $icons = [
        'home'      => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'user'      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'drop'      => '<path d="M12 2.5s6.5 6.6 6.5 11.5a6.5 6.5 0 0 1-13 0C5.5 9.1 12 2.5 12 2.5z"/>',
        'gift'      => '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>',
        'handshake' => '<path d="M11 17l2 2a1 1 0 0 0 3-3"/><path d="M14 14l2.5 2.5a1 1 0 0 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 0 1-1.4 0l-.5-.5"/><path d="M2 9l4-4 5 1"/><path d="M22 9l-4-4-3 .5"/><path d="M6 5l-4 4 7 7"/>',
        'megaphone' => '<path d="M3 11v2a1 1 0 0 0 1 1h2l5 4V6L6 10H4a1 1 0 0 0-1 1z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/>',
        'help'      => '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'search'    => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'bell'      => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'calendar'  => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'heart'     => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'trophy'    => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/>',
        'pulse'     => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
        'users'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'arrow'     => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'camera'    => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>',
        'pencil'    => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'star'      => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'pin'       => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
        'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'      => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        'check'     => '<polyline points="20 6 9 17 4 12"/>',
        'menu'      => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'plus'      => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'chevron'   => '<polyline points="6 9 12 15 18 9"/>',
        'lock'      => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    ];
    return sprintf(
        '<svg class="icon %s" width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
        e($class), $size, $size, $icons[$name] ?? ''
    );
}
