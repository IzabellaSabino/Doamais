<?php

return [
    'app' => [
        'nome'        => 'DoaMais',
        'slogan'      => 'Doe sangue. Faça a diferença.',
        'url_base'    => '',            
        'debug'       => null,         
        'fuso_horario'=> 'America/Sao_Paulo',
    ],
    'banco' => [
        'host'    => 'sql111.infinityfree.com',
        'nome'    => 'if0_43477230_doamais',
        'usuario' => 'if0_43477230',
        'senha'   => 'doamaisETEC123',
        'porta'   => 3306,
        'charset' => 'utf8mb4',
    ],
    'pontos' => [
        'por_doacao'   => 100,         
        'proximo_nivel'=> 500,          
    ],
    'doacao' => [
        'intervalo_meses'  => 6,       
        'vidas_por_doacao' => 3,        
        'peso_minimo'      => 50,       
        'idade_minima'     => 16,
    ],
    'resgate' => [
        'validade_dias' => 30,          
    ],
    'upload' => [
        'tamanho_maximo' => 2 * 1024 * 1024, // 2 MB (comprovante da doação)
    ],
];
