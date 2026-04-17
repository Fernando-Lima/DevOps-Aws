
CREATE DATABASE IF NOT EXISTS teste_db;
USE teste_db;


CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    cargo VARCHAR(50) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuarios (nome, email, cargo) VALUES
('Fernando Lima', 'fernando@email.com', 'DevOps Engineer'),
('Maria Silva', 'maria@email.com', 'Analista de Sistemas');
