CREATE DATABASE IF NOT EXISTS barberia_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barberia_mvc;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS turnos;
DROP TABLE IF EXISTS barbero_servicios;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS barberos;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE barberos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    rol VARCHAR(80) NOT NULL,
    especialidad VARCHAR(120) NOT NULL,
    instagram VARCHAR(255) NULL,
    foto_url VARCHAR(255) NOT NULL,
    activo TINYINT(1) DEFAULT 1
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    barbero_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barbero_id) REFERENCES barberos(id) ON DELETE CASCADE
);

CREATE TABLE servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    subtitulo VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    duracion_min INT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    requiere_sena TINYINT(1) DEFAULT 0,
    destacado TINYINT(1) DEFAULT 0
);

CREATE TABLE barbero_servicios (
    barbero_id INT NOT NULL,
    servicio_id INT NOT NULL,
    PRIMARY KEY (barbero_id, servicio_id),
    FOREIGN KEY (barbero_id) REFERENCES barberos(id) ON DELETE CASCADE,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE
);

CREATE TABLE turnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_nombre VARCHAR(100) NOT NULL,
    cliente_telefono VARCHAR(30) NOT NULL,
    barbero_id INT NOT NULL,
    servicio_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('Pendiente', 'Señado', 'Completado', 'Cancelado') DEFAULT 'Pendiente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barbero_id) REFERENCES barberos(id) ON DELETE CASCADE,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_turno (barbero_id, fecha, hora)
);

-- Equipo oficial de Odin Barbershop
INSERT INTO barberos (id, nombre, rol, especialidad, instagram, foto_url) VALUES 
(1, 'Axel', 'Barbero', 'Solo Corte & Barba • Fades', 'axeellezequiel', 'public/img/axel.jpg'),
(2, 'Jonathan', 'Barbero', 'Solo Corte & Barba • Desvanecidos', 'https://www.instagram.com/p/DeflDcCi1HJdeB23eiwWgDsWvhG_DSzYJIp6-00/', 'public/img/jonathan.jpg'),
(3, 'Agustina', 'Estilista & Colorista', 'Color, Mechas & Permanente', 'denettestilista', 'public/img/agustina.jpg');

-- Servicios de Odin Barbershop
INSERT INTO servicios (id, nombre, subtitulo, descripcion, duracion_min, precio, requiere_sena, destacado) VALUES 
(1, 'Corte de Cabello', 'Con máquina o tijera', 'Fade, degradé clásico o moderno con máquina y tijera, lavado y terminación.', 30, 9000.00, 0, 0),
(2, 'Corte + Barba', 'Diseño, corte y desvanecido', 'Servicio completo de corte a medida más diseño y perfilado de barba con navaja.', 45, 12500.00, 0, 1),
(3, 'Perfilado de Barba', 'Toalla caliente & navaja', 'Diseño, rebaje y perfilado prolijo de barba con fomento y aceites hidratantes.', 30, 6000.00, 0, 0),
(4, 'Color Global', 'Color entero unisex', 'Tintura global pareja, platinados o tonos fantasía. Se reserva con seña previa.', 90, 26000.00, 1, 0),
(5, 'Mechas & Reflejos', 'Iluminación y desgastes', 'Mechas con gorro o papel, reflejos e iluminación unisex. Se reserva con seña previa.', 90, 28000.00, 1, 0),
(6, 'Permanente & Rulos', 'Rulos y ondulado • Alisados', 'Permanente de rulos definidos, ondulado natural o alisados sin formol. Requiere seña previa.', 90, 24000.00, 1, 0);

-- Asignación estricta de especialidades por profesional
INSERT INTO barbero_servicios (barbero_id, servicio_id) VALUES (1, 1), (1, 2), (1, 3);
INSERT INTO barbero_servicios (barbero_id, servicio_id) VALUES (2, 1), (2, 2), (2, 3);
INSERT INTO barbero_servicios (barbero_id, servicio_id) VALUES (3, 4), (3, 5), (3, 6);

-- Cuentas exclusivas para trabajadores (Contraseña para todos: odin1234)
INSERT INTO usuarios (nombre, email, password_hash, barbero_id) VALUES
('Axel (Barbero)', 'axel@odin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Jonathan (Barbero)', 'jonathan@odin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
('Agustina (Estilista)', 'agustina@odin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3);
