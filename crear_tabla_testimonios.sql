-- ============================================
-- Crear tabla de testimonios
-- Flores Elnath
-- ============================================

-- Configurar charset para esta sesión
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Eliminar tabla si existe para recrearla con la configuración correcta
DROP TABLE IF EXISTS `testimonios`;

CREATE TABLE `testimonios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `testimonio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_testimonio` enum('texto','video','texto_video') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'texto',
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `aprobado` tinyint(1) NOT NULL DEFAULT '0',
  `ip_address` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aprobado` (`aprobado`),
  KEY `idx_fecha` (`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Notas:
-- - aprobado: 0 = pendiente, 1 = aprobado (moderación)
-- - ip_address: para prevenir spam
-- ============================================
