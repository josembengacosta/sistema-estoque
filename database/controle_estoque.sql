sql
CREATE DATABASE controle_estoque;
USE controle_estoque;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    tipo ENUM('perecivel', 'nao_perecivel') NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    preco DECIMAL(10,2) NOT NULL,
    data_validade DATE NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo),
    INDEX idx_validade (data_validade)
);

-- Dados de exemplo
INSERT INTO produtos (nome, tipo, quantidade, preco, data_validade) VALUES
('Leite Integral', 'perecivel', 50, 4.90, DATE_ADD(CURDATE(), INTERVAL 15 DAY)),
('Arroz 5kg', 'nao_perecivel', 100, 24.90, NULL);