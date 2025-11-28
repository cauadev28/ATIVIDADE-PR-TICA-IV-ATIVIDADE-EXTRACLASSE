
-- Banco de dados e tabelas
CREATE DATABASE todo_app;
USE todo_app;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT,
    concluida TINYINT(1) DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id)
    
);

/*
================================================================================
QUERIES DE EXEMPLO (NÃO EXECUTAR DIRETAMENTE - SÃO PARA REFERÊNCIA NO CÓDIGO PHP)
================================================================================
Estas queries usam placeholders (?) para prepared statements e devem ser usadas
apenas no código PHP, não diretamente no MySQL.

-- Contar tarefas pendentes do usuário - gráfico
SELECT COUNT(*) AS total_pendentes
FROM tarefas
WHERE usuario_id = ? AND concluida = 0;

-- Contar tarefas concluídas do usuário - gráfico
SELECT COUNT(*) AS total_concluidas
FROM tarefas
WHERE usuario_id = ? AND concluida = 1;

-- Listar tarefas pendentes
SELECT id, titulo, descricao, data_criacao
FROM tarefas
WHERE usuario_id = ? AND concluida = 0
ORDER BY data_criacao ASC;

-- Marcar tarefa como concluída
UPDATE tarefas
SET concluida = 1
WHERE id = ? AND usuario_id = ?;

-- Inserir nova tarefa
INSERT INTO tarefas (usuario_id, titulo, descricao)
VALUES (?, ?, ?);

-- Editar tarefa existente
UPDATE tarefas
SET titulo = ?, descricao = ?
WHERE id = ? AND usuario_id = ?;

-- Remover tarefa
DELETE FROM tarefas
WHERE id = ? AND usuario_id = ?;

-- Listar todas as tarefas
SELECT id, titulo, descricao, concluida, data_criacao
FROM tarefas
WHERE usuario_id = ?
ORDER BY data_criacao DESC;

-- Filtrar tarefas por status
SELECT id, titulo, descricao, concluida, data_criacao
FROM tarefas
WHERE usuario_id = ? AND concluida = ?
ORDER BY data_criacao DESC;

-- Buscar tarefas por descrição
SELECT id, titulo, descricao, concluida, data_criacao
FROM tarefas
WHERE usuario_id = ? AND descricao LIKE CONCAT('%', ?, '%')
ORDER BY data_criacao DESC;

-- Criar novo usuário (registro)
INSERT INTO usuarios (nome, email, senha)
VALUES (?, ?, ?);

-- Buscar usuário por email (login)
SELECT id, nome, senha FROM usuarios WHERE email = ?;

-- Buscar tarefa por ID e usuário (edição)
SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?;
================================================================================
*/