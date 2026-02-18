CREATE DATABASE IF NOT EXISTS componentes_pc;
USE componentes_pc;

CREATE TABLE componentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    tipo VARCHAR(50),
    precio DECIMAL(10,2)
);

INSERT INTO componentes (nombre, tipo, precio) VALUES
('Intel Core i7', 'CPU', 320.50),
('AMD Ryzen 5', 'CPU', 210.00),
('NVIDIA RTX 4060', 'GPU', 450.99),
('Corsair 16GB DDR4', 'RAM', 89.99),
('Samsung SSD 1TB', 'Almacenamiento', 120.00);

