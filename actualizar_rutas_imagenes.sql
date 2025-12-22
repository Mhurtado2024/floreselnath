-- ============================================================
-- Script para actualizar las rutas de imágenes de productos
-- Ejecutar en phpMyAdmin en la base de datos de producción
-- ============================================================

USE skycloud_floreselnath;

-- Actualizar rutas de imágenes para que coincidan con los archivos reales
UPDATE productos SET imagen = 'img/productos/flores-bach-astrologico.png' WHERE nombre = 'Flores de Bach Según Sello Astrológico';
UPDATE productos SET imagen = 'img/productos/crema-corporal.png' WHERE nombre = 'Crema Corporal 100ml Base de Flores';
UPDATE productos SET imagen = 'img/productos/crema-facial.png' WHERE nombre = 'Crema Facial 50ml Base de Flores';

-- Verificar que los cambios se aplicaron correctamente
SELECT id, nombre, imagen FROM productos;

-- ============================================================
-- RESULTADO ESPERADO:
-- 1 | Flores de Bach Uso General | img/productos/flores-bach-general.jpg
-- 2 | Flores de Bach Según Sello Astrológico | img/productos/flores-bach-astrologico.png
-- 3 | Crema Corporal 100ml Base de Flores | img/productos/crema-corporal.png
-- 4 | Crema Facial 50ml Base de Flores | img/productos/crema-facial.png
-- ============================================================
