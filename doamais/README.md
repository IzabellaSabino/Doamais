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

Só existe **um** `index.php` de verdade. `AuthIndex.php` e `AdminIndex.php` não são páginas: são listas de rotas carregadas por ele, uma por área, para você achar cada coisa rápido.

## Tipos de conta e entradas
Cada tipo de usuário tem a **sua própria entrada** e o **seu próprio formulário de cadastro**:

| Perfil | Entrada | Cadastro | Dados pedidos | Quem aprova |
|---|---|---|---|---|
| **Pessoa (doador)** | `/entrar` (e-mail) | `/registro` | nome, e-mail, nascimento, tipo sanguíneo, sexo, peso | entra na hora |
| **Hospital** | `/hospital/entrar` (**CNPJ ou e-mail**) | `/hospital/registro` | nome, **CNPJ**, responsável, telefone, e-mail, endereço, cidade, UF | **administrador** (ou master) |
| **Administrador** | `/admin/entrar` (e-mail) | `/admin/registro` | nome, **CPF**, cargo, telefone, e-mail | **administrador master** |
| **Administrador master** | `/admin/entrar` | criado direto no banco | — | — |

- No cadastro do hospital, ao digitar o CNPJ o sistema consulta a Receita (BrasilAPI) e preenche nome, endereço, cidade, estado, e-mail e telefone; avisa também se o CNPJ ou o nome já têm cadastro no DoaMais.
- CNPJ e CPF são validados (dígitos verificadores) e não podem se repetir; o e-mail também é único.
- Quem está `pendente` ou `recusado` não consegue entrar.
- Se alguém usar a entrada errada (ex.: hospital em `/entrar`), a senha é conferida e o sistema avisa qual entrada usar.
- Todo usuário logado pode trocar a senha em **Alterar senha** (menu lateral).
- Aprovações ficam em **Aprovar contas** no painel; o administrador vê CNPJ, responsável e endereço do hospital (ou CPF e cargo do administrador) antes de decidir.

O primeiro **master** vem nos arquivos `.sql` (`master@doamais.com`, senha inicial `doamais123`). Para tornar outra conta master:
`UPDATE usuarios SET perfil='admin_master', status_conta='ativo' WHERE email='seu@email.com';`

O `banco.sql` vem só com o master. Para testar, crie as outras contas pelas telas de cadastro e aprove-as pelo painel.

## Como subir (servidor próprio ou localhost)
1. Crie o banco `bd_doamais` (utf8mb4_unicode_ci) no phpMyAdmin, selecione-o e importe **`banco/banco.sql`**. O arquivo pode ser importado de novo sem duplicar nada.
2. Copie `configuracao/config.local.example.php` para `configuracao/config.local.php` e preencha host, banco, usuário e senha.
3. Aponte o domínio para `publico/` (ou, em hospedagem compartilhada, envie tudo para `htdocs/` / `public_html/` — o `.htaccess` da raiz já redireciona).
4. Dê permissão de escrita a `armazenamento/comprovantes` e à raiz (para o `error.log`).

Requisitos: PHP 7.4+, extensões `pdo_mysql` e `fileinfo`, Apache com `mod_rewrite`.
Teste local: `php -S localhost:8000 -t publico publico/index.php`

## Como subir no InfinityFree
1. **Banco:** no painel (vPanel) → *MySQL Databases* → crie o banco. Anote *MySQL Hostname*, *Database Name*, *Username* e a senha da conta.
2. **Importar:** abra o *phpMyAdmin* do banco, clique no banco na lateral esquerda (para ele ficar selecionado) → aba *Importar* → envie **`banco/banco.sql`** (o mesmo arquivo serve para qualquer hospedagem).
3. **Configurar:** copie `configuracao/config.local.example.php` para `configuracao/config.local.php` e preencha com os dados do passo 1 (host **não** é `localhost`).
4. **Enviar os arquivos:** por FTP (FileZilla; dados em *FTP Details*) envie **o conteúdo da pasta `doamais/`** para dentro de **`htdocs/`** (sem a pasta `doamais` em si). Antes, apague os arquivos padrão que a hospedagem coloca em `htdocs`. Atenção para enviar também os arquivos ocultos `.htaccess` (raiz, `publico/` e `armazenamento/`).
5. **Testar:** abra o endereço do site → entre em `/admin/entrar` com o master e **troque a senha** em *Alterar senha*.
6. **Deu erro 502/500?** Abra `seusite/diagnostico.php`: ele mostra a versão do PHP, arquivos que faltam, se o `config.local.php` existe e se o banco conecta. Depois de resolver, **apague** `publico/diagnostico.php`. O sistema roda em PHP 7.4 ou mais novo.
7. **Conferir o PHP (se der erro 500):** crie um `info.php` com `<?php phpinfo();` em `htdocs`, abra no navegador, confira a versão (precisa ser 7.4 ou mais novo) e **apague o arquivo**.

Limites da hospedagem gratuita: sem cron, sem e-mail pelo PHP (`mail()`), sem SFTP e sem trocar a versão do PHP. Se o envio do comprovante falhar só no servidor, veja o `error.log` na raiz (`'debug' => true` temporário em `config.local.php`).

## Entrada e busca de hemocentro
- `/` é um portal: **Sou doador** ou **Sou hospital/hemocentro** (administração em link discreto). O login tem abas por tipo de conta, botão *Mostrar* na senha, indicador de força no cadastro e opção de lembrar e-mail/CNPJ neste aparelho (só no navegador).
- No hospital, o campo de entrada aceita **CNPJ ou e-mail** e aplica a máscara do CNPJ sozinho.
- Em **Registrar nova doação**, o campo do local pesquisa em todo o Brasil: hospitais aprovados no DoaMais, hemocentros e hospitais do OpenStreetMap, e, ao digitar um CNPJ, a Receita (BrasilAPI) devolve nome, endereço e cidade. Também há o botão *Ver hemocentros perto de mim*.
- A doação guarda `local_cnpj`, `local_cidade` e `local_uf` (as colunas são criadas sozinhas em bancos antigos). **Hospital** vê e aprova só as doações feitas no seu CNPJ (e as sem CNPJ informado); administrador e master veem todas.
- As consultas ao mapa e à Receita são feitas pelo navegador do usuário (o InfinityFree bloqueia conexões de saída do PHP). O OpenStreetMap nem sempre traz o CNPJ; nesse caso a pessoa pode digitá-lo.

## Mapa de hemocentros
Na tela inicial do doador, abaixo do histórico, o botão **Usar minha localização** pede permissão ao navegador e mostra no mapa (Leaflet + OpenStreetMap, sem chave de API) os hemocentros e pontos de doação mais próximos, com distância e link **Como chegar**. A localização não passa pelo servidor do DoaMais. Os locais vêm do OpenStreetMap (Overpass API) e podem estar incompletos; se nada for encontrado, o botão leva ao Google Maps. A permissão de localização só funciona em **https**.

## Parcerias
- Cada loja tem `site_url` (site oficial). O botão **Ver cupons** da tela inicial abre esse site em outra aba, e a página Parcerias tem o link **Visitar site**.
- A tela inicial mostra 4 lojas em destaque, e o conjunto muda a cada dia.
- Para adicionar ou trocar lojas/cupons, edite as tabelas `lojas_parceiras` e `cupons` no phpMyAdmin. Para recomeçar do zero, veja o bloco comentado no topo do `banco/banco.sql`.
- Os cupons resgatados aqui geram um código dentro do DoaMais; descontos reais na loja dependem de acordo com ela.

## Regras fáceis de mudar (`configuracao/config.php`)
Pontos por doação aprovada, meta de pontos, intervalo entre doações, peso mínimo, idade mínima, validade do cupom e tamanho máximo do comprovante.

## Se der erro
Em `localhost` os erros aparecem na tela. No servidor, veja o `error.log` na raiz ou use `'debug' => true` em `config.local.php` (e volte para `false` depois).
