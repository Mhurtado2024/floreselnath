-- Tabla para configurar qué secciones tienen el carrusel habilitado
CREATE TABLE IF NOT EXISTS `carrusel_secciones_config` (
  `id` int NOT NULL AUTO_INCREMENT,
  `seccion` varchar(100) NOT NULL UNIQUE,
  `nombre_display` varchar(255) NOT NULL,
  `habilitado` tinyint(1) DEFAULT 1,
  `fecha_modificacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_seccion` (`seccion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar configuración por defecto para todas las secciones
INSERT INTO `carrusel_secciones_config` (`seccion`, `nombre_display`, `habilitado`) VALUES
('index', 'Página Principal', 1),
('tienda', 'Tienda', 1),
('terapias', 'Terapias', 1),
('talleres', 'Talleres', 1),
('detalle_flores', 'Flores de Bach', 1),
('detalle_geometria', 'Geometría Sagrada', 1),
('detalle_reiki', 'Reiki', 1),
('detalle_cruzankh', 'Cruz de Ankh', 1),
('detalle_bio', 'Biomagnetismo', 1),
('detalle_tameana', 'Tameana', 1)
ON DUPLICATE KEY UPDATE nombre_display = VALUES(nombre_display);

-- Verificar
SELECT * FROM carrusel_secciones_config ORDER BY seccion;
