-- Script para Configurar Mercado Pago en Flores Elnath
-- Ejecutar en phpMyAdmin o consola MySQL

-- ============================================
-- PASO 1: Eliminar configuraciones anteriores
-- ============================================
DELETE FROM configuracion WHERE clave LIKE 'mercadopago%';

-- ============================================
-- PASO 2: Insertar configuraciones de Mercado Pago
-- ============================================

-- IMPORTANTE: Reemplaza los valores TU_PUBLIC_KEY_AQUI y TU_ACCESS_TOKEN_AQUI
-- con tus credenciales reales de Mercado Pago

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

-- ============================================
-- INSTRUCCIONES PARA OBTENER CREDENCIALES
-- ============================================

-- 1. Ve a: https://www.mercadopago.cl/developers/panel
-- 2. Inicia sesión con tu cuenta de Mercado Pago
-- 3. Crea una aplicación (si no tienes una)
-- 4. Ve a la sección "Credenciales"
-- 5. Selecciona "Credenciales de producción"
-- 6. Copia:
--    - Public Key (empieza con APP_USR-...)
--    - Access Token (empieza con APP_USR-...)
-- 7. Reemplaza los valores en este archivo
-- 8. Ejecuta este script en phpMyAdmin

-- ============================================
-- EJEMPLO DE CREDENCIALES (NO USAR ESTOS)
-- ============================================

-- Public Key ejemplo: APP_USR-12345678-abcd-1234-abcd-123456789012
-- Access Token ejemplo: APP_USR-1234567890123456-012345-abcdef1234567890abcdef1234567890-123456789

-- ============================================
-- NOTAS IMPORTANTES
-- ============================================

-- • Usa CREDENCIALES DE PRODUCCIÓN, no de prueba
-- • Mantén el Access Token en SECRETO
-- • Nunca compartas tus credenciales en repositorios públicos
-- • Si crees que tus credenciales fueron comprometidas, regénéralas desde el panel de Mercado Pago
