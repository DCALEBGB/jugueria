

CREATE DATABASE IF NOT EXISTS jugueria_db
  CHARACTER SET utf8
  COLLATE utf8_spanish_ci;

USE jugueria_db;

CREATE TABLE usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    rol         ENUM('admin', 'empleado') DEFAULT 'empleado',
    activo      TINYINT(1) DEFAULT 1,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(80) NOT NULL,
    descripcion VARCHAR(200),
    icono       VARCHAR(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '🍃',
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


CREATE TABLE menu (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(120) NOT NULL,
    descripcion  TEXT,
    precio       DECIMAL(6,2) NOT NULL,
    categoria_id INT,
    disponible   TINYINT(1) DEFAULT 1,
    imagen       VARCHAR(255) DEFAULT NULL,
    creado_en    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON DELETE SET NULL
);

INSERT INTO usuarios (nombre, email, password, rol) VALUES
(
    'Administrador',
    'admin@jugueria.com',
    '$2y$10$KIXtX9P8yBXFHXEeGJXdROGhCxMjPHhHxjVxKXBKFWAUFJHXJXJXu',
    'admin'
);

INSERT INTO categorias (nombre, descripcion, icono) VALUES
('Jugos Naturales',    'Jugos frescos preparados al momento',          '🍊'),
('Batidos',            'Batidos cremosos con leche o yogurt',          '🥤'),
('Ensaladas de Fruta', 'Mezclas de frutas frescas de temporada',       '🍓'),
('Especiales del Día', 'Preparaciones especiales con ingredientes del día', '⭐');

INSERT INTO menu (nombre, descripcion, precio, categoria_id, disponible) VALUES
('Jugo de Naranja',   'Naranja fresca exprimida al momento',     5.00, 1, 1),
('Jugo de Maracuyá',  'Maracuyá natural con un toque de azúcar', 5.50, 1, 1),
('Jugo Mixto Verde',  'Espinaca, manzana verde y pepino',        6.00, 1, 1),
('Batido de Fresa',   'Fresa fresca con leche y miel',           6.50, 2, 1),
('Batido de Lúcuma',  'Lúcuma peruana con leche evaporada',      7.00, 2, 1),
('Ensalada Tropical', 'Mango, papaya, piña y plátano',           5.00, 3, 1),
('Ensalada Clásica',  'Manzana, pera, uva y naranja',            4.50, 3, 1),
('Especial del Día',  'Consultar con el personal disponibilidad', 8.00, 4, 1);