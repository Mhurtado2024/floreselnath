-- ============================================
-- Crear tabla de videos informativos
-- Flores Elnath
-- ============================================

-- Configurar charset para esta sesión
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Eliminar tabla si existe para recrearla con la configuración correcta
DROP TABLE IF EXISTS `videos`;

CREATE TABLE `videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'General',
  `orden` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `idx_activo` (`activo`),
  KEY `idx_categoria` (`categoria`),
  KEY `idx_orden` (`orden`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Notas:
-- - titulo: Título del video
-- - descripcion: Descripción corta del contenido
-- - video_url: URL de YouTube, Vimeo, etc.
-- - categoria: Para organizar los videos (Ej: Flores de Bach, Terapias, Testimonios)
-- - orden: Para ordenar los videos en la visualización
-- - activo: 0 = oculto, 1 = visible
-- ============================================
