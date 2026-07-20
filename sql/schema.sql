-- Base de datos: gestion_inventario_constructora
CREATE DATABASE IF NOT EXISTS gestion_inventario_constructora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_inventario_constructora;

-- Tabla de categorías de materiales (cemento, fierros, acabados, etc.)
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de proveedores
CREATE TABLE proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    contacto VARCHAR(150) NULL,
    telefono VARCHAR(30) NULL,
    email VARCHAR(150) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de materiales
CREATE TABLE materiales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    categoria_id INT NULL,
    proveedor_id INT NULL,
    unidad_medida VARCHAR(30) NOT NULL DEFAULT 'unidad', -- kg, saco, m3, unidad, etc.
    stock_actual DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock_minimo DECIMAL(12,2) NOT NULL DEFAULT 0,
    precio_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE SET NULL
);

-- Tabla de movimientos de inventario (entradas y salidas)
CREATE TABLE movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    material_id INT NOT NULL,
    tipo ENUM('entrada','salida') NOT NULL,
    cantidad DECIMAL(12,2) NOT NULL,
    obra_destino VARCHAR(150) NULL, -- a qué obra/proyecto se destina (para salidas)
    observacion VARCHAR(255) NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (material_id) REFERENCES materiales(id) ON DELETE CASCADE
);

-- Datos de ejemplo
INSERT INTO categorias (nombre, descripcion) VALUES
('Cemento y agregados', 'Cemento, arena, gravilla, etc.'),
('Fierros y aceros', 'Varillas, mallas, alambres'),
('Acabados', 'Pintura, ceramica, yeso'),
('Herramientas', 'Herramientas manuales y electricas');

INSERT INTO proveedores (nombre, contacto, telefono, email) VALUES
('Distribuidora Constructora Ltda.', 'Juan Pérez', '+56912345678', 'contacto@distconstructora.cl'),
('Aceros del Sur', 'María Rojas', '+56987654321', 'ventas@acerosdelsur.cl');

INSERT INTO materiales (nombre, categoria_id, proveedor_id, unidad_medida, stock_actual, stock_minimo, precio_unitario) VALUES
('Cemento Portland 25kg', 1, 1, 'saco', 120, 30, 6500),
('Fierro 8mm x 6m', 2, 2, 'unidad', 15, 20, 4200),
('Pintura látex blanco 20L', 3, 1, 'balde', 8, 5, 45000);
