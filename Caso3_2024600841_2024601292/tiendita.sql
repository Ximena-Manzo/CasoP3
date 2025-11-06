CREATE DATABASE IF NOT EXISTS tiendita;
USE tiendita;


CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    descripcion TEXT,
    precio DECIMAL(10,2)
);

INSERT INTO productos (nombre, descripcion, precio) VALUES
('Café Latte', 'Bebida de café espresso con leche vaporizada.', 45.00),
('Té Matcha', 'Té verde japonés con un sabor suave y energético.', 50.00),
('Brownie de Chocolate', 'Pastelito de chocolate con nuez.', 35.00),
('Croissant', 'Pan francés hojaldrado con mantequilla.', 25.00);

SELECT * FROM productos;