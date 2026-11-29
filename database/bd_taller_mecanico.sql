CREATE DATABASE IF NOT EXISTS `bd_taller_mecanico` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bd_taller_mecanico`;

-- 1. Tabla Clientes
CREATE TABLE `clientes` (
  `id_cliente` INT(11) NOT NULL AUTO_INCREMENT,
  `nombres` VARCHAR(100) NOT NULL,
  `apellidos` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(15) DEFAULT NULL,
  `correo` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_cliente`),
  UNIQUE KEY `uk_cliente_correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla Mecánicos
CREATE TABLE `mecanicos` (
  `id_mecanico` INT(11) NOT NULL AUTO_INCREMENT,
  `nombres` VARCHAR(100) NOT NULL,
  `apellidos` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(15) DEFAULT NULL,
  `especialidad` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_mecanico`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla Vehículos (Corregido: id_vehiculo en singular y columna 'anio')
CREATE TABLE `vehiculos` (
  `id_vehiculo` INT(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` INT(11) NOT NULL,
  `placa` VARCHAR(10) NOT NULL,
  `marca` VARCHAR(50) NOT NULL,
  `modelo` VARCHAR(60) NOT NULL,
  `anio` INT(4) DEFAULT NULL,
  PRIMARY KEY (`id_vehiculo`),
  UNIQUE KEY `uk_vehiculo_placa` (`placa`),
  KEY `idx_vehiculo_cliente` (`id_cliente`),
  CONSTRAINT `fk_vehiculos_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabla Órdenes de Trabajo (Conectada con vehículo y mecánico responsable)
CREATE TABLE `ordenes_trabajo` (
  `id_orden` INT(11) NOT NULL AUTO_INCREMENT,
  `id_vehiculo` INT(11) NOT NULL,
  `id_mecanico` INT(11) NOT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` ENUM('Pendiente', 'En proceso', 'Finalizado', 'Entregado', 'Cancelado') NOT NULL DEFAULT 'Pendiente',
  `descripcion` VARCHAR(250) DEFAULT NULL,
  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_orden`),
  KEY `idx_orden_vehiculo` (`id_vehiculo`),
  KEY `idx_orden_mecanico` (`id_mecanico`),
  CONSTRAINT `fk_ordenes_vehiculos` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculos` (`id_vehiculo`) ON UPDATE CASCADE,
  CONSTRAINT `fk_ordenes_mecanicos` FOREIGN KEY (`id_mecanico`) REFERENCES `mecanicos` (`id_mecanico`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabla Catálogo de Servicios
CREATE TABLE `servicios` (
  `id_servicio` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `descripcion` VARCHAR(250) DEFAULT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_servicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabla Catálogo de Repuestos (Corregido: id_repuesto en singular)
CREATE TABLE `repuestos` (
  `id_repuesto` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  `stock` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_repuesto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. NUEVA: Detalle de Servicios por Orden (Relación N:M)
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

-- 8. NUEVA: Detalle de Repuestos por Orden (Relación N:M)
CREATE TABLE `detalle_repuestos` (
  `id_detalle_repuesto` INT(11) NOT NULL AUTO_INCREMENT,
  `id_orden` INT(11) NOT NULL,
  `id_repuesto` INT(11) NOT NULL,
  `cantidad` INT(11) NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle_repuesto`),
  KEY `idx_det_rep_orden` (`id_orden`),
  KEY `idx_det_rep_repuesto` (`id_repuesto`),
  CONSTRAINT `fk_det_rep_orden` FOREIGN KEY (`id_orden`) REFERENCES `ordenes_trabajo` (`id_orden`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_det_rep_repuesto` FOREIGN KEY (`id_repuesto`) REFERENCES `repuestos` (`id_repuesto`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabla Pagos
CREATE TABLE `pagos` (
  `id_pago` INT(11) NOT NULL AUTO_INCREMENT,
  `id_orden` INT(11) NOT NULL,
  `fecha_pago` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `monto` DECIMAL(10,2) NOT NULL,
  `metodo_pago` ENUM('Efectivo', 'Transferencia', 'Tarjeta', 'Yape/Plin') NOT NULL,
  PRIMARY KEY (`id_pago`),
  KEY `idx_pago_orden` (`id_orden`),
  CONSTRAINT `fk_pagos_ordenes` FOREIGN KEY (`id_orden`) REFERENCES `ordenes_trabajo` (`id_orden`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;