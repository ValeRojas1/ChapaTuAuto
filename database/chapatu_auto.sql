-- database/chapatu_auto.sql
CREATE DATABASE IF NOT EXISTS chapatu_auto;
USE chapatu_auto;

CREATE TABLE `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `rol` ENUM('trabajador', 'admin') DEFAULT 'trabajador'
);

CREATE TABLE `puntos_destino` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL
);

CREATE TABLE `vehiculos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `placa` VARCHAR(20) NOT NULL,
  `capacidad` INT DEFAULT 4
);

CREATE TABLE `solicitudes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario_id` INT NOT NULL,
  `punto_destino_id` INT NOT NULL,
  `fecha_solicitud` DATETIME NOT NULL,
  `fecha_viaje` DATETIME NOT NULL,
  `asientos_requeridos` INT NOT NULL,
  `estado` ENUM('pendiente', 'aprobada', 'rechazada') DEFAULT 'pendiente',
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`),
  FOREIGN KEY (`punto_destino_id`) REFERENCES `puntos_destino`(`id`)
);

CREATE TABLE `asignaciones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `solicitud_id` INT NOT NULL,
  `vehiculo_id` INT NOT NULL,
  `asientos_asignados` INT NOT NULL,
  FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes`(`id`),
  FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos`(`id`)
);

-- Datos de prueba
INSERT INTO `usuarios` (`nombre`, `email`, `rol`) VALUES
('Juan Perez', 'juan@institucion.com', 'trabajador'),
('Maria Gomez', 'maria@institucion.com', 'trabajador'),
('Carlos Ruiz', 'carlos@institucion.com', 'admin');

INSERT INTO `puntos_destino` (`nombre`) VALUES
('Sede Principal'),
('Sucursal Norte'),
('Sucursal Sur'),
('Almacén Central');

INSERT INTO `vehiculos` (`placa`, `capacidad`) VALUES
('ABC-123', 4), ('DEF-456', 4), ('GHI-789', 4), ('JKL-012', 4), ('MNO-345', 4),
('PQR-678', 4), ('STU-901', 4), ('VWX-234', 4), ('YZA-567', 4), ('BCD-890', 4);
