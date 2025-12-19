-- ============================================================
-- Script para corregir CHARSET e índices en producción
-- Ejecutar en phpMyAdmin sobre skycloud_floreselnath
-- ============================================================

USE skycloud_floreselnath;

-- 1. Modificar la tabla productos para usar utf8mb4_unicode_ci consistente
ALTER TABLE productos CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Agregar índices faltantes a la tabla productos
ALTER TABLE productos
ADD INDEX idx_categoria (categoria),
ADD INDEX idx_activo (activo);

-- 3. Verificar la configuración
SELECT
    TABLE_NAME,
    TABLE_COLLATION,
    ENGINE
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'skycloud_floreselnath';

-- 4. Verificar que los productos están correctos
SELECT id, nombre, categoria, activo FROM productos;

-- ============================================================
-- Resultado esperado: Todas las tablas con utf8mb4_unicode_ci
-- ============================================================
