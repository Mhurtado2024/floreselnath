# Instrucciones para Configurar upload_tmp_dir en cPanel

## Problema
El servidor usa **PHP-FPM** que NO lee las directivas `php_value` del archivo `.htaccess`. Por eso `upload_tmp_dir` aparece como "(no configurado)" aunque esté en el `.htaccess`.

## Solución: Usar MultiPHP INI Editor

### Paso 1: Acceder al MultiPHP INI Editor
1. Inicia sesión en **cPanel**
2. Ve a **Software > MultiPHP INI Editor**
3. Selecciona tu dominio: **terapiascomplementariaselnath.cl**

### Paso 2: Cambiar al "Modo editor"
1. En la parte superior verás dos pestañas: "Modo básico" y "Modo editor"
2. Haz clic en **"Modo editor"**

### Paso 3: Agregar las configuraciones
En el editor de texto, **al final del archivo**, agrega estas líneas:

```ini
; Configuración para uploads
file_uploads = On
upload_max_filesize = 8M
post_max_size = 10M
max_execution_time = 300
max_input_time = 300
memory_limit = 128M
upload_tmp_dir = "/home/skycloud/terapiascomplementariaselnath.cl/tmp"
sys_temp_dir = "/home/skycloud/terapiascomplementariaselnath.cl/tmp"
```

### Paso 4: Guardar
1. Haz clic en el botón azul **"Guardar"** (abajo a la derecha)
2. Espera el mensaje de confirmación

### Paso 5: Verificar que existe el directorio tmp
1. Ve a **Administrador de Archivos**
2. Navega a `/home/skycloud/terapiascomplementariaselnath.cl/`
3. Verifica que existe la carpeta **tmp**
4. Si no existe, créala:
   - Haz clic en **"+ Carpeta"**
   - Nombre: `tmp`
   - Permisos: **755**

### Paso 6: Esperar y Verificar
1. Espera **2-3 minutos** para que PHP-FPM recargue la configuración
2. Ve a: `https://terapiascomplementariaselnath.cl/verificar_config.php`
3. Deberías ver:
   - ✅ `upload_tmp_dir: /home/skycloud/terapiascomplementariaselnath.cl/tmp`
   - ✅ `sys_temp_dir: /home/skycloud/terapiascomplementariaselnath.cl/tmp`

### Paso 7: Probar el upload
Una vez que el diagnóstico muestre todo correcto, prueba el upload de imágenes:
1. Ve a: `https://terapiascomplementariaselnath.cl/test_upload_simple.php`
2. Selecciona una imagen
3. Haz clic en "Subir Imagen"
4. Debería funcionar correctamente

### Paso 8: Probar en el panel de administración
Si el test funciona, prueba en el panel real:
1. Ve a: `https://terapiascomplementariaselnath.cl/admin/tienda.php`
2. Agrega o edita un producto
3. Sube una imagen
4. Debería funcionar sin errores

## Notas Importantes

- **NO copies archivos manualmente** desde tu computadora local al servidor
- **SIEMPRE usa git**: commit → push → pull en el servidor
- Los archivos `.user.ini` y `php.ini` están en `.gitignore` y NO deben estar en el servidor
- La configuración de `upload_tmp_dir` SOLO funciona desde el MultiPHP INI Editor en servidores con PHP-FPM

## Si sigue sin funcionar

Si después de 5 minutos sigue mostrando "(no configurado)":

1. Contacta al soporte de tu hosting (SkyCloud)
2. Pídeles que verifiquen por qué PHP-FPM no está leyendo el php.ini del dominio
3. Muéstrales este error: "upload_tmp_dir no se configura desde MultiPHP INI Editor"

## Alternativa: Usar el directorio temporal del sistema

Si definitivamente no se puede configurar `upload_tmp_dir`, podemos modificar el código PHP para usar el directorio temporal del sistema (`sys_get_temp_dir()`), pero primero intenta la solución del MultiPHP INI Editor.
