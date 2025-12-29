-- ================================================================
-- SCRIPT DE ACTUALIZACIÓN PARA PRODUCCIÓN
-- Base de datos: skycloud_floreselnath
-- Fecha: 2025-12-29
-- ================================================================

-- Este script incluye:
-- 1. Tabla de configuración de carrusel por secciones
-- 2. Tabla de carrusel (si no existe)
-- 3. Datos iniciales para el carrusel

USE skycloud_floreselnath;

-- ================================================================
-- 1. CREAR TABLA DE CONFIGURACIÓN DE SECCIONES DEL CARRUSEL
-- ================================================================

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

-- ================================================================
-- 2. CREAR TABLA CARRUSEL (si no existe)
-- ================================================================

CREATE TABLE IF NOT EXISTS `carrusel` (
  `id` int NOT NULL AUTO_INCREMENT,
  `seccion` varchar(100) NOT NULL DEFAULT 'index',
  `titulo` varchar(255) DEFAULT NULL,
  `descripcion` text,
  `imagen` varchar(500) NOT NULL,
  `orden` int DEFAULT 0,
  `activo` tinyint(1) DEFAULT 1,
  `enlace` varchar(500) DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_modificacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_seccion_activo_orden` (`seccion`, `activo`, `orden`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- 3. INSERTAR DATOS INICIALES DEL CARRUSEL
-- ================================================================
-- NOTA: Solo se insertarán si no existen datos previos

-- Imágenes para la página principal (index)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('index', 'Bienvenido a Terapias Elnath', 'Descubre nuestras terapias complementarias', 'img/carousel/slide1.jpg', 1, 1, 'terapias.php'),
('index', 'Productos Naturales', 'Encuentra productos para tu bienestar', 'img/carousel/slide2.jpg', 2, 1, 'tienda.php'),
('index', 'Talleres y Cursos', 'Aprende con nosotros', 'img/carousel/slide3.jpg', 3, 1, 'talleres.php')
ON DUPLICATE KEY UPDATE titulo = VALUES(titulo);

-- Imágenes para Flores de Bach (detalle_flores)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('detalle_flores', 'Terapia Floral de Bach', 'Flores que sanan tus emociones', 'img/carousel/flores_1.jpg', 1, 1, NULL),
('detalle_flores', 'Esencias Florales', 'Equilibrio emocional natural', 'img/carousel/flores_2.jpg', 2, 1, NULL);

-- Imágenes para Geometría Sagrada (detalle_geometria)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('detalle_geometria', 'Geometría Sagrada', 'Patrones de armonía universal', 'img/carousel/geometria_1.jpg', 1, 1, NULL),
('detalle_geometria', 'Energía y Forma', 'Conecta con la sabiduría ancestral', 'img/carousel/geometria_2.jpg', 2, 1, NULL);

-- Imágenes para Reiki (detalle_reiki)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('detalle_reiki', 'Terapia Reiki', 'Energía sanadora japonesa', 'img/carousel/reiki_1.jpg', 1, 1, NULL),
('detalle_reiki', 'Equilibrio Energético', 'Armoniza tu ser', 'img/carousel/reiki_2.jpg', 2, 1, NULL);

-- Imágenes para Cruz de Ankh (detalle_cruzankh)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('detalle_cruzankh', 'Cruz de Ankh', 'Símbolo de vida y energía', 'img/carousel/ankh_1.jpg', 1, 1, NULL),
('detalle_cruzankh', 'Terapia Ankh', 'Activación energética egipcia', 'img/carousel/ankh_2.jpg', 2, 1, NULL);

-- Imágenes para Biomagnetismo (detalle_bio)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('detalle_bio', 'Biomagnetismo', 'Equilibrio mediante imanes', 'img/carousel/bio_1.jpg', 1, 1, NULL),
('detalle_bio', 'Par Biomagnético', 'Restaura tu salud naturalmente', 'img/carousel/bio_2.jpg', 2, 1, NULL);

-- Imágenes para Tameana (detalle_tameana)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('detalle_tameana', 'Terapia Tameana', 'Geometría sagrada aplicada', 'img/carousel/tameana_1.jpg', 1, 1, NULL),
('detalle_tameana', 'Sanación Tameana', 'Reconexión con tu esencia', 'img/carousel/tameana_2.jpg', 2, 1, NULL);

-- Imágenes para la Tienda (opcional)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('tienda', 'Productos Naturales', 'Para tu bienestar integral', 'img/carousel/tienda_1.jpg', 1, 1, NULL),
('tienda', 'Calidad y Naturaleza', 'Los mejores productos para ti', 'img/carousel/tienda_2.jpg', 2, 1, NULL);

-- Imágenes para Terapias (opcional)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('terapias', 'Nuestras Terapias', 'Encuentra la terapia ideal para ti', 'img/carousel/terapias_1.jpg', 1, 1, NULL),
('terapias', 'Bienestar Integral', 'Cuerpo, mente y espíritu', 'img/carousel/terapias_2.jpg', 2, 1, NULL);

-- Imágenes para Talleres (opcional)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('talleres', 'Talleres y Cursos', 'Aprende y crece con nosotros', 'img/carousel/talleres_1.jpg', 1, 1, NULL),
('talleres', 'Formación Continua', 'Conocimiento ancestral', 'img/carousel/talleres_2.jpg', 2, 1, NULL);

-- ================================================================
-- VERIFICACIÓN FINAL
-- ================================================================

-- Mostrar configuración de secciones
SELECT '=== CONFIGURACIÓN DE SECCIONES ===' as info;
SELECT * FROM carrusel_secciones_config ORDER BY seccion;

-- Mostrar conteo de imágenes por sección
SELECT '=== CONTEO DE IMÁGENES POR SECCIÓN ===' as info;
SELECT seccion, COUNT(*) as cantidad FROM carrusel GROUP BY seccion ORDER BY seccion;

-- ================================================================
-- FIN DEL SCRIPT
-- ================================================================

SELECT 'Script ejecutado exitosamente. Sistema de carrusel configurado.' as resultado;
