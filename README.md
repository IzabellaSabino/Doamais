# DoaMais

Sistema em **PHP puro (7.4+)**, organizado em MVC simples, sem Composer. Pastas e arquivos em português.

```
doamais/
├── publico/          ← única pasta acessível pelo navegador
│   ├── index.php     ← ÚNICO ponto de entrada (todo endereço passa por aqui)
│   └── recursos/     css/estilo.css e js/app.js
├── rotas/            ← lista de endereços de cada área
│   ├── AuthIndex.php     entrar/registro de cada tipo (doador, hospital, admin) e sair
│   ├── DoadorIndex.php   telas da pessoa doadora
│   └── AdminIndex.php    painel (hospital, admin, admin master)
├── controladores/    ← lógica de cada tela
├── modelos/          ← acesso ao banco (uma classe por tabela)
├── visoes/           ← telas (layouts, componentes e páginas por assunto)
├── nucleo/           ← base do sistema (rotas, sessão, banco, helpers...)
├── configuracao/     ← config.php (+ config.local.php com suas senhas)
├── armazenamento/    ← comprovantes enviados (protegido, fora do site)
├── banco/            ← banco.sql (único arquivo do banco de dados)
└── .htaccess         ← redireciona a raiz para publico/
```
