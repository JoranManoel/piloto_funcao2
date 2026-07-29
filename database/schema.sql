-- =========================================================
-- Sistema de Almoxarifado - Estrutura ATUAL do banco de dados
-- =========================================================
-- Este é o banco de dados do sistema já existente na empresa.
-- Ele ainda NÃO possui as melhorias solicitadas no desafio
-- (perfis com permissões distintas, controle de saldo, etc).
-- =========================================================

CREATE DATABASE IF NOT EXISTS almoxarifado;
USE almoxarifado;

-- Tabela de usuários do sistema
-- OBS: já existe o campo "tipo", mas o sistema atual não usa
-- esse campo para restringir nenhuma ação (todos os usuários
-- autenticados conseguem acessar todas as rotas da mesma forma).
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'operador'
);

-- Tabela de produtos do almoxarifado
CREATE TABLE produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50),
    quantidade INT NOT NULL DEFAULT 0,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de movimentações de estoque (entradas e saídas)
CREATE TABLE movimentacoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produto_id INT NOT NULL,
    tipo VARCHAR(10) NOT NULL,
    quantidade INT NOT NULL,
    data_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT,
    FOREIGN KEY (produto_id) REFERENCES produtos(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Alguns produtos de exemplo para facilitar os testes
INSERT INTO produtos (nome, categoria, quantidade) VALUES
('Detergente Neutro 5L', 'Limpeza', 20),
('Álcool 70% 1L', 'Limpeza', 5),
('Pano Multiuso', 'Descartáveis', 50);
