CREATE DATABASE IF NOT EXISTS tienda_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_crud;

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL CHECK (precio >= 0),
    cantidad INT NOT NULL CHECK (cantidad >= 0),
    categoria VARCHAR(50) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, cantidad, categoria) VALUES
('Teclado Mecánico RGB', 'Teclado con switches azules y retroiluminación', 150000.00, 15, 'Periféricos'),
('Mouse Inalámbrico', 'Mouse ergonómico óptico de 1600 DPI', 45000.00, 30, 'Periféricos'),
('Monitor 24 pulgadas', 'Monitor Full HD IPS 75Hz HDMI/VGA', 580000.00, 8, 'Monitores');

