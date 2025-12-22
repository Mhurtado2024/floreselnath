-- ============================================
-- SCRIPT COMPLETO DE CONFIGURACIÓN
-- Flores Elnath - Mercado Pago
-- ============================================
-- Este script configura todo lo necesario para Mercado Pago
-- Ejecutar en producción en phpMyAdmin

-- ============================================
-- PASO 1: Crear tabla configuracion si no existe
-- ============================================

CREATE TABLE IF NOT EXISTS `configuracion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- PASO 2: Agregar columna metodo_pago a pedidos si no existe
-- ============================================

-- Verificar si la columna existe
SET @exist = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
              WHERE TABLE_NAME = 'pedidos'
              AND COLUMN_NAME = 'metodo_pago'
              AND TABLE_SCHEMA = DATABASE());

-- Agregar columna solo si no existe
SET @query = IF(@exist = 0,
    'ALTER TABLE pedidos ADD COLUMN metodo_pago VARCHAR(50) DEFAULT ''mercadopago'' AFTER estado',
    'SELECT "La columna metodo_pago ya existe" AS mensaje'
);

PREPARE stmt FROM @query;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Actualizar pedidos existentes para que tengan un método de pago por defecto
UPDATE pedidos SET metodo_pago = 'mercadopago' WHERE metodo_pago IS NULL OR metodo_pago = '';

-- ============================================
-- PASO 3: Eliminar configuraciones anteriores de Mercado Pago
-- ============================================

DELETE FROM configuracion WHERE clave LIKE 'mercadopago%';

-- ============================================
-- PASO 4: Insertar credenciales de Mercado Pago
-- ============================================

INSERT INTO configuracion (clave, valor, descripcion) VALUES
(
    'mercadopago_public_key',
    'APP_USR-0585da78-9b08-4c99-98d7-0fc746e59565',
    'Public Key de Mercado Pago (para frontend)'
),
(
    'mercadopago_access_token',
    'APP_USR-3274962976121911-121922-a9842cacd3bdb41e662cfeabe5391d4e-159046186',
    'Access Token de Mercado Pago (para backend)'
),
(
    'mercadopago_activo',
    '1',
    'Mercado Pago activo (1) o inactivo (0)'
);

-- ============================================
-- VERIFICACIÓN
-- ============================================

-- Ver las configuraciones insertadas
SELECT * FROM configuracion WHERE clave LIKE 'mercadopago%';

-- Ver estructura de tabla pedidos
SHOW COLUMNS FROM pedidos LIKE 'metodo_pago';

-- ============================================
-- RESULTADO ESPERADO
-- ============================================
-- Deberías ver:
-- 1. 3 filas en configuracion con las credenciales de Mercado Pago
-- 2. La columna metodo_pago en la tabla pedidos
-- ============================================
