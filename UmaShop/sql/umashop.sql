-- =====================================================================
-- UmaShop - Script de base de datos (MySQL / MariaDB)
-- Crea la base, las tablas con sus llaves foráneas y datos de demostración.
-- Uso: importar este archivo completo desde phpMyAdmin (pestaña "Importar").
-- =====================================================================

DROP DATABASE IF EXISTS umashop;
CREATE DATABASE umashop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE umashop;

-- ---------------------------------------------------------------------
-- Tabla de usuarios
-- rol: 'cliente' o 'admin' (el visitante es quien no ha iniciado sesión)
-- token_recordar: hash SHA-256 del token de la cookie "Recordarme"
--                 (nunca se guarda la contraseña en la cookie)
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
                          id              INT AUTO_INCREMENT PRIMARY KEY,
                          nombre          VARCHAR(100) NOT NULL,
                          correo          VARCHAR(150) NOT NULL UNIQUE,
                          contrasena      VARCHAR(255) NOT NULL,          -- hash de password_hash()
                          rol             ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
                          token_recordar  CHAR(64) NULL,
                          token_expira    DATETIME NULL,
                          fecha_registro  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                          INDEX idx_token (token_recordar)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabla de categorías
-- ---------------------------------------------------------------------
CREATE TABLE categorias (
                            id      INT AUTO_INCREMENT PRIMARY KEY,
                            nombre  VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabla de productos
-- imagen: solo el nombre del archivo dentro de /imagenes/productos/
-- activo: 0 = desactivado (no se muestra en la tienda pero se conserva
--         para no romper el historial de órdenes)
-- ---------------------------------------------------------------------
CREATE TABLE productos (
                           id              INT AUTO_INCREMENT PRIMARY KEY,
                           id_categoria    INT NOT NULL,
                           nombre          VARCHAR(120) NOT NULL,
                           descripcion     TEXT NULL,
                           precio          DECIMAL(10,2) NOT NULL,
                           stock           INT NOT NULL DEFAULT 0,
                           imagen          VARCHAR(150) NULL,
                           insignia        VARCHAR(30) NULL,               -- 'Nuevo', 'Top Ventas', 'Edición Limitada'
                           activo          TINYINT(1) NOT NULL DEFAULT 1,
                           fecha_creacion  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                           CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria) REFERENCES categorias(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabla de órdenes
-- codigo_orden:  CMP-AAAA-#### (se completa justo después del INSERT)
-- codigo_retiro: ENT-XXXXXX (se presenta en el local para retirar)
-- ---------------------------------------------------------------------
CREATE TABLE ordenes (
                         id              INT AUTO_INCREMENT PRIMARY KEY,
                         codigo_orden    VARCHAR(20) NULL UNIQUE,
                         codigo_retiro   VARCHAR(10) NOT NULL UNIQUE,
                         id_usuario      INT NOT NULL,
                         total           DECIMAL(10,2) NOT NULL,
                         estado          ENUM('Pendiente','Entregado') NOT NULL DEFAULT 'Pendiente',
                         fecha           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                         fecha_entrega   DATETIME NULL,
                         CONSTRAINT fk_orden_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Detalle de cada orden (qué productos y a qué precio se compraron)
-- precio_unitario se copia al comprar para que el historial no cambie
-- si luego se modifica el precio del producto.
-- ---------------------------------------------------------------------
CREATE TABLE orden_detalle (
                               id               INT AUTO_INCREMENT PRIMARY KEY,
                               id_orden         INT NOT NULL,
                               id_producto      INT NOT NULL,
                               cantidad         INT NOT NULL,
                               precio_unitario  DECIMAL(10,2) NOT NULL,
                               CONSTRAINT fk_detalle_orden    FOREIGN KEY (id_orden)    REFERENCES ordenes(id) ON DELETE CASCADE,
                               CONSTRAINT fk_detalle_producto FOREIGN KEY (id_producto) REFERENCES productos(id)
) ENGINE=InnoDB;

-- =====================================================================
-- DATOS DE DEMOSTRACIÓN
-- =====================================================================

-- Contraseñas demo:  admin -> Admin2026   |   clientes -> Cliente2026
INSERT INTO usuarios (id, nombre, correo, contrasena, rol) VALUES
                                                               (1, 'Administrador UmaShop', 'admin@umashop.test',  '$2y$10$UrejTnAt2GtwfjeJCqKHveUaPX78aT6Kxu90EMsf8u1aQRH.jTEYS', 'admin'),
                                                               (2, 'Sofía Mendoza',         'sofia@umashop.test',  '$2y$10$3p5UxYbOXZTmqpoQGsJdWu7ULF0M1ql8sOdSa5FpM1361gVqHfABG', 'cliente'),
                                                               (3, 'Carlos Rivera',         'carlos@umashop.test', '$2y$10$3p5UxYbOXZTmqpoQGsJdWu7ULF0M1ql8sOdSa5FpM1361gVqHfABG', 'cliente');

INSERT INTO categorias (id, nombre) VALUES
                                        (1, 'Figuras'), (2, 'Peluches'), (3, 'Llaveros'), (4, 'Pósters'), (5, 'Accesorios');

INSERT INTO productos (id, id_categoria, nombre, descripcion, precio, stock, imagen, insignia, activo) VALUES
                                                                                                           (1,  1, 'Figura Nendoroid Symboli Rudolf',  'Un Nendoroid de la presidenta del consejo estudiantil de la Academia Tracen, Symboli Rudolf, ¡conocida también como el "emperador"!',          49.99, 6,  'nendorudolf.png',    'Edición Limitada', 1),
                                                                                                           (2,  1, 'Figura Trio-Try-It Chrono Genesis',              'De la nueva linea de figuras de FuRyu, ¡te traemos a Chrono Genesis!',             38.99, 15, 'triotrychronogenesis.png',    'Nuevo',            1),
                                                                                                           (3,  1, 'Figura Kotobukiya 1/7 Narita Taishin',       'Figura de alta fidelidad a escala 1/7 de Narita Taishin.',                       179.50, 3,  'kotobukiyataishin.png',    'Top Ventas',       1),
                                                                                                           (4,  2, 'Peluche Kuripan Nice Nature + Matikanetannhauser',            'Dos peluches de las favoritas de los fans en un combo de 2x1; llegan Nice Nature y Matikanetannhauser.',                     34.99, 14, 'kuripannature&tannhauser.png',   'Top Ventas',       1),
                                                                                                           (5,  2, 'Peluche Fumo Agnes Tachyon',              'Peluche de 20 cm de Agnes Tachyon, resultado de uno de sus más recientes experimentos de peluchificación.',                       19.50, 20, 'fumotachyon.jpg',   NULL,               1),
                                                                                                           (6,  2, 'Peluche Yurugao Oguri Cap + Tamamo Cross',          '¡Llegan las dos rivales más icónicas de la era Heisei, ahora en forma de un conjunto de peluches!',                 27.00, 8,  'yurugaooguri&tamamo.png',   'Nuevo',            1),
                                                                                                           (7,  3, 'Llavero WheatLoaves Gentildonna',          'Llavero acrílico doble cara con sin sangría y broche metálico de Gentildonna.',                 9.99, 30, 'wheatloavesgentildonna.png',   'Nuevo',            1),
                                                                                                           (8,  3, 'Llavero WheatLoaves Stay Gold',        'Llavero acrílico doble cara con sin sangría y broche metálico de Stay Gold.',                          9.99, 12, 'wheatloavesstego.png',   NULL,               1),
                                                                                                           (9,  4, 'Póster Cinderella Gray: Temporada 2',           'Póster en papel couché de 30 x 43 cm con acabado mate.',                       6.99, 25, 'postercingray.png',    NULL,               1),
                                                                                                           (10, 4, 'Póster Umamusume The Animation: Season 3',       'Póster en papel couché de 30 x 43 cm con acabado mate.',               22.00, 10, 'posterkitasan.png',    'Top Ventas',       1),
                                                                                                           (12, 5, 'Bolso Tote Mayano Top Gun',         'Bolso de lona resistente con estampado de Mayano Top Gun.',                       18.00, 0,  'totebagtopgun.png', NULL,               1),
                                                                                                           (13, 5, 'Pin Esmaltado Carat (descontinuado)', 'Pin metálico esmaltado con forma de un carat. Producto desactivado de ejemplo.',                  6.50, 4,  NULL,             NULL,               0);

-- Órdenes de ejemplo en distintos estados
INSERT INTO ordenes (id, codigo_orden, codigo_retiro, id_usuario, total, estado, fecha, fecha_entrega) VALUES
                                                                                                           (1, 'CMP-2026-0001', 'ENT-7F3A9C', 2, 44.98, 'Entregado', '2026-12-02 10:15:00', '2026-12-03 16:40:00'),
                                                                                                           (2, 'CMP-2026-0002', 'ENT-9B2M4K', 2, 49.50, 'Pendiente', '2026-12-06 18:20:00', NULL),
                                                                                                           (3, 'CMP-2026-0003', 'ENT-4QX8NT', 3, 58.99, 'Pendiente', '2026-12-07 09:05:00', NULL);

INSERT INTO orden_detalle (id_orden, id_producto, cantidad, precio_unitario) VALUES
                                                                                 (1, 4, 1, 34.99),
                                                                                 (1, 7, 1,  9.99),
                                                                                 (2, 1, 1, 49.50),
                                                                                 (3, 2, 1, 24.99),
                                                                                 (3, 9, 1, 12.00),
                                                                                 (3, 10, 1, 22.00);
