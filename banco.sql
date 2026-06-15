CREATE TABLE marcas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);
CREATE TABLE carros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca_id INT,
    modelo VARCHAR(100) NOT NULL,
    ano INT,
    preco DECIMAL(10, 2),
    cor VARCHAR(30)
    FOREIGN KEY (marca_id) REFERENCES marcas(id)
);


INSERT INTO marcas (nome) VALUES ('Toyota'), ('Ford'), ('Honda');

INSERT INTO carros (modelo, marca_id, ano, preco, cor, img_url) VALUES
('Corolla', 1, 2022, 120000.00, 'Prata'),
('Yaris', 1, 2023, 98000.00, 'Branco'),
('Ka', 2, 2021, 65000.00, 'Vermelho'Ranger', 2, 2024, 245000.00, 'Preto'),
('Civic', 3, 2023, 155000.00, 'Cinza'),
('City', 3, 2022, 112000.00, 'Azul')