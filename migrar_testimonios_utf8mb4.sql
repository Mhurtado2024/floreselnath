-- ============================================
-- MIGRACIÓN SEGURA DE TESTIMONIOS
-- Conserva los datos existentes y actualiza a UTF8MB4
-- Flores Elnath
-- ============================================

-- Configurar charset para esta sesión
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- PASO 1: Crear tabla temporal con la nueva estructura
CREATE TABLE `testimonios_new` (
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

-- PASO 2: Copiar datos existentes a la nueva tabla
-- Nota: Los campos video_url y tipo_testimonio se crearán como NULL y 'texto' por defecto
INSERT INTO `testimonios_new` (id, nombre, testimonio, fecha, aprobado, ip_address)
SELECT id, nombre, testimonio, fecha, aprobado, ip_address
FROM `testimonios`;

-- PASO 3: Eliminar tabla antigua
DROP TABLE `testimonios`;

-- PASO 4: Renombrar tabla nueva a nombre original
ALTER TABLE `testimonios_new` RENAME TO `testimonios`;

-- ============================================
-- VERIFICACIÓN
-- ============================================

-- Ver todos los testimonios migrados
SELECT id, nombre, LEFT(testimonio, 50) as testimonio_preview, fecha, aprobado
FROM testimonios
ORDER BY fecha DESC;

-- Contar cuántos testimonios se migraron
SELECT COUNT(*) as total_testimonios FROM testimonios;

-- ============================================
-- RESULTADO ESPERADO
-- ============================================
-- ✅ Todos tus testimonios existentes conservados
-- ✅ Tabla actualizada a utf8mb4 (soporta emojis)
-- ✅ Nuevas columnas agregadas (video_url, tipo_testimonio)
-- ============================================
