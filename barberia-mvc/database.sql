CREATE DATABASE IF NOT EXISTS barberia_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barberia_mvc;

DROP TABLE IF EXISTS turnos;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS barberos;

CREATE TABLE barberos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    experiencia VARCHAR(50) NOT NULL,
    foto_url VARCHAR(255) NOT NULL,
    activo TINYINT(1) DEFAULT 1
);

CREATE TABLE servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    duracion_min INT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    destacado TINYINT(1) DEFAULT 0
);

CREATE TABLE turnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_nombre VARCHAR(100) NOT NULL,
    cliente_telefono VARCHAR(30) NOT NULL,
    barbero_id INT NOT NULL,
    servicio_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('Pendiente', 'Completado', 'Cancelado') DEFAULT 'Pendiente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barbero_id) REFERENCES barberos(id) ON DELETE CASCADE,
    FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_turno (barbero_id, fecha, hora)
);

-- Barberos de Odin Barber Shop
INSERT INTO barberos (nombre, especialidad, experiencia, foto_url) VALUES 
('Mateo "Odin" Silva', 'Master Fade, Diseños & Navaja', '8 años exp.', 'https://images.unsplash.com/photo-1583195764036-6dc248ac07d9?auto=format&fit=crop&w=600&q=80'),
('Lucas Rossi', 'Barba Vikinga & Tijera Clásica', '6 años exp.', 'https://images.unsplash.com/photo-1618077360395-f3068be8e001?auto=format&fit=crop&w=600&q=80'),
('Julián Méndez', 'Low Fade, Texturizado & Color', '5 años exp.', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80');

-- Servicios de Odin Barber Shop
INSERT INTO servicios (nombre, descripcion, duracion_min, precio, destacado) VALUES 
('Corte Clásico / Fade', 'Degradé de alta precisión (High, Mid o Low Fade), lavado capilar y styling con productos mate.', 30, 9000.00, 0),
('Ritual de Barba Odin', 'Perfilado a navaja, fomento con toalla caliente, vapor de ozono y bálsamo hidratante.', 30, 6000.00, 0),
('Combo Valhalla (Corte + Barba)', 'Nuestro servicio insignia: corte de autor + ritual tradicional de barba con toalla caliente.', 60, 13500.00, 1),
('Corte + Cejas + Lavado VIP', 'Corte completo, diseño y perfilado de cejas a navaja, lavado revitalizante y terminación.', 45, 11000.00, 0);
