-- ============================================================
-- Script para limpiar y actualizar productos en producción
-- Ejecutar este script en phpMyAdmin para corregir los productos duplicados
-- ============================================================

USE skycloud_floreselnath;

-- PASO 1: Eliminar todos los productos existentes para empezar limpio
DELETE FROM productos;

-- PASO 2: Reiniciar el auto_increment
ALTER TABLE productos AUTO_INCREMENT = 1;

-- PASO 3: Insertar los 4 productos correctos sin duplicados
INSERT INTO productos (nombre, descripcion, imagen, categoria, precio_1, precio_2, precio_3, cantidad_1, cantidad_2, cantidad_3, stock, activo) VALUES
(
    'Flores de Bach Uso General',
    'Flores de Bach para uso general. Formulación personalizada según tus necesidades emocionales.',
    'img/productos/flores-bach-general.jpg',
    'Flores de Bach',
    10000,
    15000,
    20000,
    1,
    2,
    3,
    100,
    1
),
(
    'Flores de Bach Según Sello Astrológico',
    'Flores de Bach específicamente seleccionadas según tu sello astrológico para trabajar aspectos personales profundos.',
    'img/productos/flores-bach-astrologico.jpg',
    'Flores de Bach',
    10000,
    15000,
    20000,
    1,
    2,
    3,
    100,
    1
),
(
    'Crema Corporal 100ml Base de Flores',
    'Crema corporal de 100ml elaborada con base de flores de Bach. Hidratación profunda con beneficios emocionales.',
    'img/productos/crema-corporal.jpg',
    'Cremas',
    10000,
    15000,
    20000,
    1,
    2,
    3,
    100,
    1
),
(
    'Crema Facial 50ml Base de Flores',
    'Crema facial de 50ml con base de flores de Bach. Cuidado facial natural con propiedades energéticas.',
    'img/productos/crema-facial.jpg',
    'Cremas',
    10000,
    15000,
    20000,
    1,
    2,
    3,
    100,
    1
);

-- PASO 4: Verificar que los productos se insertaron correctamente
SELECT * FROM productos;

-- ============================================================
-- RESULTADO ESPERADO: 4 productos con IDs 1, 2, 3, 4
-- ============================================================
