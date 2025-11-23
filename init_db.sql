-- init_db.sql
-- Arquivo pronto para importação no InfinityFree

-- tabela massagem
CREATE TABLE IF NOT EXISTS massagem (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    duracao_min INT NOT NULL DEFAULT 60,
    preco DECIMAL(6,2) NOT NULL
);

-- tabela cliente
CREATE TABLE IF NOT EXISTS cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(30),
    email VARCHAR(150),
    idade INT,
    alergia TINYINT(1) DEFAULT 0,
    descricao_alergia VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tabela agendamento
CREATE TABLE IF NOT EXISTS agendamento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_massagem INT NOT NULL,
    data_sessao DATE NOT NULL,
    hora_sessao TIME NOT NULL,
    observacoes TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_agendamento_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_agendamento_massagem FOREIGN KEY (id_massagem) REFERENCES massagem(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- tabela de usuários (guardamos o email do Google para controle)
CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    papel ENUM('admin','operacional') NOT NULL DEFAULT 'operacional',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insere as massagens (usei os dados que você forneceu)
INSERT INTO massagem (nome, duracao_min, preco) VALUES
('Rilassante', 60, 60.00),
('Anticellulite', 60, 60.00),
('Sedia Ergonomica', 60, 60.00),
('Maori', 60, 60.00),
('Amazzonico', 60, 60.00),
('Californiano Emozionale', 60, 60.00),
('Linfodrenaggio Vodder', 60, 65.00),
('Hot Stone', 60, 70.00),
('Sportivo', 60, 60.00),
('Decontratturante', 60, 60.00),
('Ayurvedico', 60, 60.00),
('Antico Massaggio Termale Romano', 60, 80.00),
('Base Svedese', 60, 60.00),
('Thailandese Tradizionale 1° & 2° Livello', 60, 75.00),
('Thai Foot Massage', 60, 60.00),
('Thai Oil', 60, 60.00),
('Massoterapia Cervicale', 60, 60.00),
('Massoterapia Spalle e Arti Superiori', 60, 60.00),
('Massoterapia Arti Inferiori', 60, 60.00),
('Taping Kinesiologico Muscolare', 60, 60.00),
('Riflessologia Plantare', 60, 60.00),
('Craniosacrale', 60, 60.00),
('Massaggio Hawaiano', 60, 60.00),
('Kirei e Kobido', 60, 65.00);
