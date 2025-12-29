# Configuración de Variables de Entorno

## ✅ Sistema Implementado

El proyecto ahora usa variables de entorno para las credenciales de base de datos, mejorando la seguridad y facilitando el despliegue en diferentes ambientes.

## 📁 Archivos Involucrados

- **`.env`** - Archivo con las credenciales reales (NO SE SUBE A GIT)
- **`.env.example`** - Plantilla de ejemplo (SÍ se sube a Git)
- **`config/env.php`** - Cargador de variables de entorno
- **`config/database.php`** - Configuración de BD actualizada para usar .env
- **`.gitignore`** - Configurado para ignorar `.env`

## 🚀 Configuración Inicial

### Paso 1: Crear archivo .env

Si no existe, copia el archivo de ejemplo:

```bash
cp .env.example .env
```

### Paso 2: Editar credenciales

Abre el archivo `.env` y configura tus credenciales:

```env
# Configuración de Base de Datos
DB_HOST=s470.v2nets.com
DB_USER=tu_usuario
DB_PASS=tu_contraseña
DB_NAME=tu_base_de_datos
DB_CHARSET=utf8mb4
```

### Paso 3: Verificar

Ejecuta el script de prueba para verificar que todo funciona:

```bash
php test_env_connection.php
```

Deberías ver:
```
✓ Conexión exitosa a la base de datos!
✓ Total de usuarios admin: X
```

## 🔒 Seguridad

### ✅ Lo que SÍ debes hacer:

1. **Nunca subir `.env` a Git** - Ya está en `.gitignore`
2. **Usar contraseñas fuertes** en el archivo `.env`
3. **Establecer permisos restrictivos** en el servidor:
   ```bash
   chmod 600 .env
   ```
4. **Hacer backup del `.env`** de forma segura (encriptado)

### ❌ Lo que NO debes hacer:

1. **NO subir `.env` a Git/GitHub**
2. **NO compartir el `.env` por email/chat**
3. **NO dejar valores por defecto** de ejemplo en producción
4. **NO usar el mismo `.env`** para desarrollo y producción

## 🌍 Ambientes Diferentes

### Desarrollo Local:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=floreselnath
```

### Producción:

```env
DB_HOST=s470.v2nets.com
DB_USER=skycloud_admin
DB_PASS=contraseña_segura_aquí
DB_NAME=skycloud_floreselnath
```

## 🔧 Cómo Funciona

1. **`config/env.php`** carga el archivo `.env`
2. Lee cada línea con formato `KEY=VALUE`
3. Crea variables en `$_ENV`, `$_SERVER` y `putenv()`
4. **`config/database.php`** usa `DotEnv::get()` para obtener valores
5. Si no existe `.env`, usa valores por defecto

## 📝 Agregar Nuevas Variables

### En .env:
```env
# Nueva variable
APP_DEBUG=false
APP_ENV=production
MAIL_FROM=noreply@terapiaselnath.cl
```

### En tu código PHP:
```php
require_once 'config/env.php';
DotEnv::load(__DIR__ . '/..');

$debug = DotEnv::get('APP_DEBUG', 'false');
$env = DotEnv::get('APP_ENV', 'production');
$mailFrom = DotEnv::get('MAIL_FROM', 'noreply@example.com');
```

## 🚨 Troubleshooting

### Error: "El archivo .env no es legible"

Solución:
```bash
chmod 644 .env
```

### Error: "Variables no se cargan"

Verifica que:
1. El archivo `.env` existe en la raíz del proyecto
2. No hay espacios antes/después del `=`
3. Las comillas son correctas (evita comillas o usa simples/dobles)

### Error de conexión a BD

Ejecuta el test:
```bash
php test_env_connection.php
```

Verifica:
1. Credenciales correctas en `.env`
2. Servidor de BD accesible
3. Usuario tiene permisos

## 📚 Ejemplo Completo

**.env:**
```env
# Base de Datos
DB_HOST=s470.v2nets.com
DB_USER=skycloud_admin
DB_PASS=MiPassword123!
DB_NAME=skycloud_floreselnath
DB_CHARSET=utf8mb4

# Aplicación
APP_NAME=Terapias Elnath
APP_ENV=production
APP_DEBUG=false

# Email
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=info@terapiaselnath.cl
MAIL_PASSWORD=contraseña_email
MAIL_FROM=info@terapiaselnath.cl
```

**config/app.php:**
```php
<?php
require_once __DIR__ . '/env.php';
DotEnv::load(__DIR__ . '/..');

define('APP_NAME', DotEnv::get('APP_NAME', 'Mi Aplicación'));
define('APP_ENV', DotEnv::get('APP_ENV', 'production'));
define('APP_DEBUG', DotEnv::get('APP_DEBUG', 'false') === 'true');
?>
```

## ✅ Checklist de Seguridad

- [x] Archivo `.env` creado con credenciales reales
- [x] Archivo `.env` agregado a `.gitignore`
- [x] Archivo `.env.example` con valores de ejemplo (sin credenciales)
- [x] Permisos del archivo `.env` configurados (600 o 644)
- [x] Backup seguro del `.env` realizado
- [x] Variables de entorno funcionando correctamente
- [x] Conexión a BD exitosa

## 📞 Soporte

Si tienes problemas con la configuración de variables de entorno, verifica:
1. Sintaxis correcta en `.env`
2. Permisos de archivo
3. Ruta correcta al archivo
4. Ejecuta `test_env_connection.php` para diagnóstico

---

**Fecha de implementación**: 2025-12-29
**Versión**: 1.0
