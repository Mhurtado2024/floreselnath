-- Script para insertar imágenes de ejemplo en todas las secciones del carrusel
-- Ejecutar: mysql -u root -e "USE floreselnath; SOURCE C:/xampp/htdocs/FloresElnath/insertar_imagenes_carrusel.sql;"

-- Limpiar datos existentes (opcional - comentar si quieres mantener las imágenes actuales)
-- DELETE FROM carrusel;

-- Imágenes para la página principal (index) - Ya existen 3, agregamos más variedad
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `orden`, `activo`, `enlace`) VALUES
('index', 'Bienvenido a Terapias Elnath', 'Descubre nuestras terapias complementarias', 'img/carousel/slide1.jpg', 1, 1, 'terapias.php'),
('index', 'Productos Naturales', 'Encuentra productos para tu bienestar', 'img/carousel/slide2.jpg', 2, 1, 'tienda.php'),
('index', 'Talleres y Cursos', 'Aprende con nosotros', 'img/carousel/slide3.jpg', 3, 1, 'talleres.php');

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

-- Verificar inserción
SELECT seccion, COUNT(*) as cantidad FROM carrusel GROUP BY seccion;
