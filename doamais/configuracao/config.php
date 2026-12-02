<?php
/**
 * Configurações padrão do DoaMais.
 * NÃO coloque senhas reais aqui: copie config.local.example.php
 * para config.local.php (nesta mesma pasta) e edite lá.
 */
return [
    'app' => [
        'nome'        => 'DoaMais',
        'slogan'      => 'Doe sangue. Faça a diferença.',
        'url_base'    => '',            // vazio = detecta automaticamente
        'debug'       => null,          // null = automático (só em localhost); true/false força
        'fuso_horario'=> 'America/Sao_Paulo',
    ],
    'banco' => [
        'host'    => 'localhost',
        'porta'   => 3306,
        'nome'    => 'bd_doamais',      // nome do banco onde você importou banco/banco.sql
        'usuario' => 'root',
        'senha'   => '',
        'charset' => 'utf8mb4',
    ],
    'pontos' => [
        'por_doacao'   => 100,          // pontos creditados quando uma doação é APROVADA
        'proximo_nivel'=> 500,          // meta para "desbloquear novos benefícios"
    ],
    'doacao' => [
        'intervalo_meses'  => 12,       // intervalo mínimo entre doações
        'vidas_por_doacao' => 3,        // vidas impactadas por doação aprovada
        'peso_minimo'      => 50,       // kg
        'idade_minima'     => 16,
    ],
    'resgate' => [
        'validade_dias' => 30,          // validade do cupom resgatado
    ],
    'upload' => [
        'tamanho_maximo' => 2 * 1024 * 1024, // 2 MB (comprovante da doação)
    ],
];
