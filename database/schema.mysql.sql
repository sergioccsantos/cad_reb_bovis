CREATE TABLE IF NOT EXISTS lotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_lote VARCHAR(100) NOT NULL UNIQUE,
    genero VARCHAR(20),
    quantidade INT NOT NULL DEFAULT 0,
    entrada DATE,
    status VARCHAR(50),
    peso_total DECIMAL(10,2),
    peso_medio DECIMAL(10,2),
    ultima_pesagem DATE,
    ultima_vacina DATE,
    observacoes TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS animais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    lote_id INT NULL,
    genero VARCHAR(20) NOT NULL,
    cor_raca VARCHAR(100),
    marca VARCHAR(10),
    nascimento DATE,
    faixa_idade VARCHAR(50),
    entrada DATE,
    origem VARCHAR(150),
    status VARCHAR(30) NOT NULL DEFAULT 'VIVO',
    observacoes TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_animais_lote (lote_id),
    INDEX idx_animais_status (status),
    INDEX idx_animais_genero (genero),
    INDEX idx_animais_entrada (entrada),
    CONSTRAINT fk_animais_lote FOREIGN KEY (lote_id) REFERENCES lotes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS parametros_sistema (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(40) NOT NULL,
    valor VARCHAR(150) NOT NULL,
    ordem INT NOT NULL DEFAULT 0,
    UNIQUE KEY uq_parametro_tipo_valor (tipo, valor)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO parametros_sistema (tipo, valor, ordem) VALUES
('genero_animal', 'MACHO', 1), ('genero_animal', 'FEMEA', 2),
('genero_lote', 'MACHO', 1), ('genero_lote', 'FEMEA', 2), ('genero_lote', 'MISTO', 3),
('status_animal', 'VIVO', 1), ('status_animal', 'VENDIDO', 2), ('status_animal', 'MORTO', 3),
('status_animal', 'ALEJADO', 4), ('status_animal', 'COLOCADO A MAIS', 5),
('status_lote', 'PASTO NORTE A', 1), ('status_lote', 'PASTO NORTE B', 2),
('status_lote', 'PASTO NORTE C', 3), ('status_lote', 'PASTO NORDESTE', 4),
('status_lote', 'PASTO AÇUDE', 5), ('status_lote', 'PASTO SUL', 6),
('status_lote', 'PASTO DA FRENTE', 7), ('status_lote', 'PASTO PRAINHA', 8),
('status_lote', 'PASTO SEDE', 9), ('status_lote', 'PASTO NOROESTE', 10),
('status_lote', 'VENDIDO', 11),
('marca', 'N', 1), ('marca', 'S', 2), ('marca', 'G', 3), ('marca', 'P', 4),
('origem', 'FAZENDA', 1), ('origem', 'NEGUINHO/ALEIXA', 2), ('origem', 'PEDRO/PAULO', 3),
('origem', 'PEDRO', 4), ('origem', 'ELVINA', 5);
