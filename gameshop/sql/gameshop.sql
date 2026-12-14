DROP DATABASE IF EXISTS gameshop;
CREATE DATABASE gameshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gameshop;

CREATE TABLE productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    plataforma VARCHAR(20) NOT NULL,
    genero VARCHAR(30) NOT NULL,
    precio DECIMAL(6,2) NOT NULL, 
    descuento TINYINT UNSIGNED NOT NULL DEFAULT 0, -- porcentaje: 0 a 100
    valoracion TINYINT UNSIGNED NOT NULL DEFAULT 0,
    emoji VARCHAR(10) NOT NULL DEFAULT '🎮',
    stock INT UNSIGNED NOT NULL DEFAULT 0, -- UNSIGNED: nunca negativo
    lanzamiento DATE NULL,
    destacado BOOLEAN NOT NULL DEFAULT FALSE,
    CHECK (descuento <= 100)
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    creado DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL REFERENCES usuario(id),
    total DECIMAL(8, 2) NOT NULL,
    gastos_envio DECIMAL(5, 2) DEFAULT 0,
    nombre VARCHAR(50) NOT NULL,
    direccion VARCHAR(150) NOT NULL,
    ciudad VARCHAR(60) NOT NULL,
    cp CHAR(5) NOT NULL,
    estado ENUM('pendiente', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    creado DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pedido_detalle (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
    producto_id INT NOT NULL REFERENCES productos(id) ON DELETE RESTRICT,
    cantidad TINYINT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(6, 2) NOT NULL,
    CONSTRAINT uk_pedido_producto UNIQUE(pedido_id, producto_id)
) ENGINE=InnoDB;

INSERT INTO productos (id, nombre, plataforma, genero, precio, descuento, valoracion, emoji, stock, lanzamiento, destacado) VALUES
(1, 'Zelda: Tears of the Kingdom', 'Switch', 'Aventura', 70, 10, 4, '🧝', 5, '2023-05-12', TRUE),
(2, 'Elden Ring', 'PS5', 'RPG', 49.99, 10, 5, '⚔️', 2, '2022-02-25', TRUE),
(3, 'EA Sports FC 25', 'Xbox', 'Deportes', 39.99, 0, 3, '⚽', 2, '2024-09-27', TRUE),
(4, 'Cyberpunk 2077', 'PS5', 'RPG', 39.99, 30, 4, '🌆', 6, '2020-12-10', TRUE),
(5, 'Minecraft: "Bedrock Edition"', 'Móvil', 'Simulación', 9.99, 20, 5, '🧊', 13, '2019-12-10', FALSE),
(6, 'Kingdom Come Deliverance II', 'PC', 'Aventura', 69.99, 20, 4, '🏰', 8, '2025-02-04', FALSE),
(7, 'EA Sports FC 27', 'PS5', 'Deportes', 69.99, 0, 3, '⚽', 0, '2026-09-25', FALSE),
(8, 'American Truck Simulator', 'PC', 'Simulación', 19.99, 0, 5, '🚚', 6, '2016-02-02', FALSE);

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@gameshop.es',
'$2y$10$D.6b9aM7f9GY/Ye479ka7uRixBwYhtw6mLqQ6z.Xx8IpvtsCjiniu', 'admin');