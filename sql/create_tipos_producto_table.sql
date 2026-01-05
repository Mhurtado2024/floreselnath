-- ============================================
-- Tabla: tipos_producto
-- Descripción: Clasificación de productos (Flores de Bach, Cremas, etc.)
-- ============================================

CREATE TABLE IF NOT EXISTS `tipos_producto` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `orden` INT(11) NOT NULL DEFAULT 0,
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `activo` (`activo`),
  KEY `orden` (`orden`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar tipos de producto iniciales
INSERT INTO `tipos_producto` (`nombre`, `descripcion`, `slug`, `orden`, `activo`) VALUES
('Flores de Bach', 'Esencias florales para el equilibrio emocional y bienestar', 'flores-de-bach', 1, 1),
('Cremas', 'Cremas y productos para el cuidado de la piel', 'cremas', 2, 1);

-- ============================================
-- Modificar tabla productos para agregar tipo
-- ============================================

-- Agregar columna tipo_producto_id a la tabla productos
ALTER TABLE `productos`
ADD COLUMN `tipo_producto_id` INT(11) DEFAULT NULL AFTER `id`,
ADD INDEX `idx_tipo_producto` (`tipo_producto_id`),
ADD CONSTRAINT `fk_productos_tipo`
  FOREIGN KEY (`tipo_producto_id`)
  REFERENCES `tipos_producto`(`id`)
  ON DELETE SET NULL
  ON UPDATE CASCADE;

-- Actualizar productos existentes según su nombre
-- Asignar tipo "Flores de Bach" a productos que contengan "Bach" o "Flores" en el nombre
UPDATE `productos`
SET `tipo_producto_id` = (SELECT id FROM tipos_producto WHERE slug = 'flores-de-bach' LIMIT 1)
WHERE LOWER(nombre) LIKE '%bach%' OR LOWER(nombre) LIKE '%flores%' OR LOWER(nombre) LIKE '%flower%';

-- Asignar tipo "Cremas" a productos que contengan "Crema" en el nombre
UPDATE `productos`
SET `tipo_producto_id` = (SELECT id FROM tipos_producto WHERE slug = 'cremas' LIMIT 1)
WHERE LOWER(nombre) LIKE '%crema%';

-- ============================================
-- Verificación de datos
-- ============================================

-- Ver todos los tipos de producto
SELECT * FROM tipos_producto ORDER BY orden;

-- Ver productos con sus tipos
SELECT
  p.id,
  p.nombre,
  tp.nombre as tipo_producto,
  p.precio,
  p.stock,
  p.activo
FROM productos p
LEFT JOIN tipos_producto tp ON p.tipo_producto_id = tp.id
ORDER BY tp.orden, p.nombre;
