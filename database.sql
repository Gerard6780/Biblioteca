-- ============================================
-- SISTEMA DE GESTIÓN DE BIBLIOTECA
-- Base de datos completa con 4 tablas relacionadas
-- ============================================

-- Eliminar base de datos si existe
DROP DATABASE IF EXISTS biblioteca;

-- Crear base de datos
CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE biblioteca;

-- ============================================
-- TABLA: categorias
-- Descripción: Categorías de libros
-- ============================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    INDEX idx_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: usuarios
-- Descripción: Usuarios del sistema (bibliotecarios y lectores)
-- ============================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('bibliotecario', 'lector') NOT NULL DEFAULT 'lector',
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: libros
-- Descripción: Catálogo de libros de la biblioteca
-- ============================================
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    categoria_id INT NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    precio DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    fecha_publicacion DATE,
    estado ENUM('disponible', 'prestado', 'mantenimiento') NOT NULL DEFAULT 'disponible',
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_titulo (titulo),
    INDEX idx_autor (autor),
    INDEX idx_categoria (categoria_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: prestamos
-- Descripción: Control de préstamos de libros
-- ============================================
CREATE TABLE prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libro_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha_prestamo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_devolucion_prevista DATE NOT NULL,
    fecha_devolucion_real DATETIME NULL,
    estado ENUM('activo', 'devuelto', 'retrasado') NOT NULL DEFAULT 'activo',
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_libro (libro_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha_prestamo (fecha_prestamo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERCIÓN DE DATOS DE EJEMPLO
-- ============================================

-- Insertar categorías (5 registros)
INSERT INTO categorias (nombre, descripcion) VALUES
('Ficción', 'Novelas y cuentos de ficción literaria'),
('No Ficción', 'Libros basados en hechos reales y ensayos'),
('Ciencia', 'Libros científicos y de divulgación'),
('Historia', 'Libros de historia y biografías'),
('Tecnología', 'Libros sobre programación, informática y tecnología');

-- Insertar usuarios (6 registros)
-- Contraseñas: Admin123, Juan123, Maria123, Pedro123, Ana123, Carlos123
INSERT INTO usuarios (nombre, email, password, rol, fecha_registro) VALUES
('Administrador', 'admin@biblioteca.com', '$2y$10$8zPJUVb6T8ngm2D96h2YVOL9kYg5t/F4pJ6nwksF5.1O3aLsk9vgS', 'bibliotecario', '2024-01-15 10:00:00'),
('Juan Pérez', 'juan@email.com', '$2y$10$mcEk5F0nb4UMWBHJf65NIugvv5OnBn7rZrOhx6k2edeEuUU6bEL2C', 'lector', '2024-02-20 14:30:00'),
('María García', 'maria@email.com', '$2y$10$yKuEaWaRHgSEjps0dkB4hereX2nTBSBUzgR8hXA.aTHSZLq74b5we', 'lector', '2024-03-10 09:15:00'),
('Pedro Martínez', 'pedro@email.com', '$2y$10$DFrqjYCuN9A5J.Qkvdns6u3iRbPsSPKteFn3kiNHLeLBNaqevkJF6', 'lector', '2024-04-05 16:45:00'),
('Ana López', 'ana@email.com', '$2y$10$nrbs0RaZdlKsl1ZH1qtHt.x1K1WS4ctVl3d7EBVmDPlxKZAxtoY2O', 'bibliotecario', '2024-05-12 11:20:00'),
('Carlos Rodríguez', 'carlos@email.com', '$2y$10$7K71hu7oFyvo/7tVWJAenOS6wbN9dYyBzTvrU0Rs5Ns8tXO8nGS92', 'lector', '2024-06-18 13:00:00');

-- Insertar libros (15 registros)
INSERT INTO libros (titulo, autor, isbn, categoria_id, stock, precio, fecha_publicacion, estado) VALUES
('Cien años de soledad', 'Gabriel García Márquez', '978-0307474728', 1, 5, 24.99, '1967-05-30', 'disponible'),
('1984', 'George Orwell', '978-0451524935', 1, 3, 19.99, '1949-06-08', 'disponible'),
('El principito', 'Antoine de Saint-Exupéry', '978-0156012195', 1, 8, 15.50, '1943-04-06', 'disponible'),
('Sapiens', 'Yuval Noah Harari', '978-0062316097', 2, 4, 29.99, '2011-01-01', 'disponible'),
('Educated', 'Tara Westover', '978-0399590504', 2, 2, 22.50, '2018-02-20', 'prestado'),
('Breve historia del tiempo', 'Stephen Hawking', '978-0553380163', 3, 6, 27.99, '1988-04-01', 'disponible'),
('El gen egoísta', 'Richard Dawkins', '978-0199291151', 3, 3, 25.00, '1976-01-01', 'disponible'),
('Cosmos', 'Carl Sagan', '978-0345539434', 3, 4, 26.50, '1980-01-01', 'disponible'),
('La Segunda Guerra Mundial', 'Winston Churchill', '978-0395410561', 4, 2, 35.00, '1948-01-01', 'disponible'),
('Steve Jobs', 'Walter Isaacson', '978-1451648539', 4, 5, 28.99, '2011-10-24', 'disponible'),
('Clean Code', 'Robert C. Martin', '978-0132350884', 5, 7, 42.99, '2008-08-01', 'disponible'),
('The Pragmatic Programmer', 'Andrew Hunt', '978-0135957059', 5, 4, 39.99, '1999-10-30', 'disponible'),
('JavaScript: The Good Parts', 'Douglas Crockford', '978-0596517748', 5, 3, 32.50, '2008-05-08', 'disponible'),
('Don Quijote de la Mancha', 'Miguel de Cervantes', '978-0060934347', 1, 6, 21.99, '1605-01-16', 'disponible'),
('El arte de la guerra', 'Sun Tzu', '978-1599869773', 4, 10, 12.99, '0500-01-01', 'disponible');

-- Insertar préstamos (12 registros)
INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, fecha_devolucion_prevista, fecha_devolucion_real, estado) VALUES
-- Préstamos devueltos
(1, 2, '2024-06-01 10:00:00', '2024-06-15', '2024-06-14 16:30:00', 'devuelto'),
(3, 3, '2024-06-05 11:20:00', '2024-06-19', '2024-06-18 09:45:00', 'devuelto'),
(6, 4, '2024-06-10 14:15:00', '2024-06-24', '2024-06-23 15:20:00', 'devuelto'),
(11, 2, '2024-06-15 09:30:00', '2024-06-29', '2024-06-28 10:00:00', 'devuelto'),

-- Préstamos activos
(5, 3, '2024-07-01 10:00:00', '2024-07-15', NULL, 'activo'),
(7, 4, '2024-07-05 11:30:00', '2024-07-19', NULL, 'activo'),
(12, 6, '2024-07-08 14:00:00', '2024-07-22', NULL, 'activo'),
(2, 2, '2024-07-10 09:15:00', '2024-07-24', NULL, 'activo'),

-- Préstamos retrasados (fecha de devolución prevista ya pasó)
(8, 3, '2024-06-20 10:00:00', '2024-07-04', NULL, 'retrasado'),
(10, 4, '2024-06-22 11:45:00', '2024-07-06', NULL, 'retrasado'),
(13, 6, '2024-06-25 13:20:00', '2024-07-09', NULL, 'retrasado'),
(14, 2, '2024-06-28 15:00:00', '2024-07-12', NULL, 'retrasado');

-- ============================================
-- VERIFICACIÓN DE DATOS
-- ============================================

-- Mostrar resumen de datos insertados
SELECT 'Categorías insertadas:' AS Tabla, COUNT(*) AS Total FROM categorias
UNION ALL
SELECT 'Usuarios insertados:', COUNT(*) FROM usuarios
UNION ALL
SELECT 'Libros insertados:', COUNT(*) FROM libros
UNION ALL
SELECT 'Préstamos insertados:', COUNT(*) FROM prestamos;

-- ============================================
-- FIN DEL SCRIPT
-- ============================================
