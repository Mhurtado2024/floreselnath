-- Tabla para gestionar las imágenes del carrusel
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

-- Insertar algunas imágenes de ejemplo para el carrusel principal (index)
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('index', 'Bienvenido a Terapias Elnath', 'Descubre nuestras terapias complementarias', 'img/carousel/slide1.jpg', 1, 1, 'terapias.php'),
('index', 'Productos Naturales', 'Encuentra productos para tu bienestar', 'img/carousel/slide2.jpg', 2, 1, 'tienda.php'),
('index', 'Talleres y Cursos', 'Aprende con nosotros', 'img/carousel/slide3.jpg', 3, 1, 'talleres.php');
