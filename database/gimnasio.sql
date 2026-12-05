-- ============================================================================
-- Base de datos FitZone
-- Incluye 6 clases, 3 planes, 32 socios (11 meses) y 48 asistencias históricas.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS fitzone_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE fitzone_db;

-- 1. Tabla de clases dirigidas
CREATE TABLE IF NOT EXISTS clases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    categoria ENUM('Cardio', 'Fuerza', 'Cuerpo y Mente') NOT NULL,
    horario VARCHAR(80) NOT NULL,
    capacidad_max INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de planes de suscripción
CREATE TABLE IF NOT EXISTS planes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    precio_mensual DECIMAL(6,2) NOT NULL,
    descripcion VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla de socios (con relación a planes y fecha_alta para altas mensuales)
CREATE TABLE IF NOT EXISTS socios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    plan_id INT NOT NULL,
    fecha_alta DATE NOT NULL,
    CONSTRAINT fk_socios_plan
        FOREIGN KEY (plan_id) REFERENCES planes(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla de asistencias por clase y fecha
CREATE TABLE IF NOT EXISTS asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clase_id INT NOT NULL,
    fecha DATE NOT NULL,
    num_asistentes INT NOT NULL,
    CONSTRAINT fk_asistencias_clase
        FOREIGN KEY (clase_id) REFERENCES clases(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla de mensajes del formulario de contacto
CREATE TABLE IF NOT EXISTS mensajes_contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    asunto VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Datos iniciales realistas
-- ============================================================================

INSERT INTO clases (nombre, categoria, horario, capacidad_max) VALUES
('Spinning', 'Cardio', 'Lunes y Miércoles · 18:30', 25),
('CrossFit', 'Fuerza', 'Martes y Jueves · 19:30', 20),
('BodyPump', 'Fuerza', 'Lunes, Miércoles y Viernes · 10:00', 30),
('Yoga', 'Cuerpo y Mente', 'Martes y Jueves · 09:00', 18),
('Pilates', 'Cuerpo y Mente', 'Miércoles y Viernes · 17:30', 16),
('Zumba', 'Cardio', 'Viernes y Sábados · 11:30', 28);

INSERT INTO planes (nombre, precio_mensual, descripcion) VALUES
('Básico', 29.90, 'Acceso completo a sala de musculación y cardio en horario de mañanas.'),
('Pro', 44.90, 'Acceso ilimitado todo el día + todas las clases dirigidas incluidas.'),
('Elite', 64.90, 'Todo lo del plan Pro + 2 sesiones mensuales con entrenador personal y zona spa.');

INSERT INTO socios (nombre, email, plan_id, fecha_alta) VALUES
('Carlos Ruiz', 'carlos.ruiz@ejemplo.es', 1, '2026-01-10'),
('Marta Pons', 'marta.pons@ejemplo.es', 2, '2026-01-22'),
('David Soler', 'david.soler@ejemplo.es', 2, '2026-02-05'),
('Elena Vidal', 'elena.vidal@ejemplo.es', 3, '2026-02-18'),
('Laura Gómez', 'laura.gomez@ejemplo.es', 2, '2026-03-04'),
('Javier Morales', 'javier.morales@ejemplo.es', 1, '2026-03-14'),
('Sofía Navarro', 'sofia.navarro@ejemplo.es', 2, '2026-03-27'),
('Pablo Torres', 'pablo.torres@ejemplo.es', 3, '2026-04-08'),
('Lucía Martín', 'lucia.martin@ejemplo.es', 1, '2026-04-19'),
('Andrés Castro', 'andres.castro@ejemplo.es', 2, '2026-05-03'),
('Carmen Díaz', 'carmen.diaz@ejemplo.es', 2, '2026-05-15'),
('Hugo Serrano', 'hugo.serrano@ejemplo.es', 3, '2026-05-26'),
('Valeria Ortiz', 'valeria.ortiz@ejemplo.es', 1, '2026-06-07'),
('Diego Romero', 'diego.romero@ejemplo.es', 2, '2026-06-19'),
('Nerea Alonso', 'nerea.alonso@ejemplo.es', 2, '2026-07-04'),
('Marcos Gil', 'marcos.gil@ejemplo.es', 3, '2026-07-16'),
('Paula Medina', 'paula.medina@ejemplo.es', 1, '2026-07-28'),
('Adrián Vega', 'adrian.vega@ejemplo.es', 2, '2026-08-09'),
('Clara Méndez', 'clara.mendez@ejemplo.es', 2, '2026-08-21'),
('Óscar Ibáñez', 'oscar.ibanez@ejemplo.es', 1, '2026-09-02'),
('Irene Rubio', 'irene.rubio@ejemplo.es', 2, '2026-09-11'),
('Mateo León', 'mateo.leon@ejemplo.es', 3, '2026-09-19'),
('Alba Herrera', 'alba.herrera@ejemplo.es', 2, '2026-09-28'),
('Raúl Blanco', 'raul.blanco@ejemplo.es', 1, '2026-10-05'),
('Noa Suárez', 'noa.suarez@ejemplo.es', 2, '2026-10-12'),
('Sergio Peña', 'sergio.pena@ejemplo.es', 3, '2026-10-19'),
('Aitana Flores', 'aitana.flores@ejemplo.es', 2, '2026-10-25'),
('Iker Cabrera', 'iker.cabrera@ejemplo.es', 2, '2026-11-03'),
('Julia Santos', 'julia.santos@ejemplo.es', 1, '2026-11-09'),
('Bruno Prieto', 'bruno.prieto@ejemplo.es', 3, '2026-11-15'),
('Carla Domínguez', 'carla.dominguez@ejemplo.es', 2, '2026-11-21'),
('Leo Gallego', 'leo.gallego@ejemplo.es', 2, '2026-11-28');

-- Asistencias distribuidas en 8 meses
INSERT INTO asistencias (clase_id, fecha, num_asistentes) VALUES
-- Spinning (id 1)
(1, '2026-04-06', 18), (1, '2026-05-04', 20), (1, '2026-06-08', 22), (1, '2026-07-06', 21),
(1, '2026-08-10', 19), (1, '2026-09-07', 23), (1, '2026-10-05', 24), (1, '2026-11-02', 25),
-- CrossFit (id 2)
(2, '2026-04-07', 15), (2, '2026-05-05', 16), (2, '2026-06-09', 18), (2, '2026-07-07', 17),
(2, '2026-08-11', 16), (2, '2026-09-08', 19), (2, '2026-10-06', 19), (2, '2026-11-03', 20),
-- BodyPump (id 3)
(3, '2026-04-08', 22), (3, '2026-05-06', 24), (3, '2026-06-10', 25), (3, '2026-07-08', 23),
(3, '2026-08-12', 21), (3, '2026-09-09', 27), (3, '2026-10-07', 28), (3, '2026-11-04', 29),
-- Yoga (id 4)
(4, '2026-04-09', 12), (4, '2026-05-07', 13), (4, '2026-06-11', 15), (4, '2026-07-09', 14),
(4, '2026-08-13', 13), (4, '2026-09-10', 16), (4, '2026-10-08', 17), (4, '2026-11-05', 18),
-- Pilates (id 5)
(5, '2026-04-10', 11), (5, '2026-05-08', 12), (5, '2026-06-12', 13), (5, '2026-07-10', 12),
(5, '2026-08-14', 11), (5, '2026-09-11', 14), (5, '2026-10-09', 15), (5, '2026-11-06', 16),
-- Zumba (id 6)
(6, '2026-04-11', 20), (6, '2026-05-09', 22), (6, '2026-06-13', 24), (6, '2026-07-11', 23),
(6, '2026-08-15', 21), (6, '2026-09-12', 25), (6, '2026-10-10', 26), (6, '2026-11-07', 27);
