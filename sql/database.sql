-- Banco de dados do Bar Blacknice - VERSÃO CORRIGIDA

CREATE DATABASE bar_b;
USE bar_b;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'funcionario') DEFAULT 'funcionario',
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de funcionários
CREATE TABLE funcionarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    cargo VARCHAR(50),
    telefone VARCHAR(20),
    endereco TEXT,
    data_admissao DATE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabela de clientes
CREATE TABLE clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(100),
    nif VARCHAR(20),
    data_nascimento DATE,
    endereco TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de categorias de bebidas
CREATE TABLE categorias_bebidas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL,
    descricao TEXT
);

-- Tabela de bebidas
CREATE TABLE bebidas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    marca VARCHAR(100),
    categoria_id INT,
    preco DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    stock_minimo INT DEFAULT 10,
    unidade_medida VARCHAR(20),
    descricao TEXT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias_bebidas(id)
);

-- Tabela de mesas
CREATE TABLE mesas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero VARCHAR(10) UNIQUE NOT NULL,
    capacidade INT DEFAULT 4,
    status ENUM('livre', 'ocupada', 'reservada') DEFAULT 'livre',
    localizacao VARCHAR(50)
);

-- Tabela de reservas
CREATE TABLE reservas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_id INT,
    mesa_id INT,
    data_reserva DATE,
    hora TIME,
    pessoas INT,
    observacoes TEXT,
    status ENUM('pendente', 'confirmada', 'cancelada') DEFAULT 'pendente',
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (mesa_id) REFERENCES mesas(id)
);

-- Tabela de pedidos
CREATE TABLE pedidos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mesa_id INT,
    cliente_id INT,
    funcionario_id INT,
    total DECIMAL(10,2),
    status ENUM('aberto', 'fechado', 'cancelado') DEFAULT 'aberto',
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mesa_id) REFERENCES mesas(id),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id)
);

-- Tabela de itens do pedido
CREATE TABLE pedido_itens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pedido_id INT,
    bebida_id INT,
    quantidade INT,
    preco_unitario DECIMAL(10,2),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (bebida_id) REFERENCES bebidas(id)
);

-- Tabela de atividades
CREATE TABLE atividades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    acao VARCHAR(255),
    modulo VARCHAR(50),
    data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Inserir dados iniciais
INSERT INTO usuarios (nome, email, senha, tipo) VALUES 
('Administrador', 'admin@blacknice.com', MD5('admin123'), 'admin'),
('Funcionário Teste', 'func@blacknice.com', MD5('func123'), 'funcionario');

INSERT INTO funcionarios (usuario_id, cargo, telefone, data_admissao) VALUES 
(1, 'Gerente', '912345678', CURDATE()),
(2, 'Garçom', '923456789', CURDATE());

INSERT INTO categorias_bebidas (nome) VALUES 
('Álcool'), ('Água'), ('Gasosa'), ('Vinho'), ('Whisky'), ('Cerveja'), ('Vodka'), ('Licor'), ('Refrigerante'), ('Suco');

INSERT INTO bebidas (nome, marca, categoria_id, preco, stock, unidade_medida, descricao) VALUES 
('Água Mineral', 'Luso', 2, 1.50, 100, 'Garrafa', 'Água mineral natural 500ml'),
('Coca-Cola', 'Coca-Cola', 9, 2.50, 50, 'Lata', 'Refrigerante 330ml'),
('Super Bock', 'Super Bock', 6, 2.00, 80, 'Garrafa', 'Cerveja 330ml'),
('Vinho Tinto', 'Quinta do Crasto', 4, 4.50, 30, 'Copo', 'Vinho tinto reserva'),
('Whisky', 'Johnnie Walker', 5, 6.00, 20, 'Dose', 'Whisky Black Label'),
('Vodka', 'Smirnoff', 7, 5.00, 25, 'Dose', 'Vodka red label'),
('Sumo Laranja', 'Compal', 10, 2.50, 40, 'Lata', 'Sumo de laranja 330ml'),
('Água com Gás', 'Pedras', 2, 1.80, 60, 'Garrafa', 'Água com gás 500ml'),
('Gin', 'Bombay Sapphire', 1, 5.50, 15, 'Dose', 'Gin premium'),
('Vinho Branco', 'Casal Garcia', 4, 3.50, 35, 'Copo', 'Vinho branco verde');

INSERT INTO mesas (numero, capacidade, localizacao) VALUES 
('M01', 4, 'Terraço'), ('M02', 4, 'Interior'), ('M03', 6, 'Terraço'), 
('M04', 2, 'Interior'), ('M05', 8, 'Sala VIP'), ('M06', 4, 'Terraço'),
('M07', 4, 'Interior'), ('M08', 6, 'Terraço'), ('M09', 2, 'Interior'),
('M10', 8, 'Sala VIP'), ('M11', 4, 'Bar'), ('M12', 4, 'Bar');

INSERT INTO clientes (nome, telefone, email, nif) VALUES 
('João Silva', '912345670', 'joao@email.com', '123456789'),
('Maria Santos', '923456701', 'maria@email.com', '987654321'),
('Carlos Oliveira', '934567012', 'carlos@email.com', '456789123'),
('Ana Pereira', '945678123', 'ana@email.com', '321654987');

-- Inserir algumas atividades de exemplo
INSERT INTO atividades (usuario_id, acao, modulo) VALUES 
(1, 'Login no sistema', 'Autenticação'),
(2, 'Registrou novo cliente', 'Clientes'),
(1, 'Adicionou nova bebida', 'Bebidas'),
(2, 'Criou novo pedido', 'Pedidos');