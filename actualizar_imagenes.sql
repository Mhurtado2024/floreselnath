-- Actualizar rutas de imágenes de productos
--USE floreselnath;

UPDATE productos SET imagen = 'img/productos/flores-bach-general.png' WHERE id = 1;
UPDATE productos SET imagen = 'img/productos/flores-bach-astrologico.jpg' WHERE id = 2;
UPDATE productos SET imagen = 'img/productos/crema-corporal.png' WHERE id = 3;
UPDATE productos SET imagen = 'img/productos/crema-facial.png' WHERE id = 4;

-- Verificar cambios
SELECT id, nombre, imagen FROM productos;
