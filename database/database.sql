CREATE DATABASE triflora;
USE triflora;

CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(255),
    cargo ENUM('gerente', 'florista', 'atendente'),
    nivel ENUM('admin', 'funcionario') NOT NULL DEFAULT 'funcionario'
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(14),
    email VARCHAR(100),
    senha VARCHAR(255)
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pendente',
    forma_pagamento VARCHAR(50) DEFAULT NULL,
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    nome_produto VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL
);

CREATE TABLE carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT DEFAULT 1,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);

-- Login administrativo inicial (senha: admin123)
INSERT INTO funcionarios (nome, email, senha, cargo, nivel)
VALUES (
    'Administrador',
    'admin@triflora.com',
    '$2y$12$tUIrAgxZFjMERgqHF69py.I7IytWHEeJOaiSaDKnh/aecucOA8zk2',
    'gerente',
    'admin'
);

