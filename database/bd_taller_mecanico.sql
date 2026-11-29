USE `bd_taller_mecanico`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Eliminar tablas existentes en orden inverso de dependencia
DROP TABLE IF EXISTS `pagos`;
DROP TABLE IF EXISTS `detalle_repuestos`;
DROP TABLE IF EXISTS `detalle_servicios`;
DROP TABLE IF EXISTS `ordenes_trabajo`;
DROP TABLE IF EXISTS `vehiculos`;
DROP TABLE IF EXISTS `repuestos`;
DROP TABLE IF EXISTS `servicios`;
DROP TABLE IF EXISTS `mecanicos`;
DROP TABLE IF EXISTS `clientes`;

-- 1. Tabla Clientes (Nombres exactos del original)
CREATE TABLE `clientes` (
  `id_cliente` INT(11) NOT NULL AUTO_INCREMENT,
  `nombres` VARCHAR(100) NOT NULL,
  `apellidos` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(15) DEFAULT NULL,
  `correo` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_cliente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla Mecánicos (Columnas 'nombre' y 'apellido' en singular como en el original)
CREATE TABLE `mecanicos` (
  `id_mecanico` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `apellido` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(15) DEFAULT NULL,
  `especialidad` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_mecanico`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla Vehículos (Columnas 'id_vehiculos' y 'año' como en el original)
CREATE TABLE `vehiculos` (
  `id_vehiculos` INT(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` INT(11) NOT NULL,
  `placa` VARCHAR(10) NOT NULL,
  `marca` VARCHAR(50) NOT NULL,
  `modelo` VARCHAR(60) NOT NULL,
  `año` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id_vehiculos`),
  UNIQUE KEY `UNIQUE` (`placa`),
  KEY `INDEX` (`id_cliente`),
  CONSTRAINT `FK_vehiculos_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla Órdenes de Trabajo ('id_vehiculos' como en el original + FK)
CREATE TABLE `ordenes_trabajo` (
  `id_orden` INT(11) NOT NULL AUTO_INCREMENT,
  `id_vehiculos` INT(11) NOT NULL,
  `id_mecanico` INT(11) DEFAULT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` VARCHAR(30) NOT NULL,
  `descripcion` VARCHAR(250) DEFAULT NULL,
  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_orden`),
  KEY `INDEX` (`id_vehiculos`),
  KEY `idx_orden_mecanico` (`id_mecanico`),
  CONSTRAINT `FK_ordenes_vehiculos` FOREIGN KEY (`id_vehiculos`) REFERENCES `vehiculos` (`id_vehiculos`) ON UPDATE CASCADE,
  CONSTRAINT `FK_ordenes_mecanicos` FOREIGN KEY (`id_mecanico`) REFERENCES `mecanicos` (`id_mecanico`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla Catálogo de Servicios
CREATE TABLE `servicios` (
  `id_servicio` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `descripcion` VARCHAR(250) DEFAULT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_servicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla Catálogo de Repuestos ('id_repuestos' en plural como en el original)
CREATE TABLE `repuestos` (
  `id_repuestos` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  `stock` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_repuestos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Detalle de Servicios por Orden
CREATE TABLE `detalle_servicios` (
  `id_detalle_servicio` INT(11) NOT NULL AUTO_INCREMENT,
  `id_orden` INT(11) NOT NULL,
  `id_servicio` INT(11) NOT NULL,
  `precio_aplicado` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle_servicio`),
  KEY `idx_det_serv_orden` (`id_orden`),
  KEY `idx_det_serv_servicio` (`id_servicio`),
  CONSTRAINT `fk_det_serv_orden` FOREIGN KEY (`id_orden`) REFERENCES `ordenes_trabajo` (`id_orden`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_det_serv_servicio` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id_servicio`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Detalle de Repuestos por Orden (Apunta a 'id_repuestos')
CREATE TABLE `detalle_repuestos` (
  `id_detalle_repuesto` INT(11) NOT NULL AUTO_INCREMENT,
  `id_orden` INT(11) NOT NULL,
  `id_repuestos` INT(11) NOT NULL,
  `cantidad` INT(11) NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle_repuesto`),
  KEY `idx_det_rep_orden` (`id_orden`),
  KEY `idx_det_rep_repuesto` (`id_repuestos`),
  CONSTRAINT `fk_det_rep_orden` FOREIGN KEY (`id_orden`) REFERENCES `ordenes_trabajo` (`id_orden`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_det_rep_repuesto` FOREIGN KEY (`id_repuestos`) REFERENCES `repuestos` (`id_repuestos`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabla Pagos
CREATE TABLE `pagos` (
  `id_pago` INT(11) NOT NULL AUTO_INCREMENT,
  `id_orden` INT(11) NOT NULL,
  `fecha_pago` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `monto` DECIMAL(10,2) NOT NULL,
  `metodo_pago` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_pago`),
  KEY `INDEX` (`id_orden`),
  CONSTRAINT `FK_pagos_ordenes` FOREIGN KEY (`id_orden`) REFERENCES `ordenes_trabajo` (`id_orden`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- VOLCADO DE DATOS ORIGINALES
-- ==========================================

INSERT INTO `clientes` (`id_cliente`, `nombres`, `apellidos`, `telefono`, `correo`) VALUES
(2, 'JULIO', 'SANCHEZ', '55436789', 'sanches222@gmail.com');

INSERT INTO `mecanicos` (`id_mecanico`, `nombre`, `apellido`, `telefono`, `especialidad`) VALUES
(2, 'Diego', 'Quispe', '965432125', 'Mecánica automotriz');

INSERT INTO `vehiculos` (`id_vehiculos`, `id_cliente`, `placa`, `marca`, `modelo`, `año`) VALUES
(1, 2, 'S3X-666', 'Toyota', 'Camioneta', 1900);

INSERT INTO `servicios` (`id_servicio`, `nombre`, `descripcion`, `precio`) VALUES
(2, 'Cambio de motor', 'el motor esta viejo y oxidado', 80.00);

INSERT INTO `repuestos` (`id_repuestos`, `nombre`, `precio`, `stock`) VALUES
(1, 'MOTOR CAMRY 2.5 2.7 2009-2017', 540.24, 389);

INSERT INTO `ordenes_trabajo` (`id_orden`, `id_vehiculos`, `id_mecanico`, `fecha`, `estado`, `descripcion`, `total`) VALUES
(1, 1, 2, '2026-11-12 09:53:00', 'En proceso', 'estamos quitandole el motor', 620.24);

INSERT INTO `detalle_servicios` (`id_detalle_servicio`, `id_orden`, `id_servicio`, `precio_aplicado`) VALUES
(1, 1, 2, 80.00);

INSERT INTO `detalle_repuestos` (`id_detalle_repuesto`, `id_orden`, `id_repuestos`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 1, 1, 540.24);

INSERT INTO `pagos` (`id_pago`, `id_orden`, `fecha_pago`, `monto`, `metodo_pago`) VALUES
(1, 1, '2026-12-22 22:44:00', 470.98, 'Transferencia');

COMMIT;