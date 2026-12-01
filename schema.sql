CREATE DATABASE IF NOT EXISTS avalia--opratica01-12
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE avalia--opratica01-12;

CREATE TABLE IF NOT EXISTS projetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    projeto_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'em andamento', 'concluida')
        DEFAULT 'pendente',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_conclusao TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_tarefas_projetos
        FOREIGN KEY (projeto_id)
        REFERENCES projetos(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Dados de exemplo para testar a API

INSERT INTO projetos (nome, descricao)
VALUES
('Projeto de exemplo', 'Projeto para testar a API'),
('Estudos de PHP', 'Projeto para praticar PHP e MySQL');

INSERT INTO tarefas (projeto_id, titulo, descricao, status)
VALUES
(1, 'Criar a API', 'Implementar os endpoints da API', 'em andamento'),
(1, 'Testar a conexão', 'Verificar a conexão com o banco de dados', 'pendente'),
(2, 'Estudar PHP', 'Praticar os conceitos básicos de PHP', 'pendente');