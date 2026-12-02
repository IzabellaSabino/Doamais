<?php
/**
 * Diagnóstico do DoaMais na hospedagem. Abra /diagnostico.php, veja o que está
 * faltando e APAGUE este arquivo depois (ele mostra detalhes do servidor).
 * Não depende do restante do sistema, por isso funciona mesmo com o site fora do ar.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');
header('Content-Type: text/html; charset=utf-8');

$raiz = dirname(__DIR__);
$linhas = [];
function ok($t, $bom, $dica = '') {
    global $linhas;
    $linhas[] = [$bom, $t, $dica];
}

ok('PHP ' . PHP_VERSION, PHP_VERSION_ID >= 70400, 'Precisa ser 7.4 ou mais novo. Troque a versão no painel da hospedagem.');
foreach (['pdo', 'pdo_mysql', 'fileinfo', 'mbstring'] as $ext) {
    ok("Extensão $ext", extension_loaded($ext), $ext === 'mbstring' ? 'Opcional: o sistema tem alternativa.' : 'Obrigatória.');
}
foreach (['nucleo/iniciar.php', 'configuracao/config.php', 'rotas/AuthIndex.php', 'visoes/layouts/auth.php'] as $f) {
    ok("Arquivo $f", is_file("$raiz/$f"), 'Envie a pasta inteira por FTP, sem a pasta "doamais" em volta.');
}
ok('publico/.htaccess enviado', is_file(__DIR__ . '/.htaccess'), 'Arquivos que começam com ponto precisam ser enviados (ative "mostrar arquivos ocultos" no FileZilla).');
ok('.htaccess da raiz enviado', is_file("$raiz/.htaccess"), 'Idem.');
ok('Pasta armazenamento/comprovantes gravável', is_dir("$raiz/armazenamento/comprovantes") && is_writable("$raiz/armazenamento/comprovantes"), 'Dê permissão de escrita (755 ou 775).');

$local = "$raiz/configuracao/config.local.php";
$temLocal = is_file($local);
ok('configuracao/config.local.php existe', $temLocal, 'Copie config.local.example.php para config.local.php e preencha com os dados do painel (MySQL Databases).');

if ($temLocal) {
    $cfg = @include $local;
    $b = is_array($cfg) ? ($cfg['banco'] ?? []) : [];
    $host = $b['host'] ?? 'localhost';
    ok("Host do banco = $host", $host !== 'localhost', 'No InfinityFree o host é algo como sqlXXX.infinityfree.com, não "localhost".');
    if ($host !== 'localhost' && extension_loaded('pdo_mysql')) {
        try {
            $pdo = new PDO(
                sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, (int) ($b['porta'] ?? 3306), $b['nome'] ?? ''),
                $b['usuario'] ?? '', $b['senha'] ?? '',
                [PDO::ATTR_TIMEOUT => 5, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            ok('Conexão com o banco', true);
            foreach (['usuarios', 'doacoes', 'lojas_parceiras', 'cupons'] as $t) {
                try {
                    $pdo->query("SELECT 1 FROM `$t` LIMIT 1");
                    ok("Tabela $t", true);
                } catch (Throwable $e) {
                    ok("Tabela $t", false, 'Importe banco/banco.sql no phpMyAdmin.');
                }
            }
        } catch (Throwable $e) {
            ok('Conexão com o banco', false, 'Confira host, nome, usuário e senha. Erro: ' . $e->getMessage());
        }
    }
}
?><!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Diagnóstico DoaMais</title>
<body style="font-family:system-ui,sans-serif;max-width:720px;margin:24px auto;padding:0 16px;line-height:1.5">
<h1>Diagnóstico do DoaMais</h1>
<table cellpadding="8" style="border-collapse:collapse;width:100%">
<?php foreach ($linhas as [$bom, $t, $dica]): ?>
<tr style="border-bottom:1px solid #ddd">
    <td style="width:32px"><?= $bom ? '✅' : '❌' ?></td>
    <td><?= htmlspecialchars($t) ?><?php if (!$bom && $dica): ?><br><small style="color:#b00"><?= htmlspecialchars($dica) ?></small><?php endif; ?></td>
</tr>
<?php endforeach; ?>
</table>
<p><strong>Quando tudo estiver ✅, apague este arquivo (publico/diagnostico.php).</strong></p>
</body>
