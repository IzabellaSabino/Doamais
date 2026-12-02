-- =====================================================================
-- DoaMais: ÚNICO arquivo de banco de dados.
-- Serve para InfinityFree, qualquer hospedagem e localhost (XAMPP).
--
-- COMO USAR
--   1) Crie o banco (InfinityFree: painel > MySQL Databases; XAMPP: phpMyAdmin > Novo,
--      com o nome bd_doamais e utf8mb4_unicode_ci).
--   2) No phpMyAdmin, clique no banco na lateral esquerda (para ele ficar selecionado)
--      > aba Importar > escolha este arquivo.
--   Pode importar mais de uma vez: nada é duplicado nem apagado.
--
-- Traz as 5 tabelas, as 8 lojas parceiras (com site oficial), os cupons e só o
-- administrador master:  master@doamais.com   senha inicial: doamais123
-- ⚠ Entre em /admin/entrar e troque a senha em "Alterar senha" ANTES de divulgar o site.
--
-- RECOMEÇAR DO ZERO (apaga TUDO): tire o "-- " do início das linhas abaixo e importe.
-- SET FOREIGN_KEY_CHECKS = 0;
-- DROP TABLE IF EXISTS resgates, cupons, lojas_parceiras, doacoes, usuarios;
-- SET FOREIGN_KEY_CHECKS = 1;
-- =====================================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,                 -- nome da pessoa ou do hospital
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo_sanguineo VARCHAR(5) NULL,             -- só doadores
    sexo ENUM('M', 'F') NULL,                   -- só doadores
    data_nascimento DATE NULL,                  -- só doadores
    peso DECIMAL(5,2) NULL,                     -- só doadores
    -- só hospitais
    cnpj CHAR(14) NULL UNIQUE,                  -- somente dígitos
    responsavel VARCHAR(100) NULL,              -- pessoa responsável pelo hospital
    endereco VARCHAR(200) NULL,
    cidade VARCHAR(80) NULL,
    uf CHAR(2) NULL,
    -- só administradores
    cpf CHAR(11) NULL UNIQUE,                   -- somente dígitos
    cargo VARCHAR(80) NULL,
    -- hospitais e administradores
    telefone VARCHAR(20) NULL,
    perfil ENUM('doador', 'hospital', 'admin', 'admin_master') NOT NULL DEFAULT 'doador',
    status_conta ENUM('ativo', 'pendente', 'recusado') NOT NULL DEFAULT 'ativo', -- hospital/admin nascem 'pendente'
    pontos INT DEFAULT 0,
    saldo_cashback DECIMAL(10,2) DEFAULT 0.00,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    data_doacao DATE NOT NULL,
    local_coleta VARCHAR(150) NOT NULL,
    local_cnpj CHAR(14) NULL,                   -- CNPJ do hemocentro/hospital escolhido na busca
    local_cidade VARCHAR(80) NULL,
    local_uf CHAR(2) NULL,
    comprovante_path VARCHAR(255) NOT NULL, 
    status VARCHAR(20) NOT NULL DEFAULT 'Pendente', 
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS lojas_parceiras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL, 
    logo_url VARCHAR(255),
    categoria VARCHAR(80) NOT NULL,
    site_url VARCHAR(255) NULL                  -- site oficial da loja (botão "Ver cupons")
);

CREATE TABLE IF NOT EXISTS cupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loja_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL, 
    pontos_necessarios INT NOT NULL,
    FOREIGN KEY (loja_id) REFERENCES lojas_parceiras(id)
);

CREATE TABLE IF NOT EXISTS resgates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    cupom_id INT NOT NULL,
    codigo_resgate VARCHAR(50) NOT NULL,
    data_resgate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_validade DATE NOT NULL, 
    status VARCHAR(20) DEFAULT 'Ativo', 
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (cupom_id) REFERENCES cupons(id)
);

INSERT IGNORE INTO usuarios (id, nome, email, senha, perfil, status_conta, pontos) VALUES
(1, 'Administrador Master', 'master@doamais.com',
 '$2b$12$Dx5WkoaptpS0vb0ujdjLlOvSuKZl30ZQUBUuO3NC1SltN0jsTF52K',
 'admin_master', 'ativo', 0);

INSERT IGNORE INTO lojas_parceiras (id, nome, logo_url, categoria, site_url) VALUES
(1, 'iFood', NULL, 'Delivery de comida', 'https://www.ifood.com.br'),
(2, 'SHEIN', NULL, 'Moda e acessórios', 'https://br.shein.com'),
(3, 'The Beauty Box', NULL, 'Beleza e cosméticos', 'https://www.beautybox.com.br'),
(4, 'C&A', NULL, 'Moda para toda a família', 'https://www.cea.com.br'),
(5, 'Netshoes', NULL, 'Esporte e lifestyle', 'https://www.netshoes.com.br'),
(6, 'O Boticário', NULL, 'Perfumaria e beleza', 'https://www.boticario.com.br'),
(7, 'Cinemark', NULL, 'Cinema', 'https://www.cinemark.com.br'),
(8, 'Droga Raia', NULL, 'Farmácia e bem-estar', 'https://www.drogaraia.com.br');

-- Os cupons só entram se a tabela ainda estiver vazia (assim reimportar não duplica nada)
INSERT INTO cupons (loja_id, titulo, pontos_necessarios)
SELECT * FROM (
    SELECT 1 AS loja_id, '30% de desconto no iFood' AS titulo, 100 AS pontos_necessarios
    UNION ALL SELECT 2, '20% de desconto na SHEIN', 200
    UNION ALL SELECT 3, '25% de desconto na The Beauty Box', 300
    UNION ALL SELECT 4, '15% de desconto na C&A', 500
    UNION ALL SELECT 5, '10% de desconto na Netshoes', 150
    UNION ALL SELECT 6, '15% de desconto no O Boticário', 250
    UNION ALL SELECT 7, 'Ingresso com 20% de desconto no Cinemark', 350
    UNION ALL SELECT 8, '10% de desconto na Droga Raia', 200
) novos
WHERE NOT EXISTS (SELECT 1 FROM cupons);
