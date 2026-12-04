-- ============================================================
-- Banco de dados do sistema CRUD de clientes
-- ============================================================
CREATE DATABASE IF NOT EXISTS crud_empresa
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE crud_empresa;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuário de teste: login = admin | senha = admin123 (hash bcrypt)
INSERT INTO usuarios (login, senha) VALUES
('admin', '$2b$12$W1THuUOV9Su2v7DacScY1urxiv2bEEwNTjGTi914EM0hQa1L.NVQS');
