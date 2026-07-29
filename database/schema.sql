-- =========================================================
-- Sistema de Almoxarifado - Estrutura Atualizada
-- =========================================================

CREATE DATABASE IF NOT EXISTS almoxarifado
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE almoxarifado;

-- =========================================================
-- Tabela de Usuários
-- =========================================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,

    -- Perfis do sistema
    tipo ENUM('administrador','operador') NOT NULL DEFAULT 'operador',

    ativo BOOLEAN NOT NULL DEFAULT TRUE,

    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================
-- Tabela de Produtos
-- =========================================================
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    quantidade INT NOT NULL DEFAULT 0 CHECK (quantidade >= 0),
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================
-- Tabela de Movimentações
-- =========================================================
CREATE TABLE movimentacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,

    produto_id INT NOT NULL,
    usuario_id INT NOT NULL,

    tipo ENUM('entrada','saida') NOT NULL,

    quantidade INT NOT NULL CHECK (quantidade > 0),

    data_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_mov_produto
        FOREIGN KEY (produto_id)
        REFERENCES produtos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_mov_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- =========================================================
-- Índices para melhorar desempenho
-- =========================================================
CREATE INDEX idx_produto_nome
ON produtos(nome);

CREATE INDEX idx_mov_produto
ON movimentacoes(produto_id);

CREATE INDEX idx_mov_usuario
ON movimentacoes(usuario_id);

CREATE INDEX idx_mov_data
ON movimentacoes(data_hora);

-- =========================================================
-- Usuários de exemplo
-- Senhas devem ser armazenadas com password_hash() no PHP
-- =========================================================
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@empresa.com', '$2y$10$HASH_EXEMPLO', 'administrador'),
('Operador', 'operador@empresa.com', '$2y$10$HASH_EXEMPLO', 'operador');

-- =========================================================
-- Produtos de exemplo
-- =========================================================
INSERT INTO produtos (nome, categoria, quantidade) VALUES
('Detergente Neutro 5L', 'Limpeza', 20),
('Álcool 70% 1L', 'Limpeza', 5),
('Pano Multiuso', 'Descartáveis', 50);

-- =========================================================
-- Observações
-- =========================================================
-- 1. O sistema deve impedir saídas quando o estoque for insuficiente.
-- 2. Apenas administradores podem cadastrar, editar ou excluir produtos.
-- 3. Operadores podem apenas registrar entradas e saídas e consultar estoque.
-- 4. Toda movimentação deve registrar o usuário responsável.
-- 5. Atualizações de estoque devem ser realizadas dentro de transações.