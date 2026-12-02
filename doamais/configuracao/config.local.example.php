<?php
// Copie para configuracao/config.local.php e ajuste. Informe só o que mudar.
//
// InfinityFree: use os dados da aba "MySQL Databases" do painel.
//   host    = o "MySQL Hostname" (parecido com sql123.infinityfree.com) — NÃO use "localhost"
//   nome    = o nome completo do banco (parecido com if0_12345678_doamais)
//   usuario = o "MySQL Username" (parecido com if0_12345678)
//   senha   = a senha da sua conta de hospedagem (vPanel)
return [
    'app'   => ['debug' => false],
    'banco' => [
        'host'    => 'localhost',
        'nome'    => 'bd_doamais',
        'usuario' => 'seu_usuario',
        'senha'   => 'sua_senha',
    ],
];
