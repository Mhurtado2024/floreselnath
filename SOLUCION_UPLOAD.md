# Solución Definitiva para el Problema de Upload

## El Problema

El servidor rechaza uploads de archivos con error **UPLOAD_ERR_NO_TMP_DIR (error 6)** porque `upload_tmp_dir` no está configurado y PHP-FPM no permite configurarlo desde `.htaccess`.

## La Solución: Usar /tmp del Sistema

En lugar de intentar crear directorios personalizados, vamos a usar `/tmp` que **siempre existe** en servidores Linux y tiene permisos de escritura.

## Pasos en el Servidor

### Opción 1: Usando cPanel File Manager (MÁS FÁCIL)

1. **Abre cPanel → Administrador de Archivos**

2. **Navega a:** `/home/skycloud/terapiascomplementariaselnath.cl/`

3. **Busca el archivo `.user.ini.production`** (lo acabas de subir con git)

4. **Haz clic derecho → Copiar**
   - Nombre del archivo copiado: `.user.ini`
   - Ubicación: misma carpeta

5. **Edita el archivo `.user.ini`** recién creado y verifica que tenga:
   ```ini
   upload_tmp_dir = "/tmp"
   sys_temp_dir = "/tmp"
   ```

6. **Espera 2-3 minutos**

7. **Prueba:** `https://terapiascomplementariaselnath.cl/verificar_config.php`

### Opción 2: Usando MultiPHP INI Editor (ALTERNATIVA)

1. **Ve a cPanel → Software → MultiPHP INI Editor**

2. **Selecciona:** `terapiascomplementariaselnath.cl`

3. **Haz clic en la pestaña "Modo editor"**

4. **Busca las líneas que dicen:**
   ```ini
   upload_tmp_dir = "/home/skycloud/terapiascomplementariaselnath.cl/tmp"
   sys_temp_dir = "/home/skycloud/terapiascomplementariaselnath.cl/tmp"
   ```

5. **Cámbialas a:**
   ```ini
   upload_tmp_dir = "/tmp"
   sys_temp_dir = "/tmp"
   ```

6. **Haz clic en "Guardar"**

7. **Espera 2-3 minutos**

8. **Prueba:** `https://terapiascomplementariaselnath.cl/verificar_config.php`

## Verificación

Después de configurar, el diagnóstico debería mostrar:

✅ `upload_tmp_dir: /tmp`
✅ `sys_temp_dir: /tmp`
✅ `file_uploads: 1`

## Pruebas Finales

### 1. Test Simple
```
https://terapiascomplementariaselnath.cl/test_upload_simple.php
```
- Sube una imagen
- Debería guardarla en la base de datos y mostrarla

### 2. Panel de Administración
```
https://terapiascomplementariaselnath.cl/admin/tienda.php
```
- Agrega o edita un producto
- Sube una imagen
- Debería funcionar sin errores

## Por Qué Esta Solución Funciona

- **`/tmp` siempre existe** en servidores Linux
- **Tiene permisos 1777** (escribible por todos)
- **No requiere crear directorios personalizados**
- **Es el directorio estándar** para archivos temporales

## Si Aún No Funciona

Si después de 5 minutos sigue sin funcionar:

1. Verifica que el archivo `.user.ini` existe en:
   ```
   /home/skycloud/terapiascomplementariaselnath.cl/.user.ini
   ```

2. Verifica su contenido con el editor de archivos

3. Contacta al soporte de tu hosting y pregunta:
   - "¿Por qué no se aplica el archivo .user.ini de mi dominio?"
   - "¿Necesito reiniciar PHP-FPM manualmente?"

4. Como último recurso, pide al soporte que configure:
   ```
   upload_tmp_dir = /tmp
   ```
   A nivel de servidor o cuenta.

## Archivos Modificados

- ✅ `api/productos_admin.php` - Busca automáticamente `/tmp` como fallback
- ✅ `.user.ini.production` - Plantilla con configuración correcta para producción
- ✅ `.gitignore` - Excluye `.user.ini` y `php.ini` del repositorio
- ✅ `.htaccess` - Configuración de respaldo (no funciona con PHP-FPM pero no hace daño)

## Importante

- **NO copies manualmente** archivos desde tu computadora al servidor
- **USA git**: commit → push → pull en servidor
- El archivo `.user.ini` debe crearse **manualmente** en el servidor (copiando `.user.ini.production`)
