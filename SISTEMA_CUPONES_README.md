# 🎁 Sistema de Cupones de Descuento - Terapias Elnath

## 📋 Resumen del Sistema

Sistema completo de cupones de bienvenida con las siguientes características:

### ✅ Funcionalidades Implementadas

1. **Cupón de Bienvenida (10% descuento)**
   - Se crea automáticamente al registrarse
   - Válido por 30 días
   - Aplicable en productos y terapias

2. **Email de Bienvenida**
   - Se envía automáticamente al registrarse
   - Incluye el código del cupón
   - Diseño profesional y atractivo

3. **Recordatorios Automáticos**
   - A los 15 días de crear el cupón
   - A los 7 días antes de expirar
   - A los 2 días antes de expirar

4. **Banner Promocional**
   - Visible solo para usuarios no registrados
   - Destaca el beneficio del 10% de descuento
   - Botón directo a registro

## 🗄️ Instalación de Base de Datos

### Paso 1: Crear tabla de cupones

Ejecuta este SQL en phpMyAdmin:

\`\`\`sql
CREATE TABLE IF NOT EXISTS \`cupones\` (
  \`id\` INT(11) NOT NULL AUTO_INCREMENT,
  \`codigo\` VARCHAR(20) NOT NULL,
  \`user_id\` INT(11) NOT NULL,
  \`tipo\` ENUM('registro', 'promocion', 'manual') NOT NULL DEFAULT 'registro',
  \`descuento_porcentaje\` DECIMAL(5,2) NOT NULL DEFAULT 10.00,
  \`fecha_creacion\` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  \`fecha_expiracion\` DATETIME NOT NULL,
  \`usado\` TINYINT(1) NOT NULL DEFAULT 0,
  \`fecha_uso\` DATETIME DEFAULT NULL,
  \`pedido_id\` INT(11) DEFAULT NULL,
  \`recordatorio_15_dias\` TINYINT(1) NOT NULL DEFAULT 0,
  \`recordatorio_7_dias\` TINYINT(1) NOT NULL DEFAULT 0,
  \`recordatorio_2_dias\` TINYINT(1) NOT NULL DEFAULT 0,
  \`activo\` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (\`id\`),
  UNIQUE KEY \`codigo\` (\`codigo\`),
  KEY \`idx_user_id\` (\`user_id\`),
  KEY \`idx_codigo_activo\` (\`codigo\`, \`activo\`),
  KEY \`idx_expiracion\` (\`fecha_expiracion\`),
  KEY \`idx_recordatorios\` (\`fecha_expiracion\`, \`usado\`, \`activo\`),
  FOREIGN KEY (\`user_id\`) REFERENCES \`usuarios\`(\`id\`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
\`\`\`

## 📂 Archivos Creados

### Backend (config/)
- \`config/cupones.php\` - Funciones de gestión de cupones
- \`config/email_cupones.php\` - Templates de emails para cupones

### Scripts CRON (cron/)
- \`cron/enviar_recordatorios_cupones.php\` - Script para enviar recordatorios
- \`cron/README_CRON.md\` - Instrucciones de configuración del cron

### SQL (sql/)
- \`sql/create_cupones_table.sql\` - Script de creación de tabla

### Frontend
- Banner promocional agregado en \`index.php\`

## 🔧 Configuración del CRON (Producción)

### En Linux/cPanel

\`\`\`bash
# Editar crontab
crontab -e

# Agregar esta línea (ejecuta diariamente a las 9 AM)
0 9 * * * /usr/bin/php /ruta/completa/FloresElnath/cron/enviar_recordatorios_cupones.php >> /ruta/completa/FloresElnath/logs/cron_cupones.log 2>&1
\`\`\`

### En Windows (Local)

1. Abrir **Programador de Tareas**
2. Crear tarea básica:
   - Nombre: "Recordatorios Cupones Elnath"
   - Desencadenador: Diariamente a las 9:00 AM
   - Acción: Iniciar programa
     - Programa: \`C:\\xampp\\php\\php.exe\`
     - Argumentos: \`C:\\xampp\\htdocs\\FloresElnath\\cron\\enviar_recordatorios_cupones.php\`

## 🧪 Pruebas

### 1. Probar creación de cupón

\`\`\`bash
# Registrar un nuevo usuario en:
http://localhost/floreselnath/registro

# Verificar que:
# ✓ Se crea el cupón en la BD
# ✓ Se envía el email de bienvenida
# ✓ El cupón tiene 30 días de vigencia
\`\`\`

### 2. Probar recordatorios (manual)

\`\`\`bash
# Ejecutar el script manualmente
cd C:\\xampp\\htdocs\\FloresElnath\\cron
php enviar_recordatorios_cupones.php
\`\`\`

### 3. Verificar emails

Revisar que los emails se envían a \`ventas@floreselnath.cl\`

## 📊 Consultas Útiles SQL

### Ver todos los cupones activos

\`\`\`sql
SELECT c.*, u.nombre, u.email
FROM cupones c
INNER JOIN usuarios u ON c.user_id = u.id
WHERE c.activo = 1
ORDER BY c.fecha_expiracion ASC;
\`\`\`

### Ver cupones próximos a expirar

\`\`\`sql
SELECT c.*, u.nombre, u.email,
       DATEDIFF(c.fecha_expiracion, NOW()) as dias_restantes
FROM cupones c
INNER JOIN usuarios u ON c.user_id = u.id
WHERE c.activo = 1
  AND c.usado = 0
  AND c.fecha_expiracion > NOW()
  AND DATEDIFF(c.fecha_expiracion, NOW()) <= 15
ORDER BY dias_restantes ASC;
\`\`\`

### Ver cupones usados

\`\`\`sql
SELECT c.*, u.nombre, u.email
FROM cupones c
INNER JOIN usuarios u ON c.user_id = u.id
WHERE c.usado = 1
ORDER BY c.fecha_uso DESC;
\`\`\`

## 🎨 Personalización

### Cambiar porcentaje de descuento

Editar en \`config/cupones.php\` línea 29:

\`\`\`php
descuento_porcentaje, 10.00, ?, 1)  // Cambiar 10.00 por el valor deseado
\`\`\`

### Cambiar vigencia del cupón

Editar en \`config/cupones.php\` línea 26:

\`\`\`php
$fecha_expiracion = date('Y-m-d H:i:s', strtotime('+30 days')); // Cambiar +30 days
\`\`\`

### Modificar días de recordatorio

Editar el script \`cron/enviar_recordatorios_cupones.php\` para agregar/quitar recordatorios.

## 🔐 Seguridad

- ✅ Los cupones están vinculados al usuario (no transferibles)
- ✅ Códigos únicos generados aleatoriamente
- ✅ Validación de expiración y uso
- ✅ Protección contra uso múltiple
- ✅ Relación CASCADE con tabla usuarios

## 📧 Emails Configurados

1. **Email de Bienvenida**
   - Asunto: "¡Bienvenido a Terapias Elnath! 🎁 Tu cupón de 10% te espera"
   - Incluye: Código del cupón, fecha de expiración, instrucciones de uso

2. **Recordatorio 15 días**
   - Asunto: "⏰ Tu cupón de 10% expira en 15 días - Terapias Elnath"
   - Tono: Informativo

3. **Recordatorio 7 días**
   - Asunto: "⏰ Tu cupón de 10% expira en 7 días - Terapias Elnath"
   - Tono: Urgente

4. **Recordatorio 2 días**
   - Asunto: "⏰ Tu cupón de 10% expira en 2 días - Terapias Elnath"
   - Tono: Muy urgente (última oportunidad)

## 🚀 Próximos Pasos (Opcional)

1. **Integrar cupones en checkout**
   - Agregar campo de cupón en el carrito
   - Validar y aplicar descuento
   - Marcar como usado al completar compra

2. **Panel de administración**
   - Ver todos los cupones
   - Crear cupones manuales
   - Estadísticas de uso

3. **Tipos adicionales de cupones**
   - Cupones por cumpleaños
   - Cupones por referidos
   - Cupones promocionales temporales

## 📞 Soporte

Para cualquier duda sobre el sistema de cupones, contactar al desarrollador.
