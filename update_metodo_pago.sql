-- Script para agregar columna metodo_pago si no existe
-- Ejecutar en phpMyAdmin o consola MySQL

-- Verificar si la columna existe antes de agregarla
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
