-- Script para insertar las imágenes del carrusel del index
-- Usando las imágenes originales del carrusel de terapias

USE skycloud_floreselnath;

-- Primero eliminamos las imágenes de ejemplo que no existen
DELETE FROM carrusel WHERE seccion = 'index';

-- Insertar las 6 imágenes del carrusel original de terapias
INSERT INTO `carrusel` (`seccion`, `titulo`, `descripcion`, `imagen`, `enlace`, `orden`, `activo`) VALUES
('index', 'FLORES DE BACH', 'Esencias florales que tratan todo tipo de estados emocionales', 'img/carrusel/flores de bach.png', 'detalle_flores.php', 1, 1),
('index', 'GEOMETRÍA SAGRADA', 'Patrones de armonía y equilibrio universal', 'img/carrusel/geometria sagrada.png', 'detalle_geometria.php', 2, 1),
('index', 'REIKI', 'Terapia energética japonesa para el bienestar integral', 'img/carrusel/reiki.png', 'detalle_reiki.php', 3, 1),
('index', 'CRUZ DE ANKH', 'Símbolo ancestral de vida y energía', 'img/carrusel/cruz de ankh.png', 'detalle_cruzankh.php', 4, 1),
('index', 'BIOMAGNETISMO', 'Equilibrio del pH mediante pares biomagnéticos', 'img/carrusel/biomagnetismo.png', 'detalle_bio.php', 5, 1),
('index', 'TAMEANA', 'Geometría sagrada aplicada a la sanación', 'img/carrusel/tameana.png', 'detalle_tameana.php', 6, 1);

-- Verificar inserción
SELECT 'Carrusel del index actualizado con las 6 terapias' as resultado;
SELECT id, titulo, imagen, orden, activo FROM carrusel WHERE seccion = 'index' ORDER BY orden;
