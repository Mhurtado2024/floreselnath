-- Tabla de cupones de descuento
CREATE TABLE IF NOT EXISTS `cupones` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(20) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `tipo` ENUM('registro', 'promocion', 'manual') NOT NULL DEFAULT 'registro',
  `descuento_porcentaje` DECIMAL(5,2) NOT NULL DEFAULT 10.00,
  `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_expiracion` DATETIME NOT NULL,
  `usado` TINYINT(1) NOT NULL DEFAULT 0,
  `fecha_uso` DATETIME DEFAULT NULL,
  `pedido_id` INT(11) DEFAULT NULL,
  `recordatorio_15_dias` TINYINT(1) NOT NULL DEFAULT 0,
  `recordatorio_7_dias` TINYINT(1) NOT NULL DEFAULT 0,
  `recordatorio_2_dias` TINYINT(1) NOT NULL DEFAULT 0,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_codigo_activo` (`codigo`, `activo`),
  KEY `idx_expiracion` (`fecha_expiracion`),
  FOREIGN KEY (`user_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) --ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Índice para búsqueda rápida de cupones a punto de expirar
CREATE INDEX `idx_recordatorios` ON `cupones`(`fecha_expiracion`, `usado`, `activo`);
