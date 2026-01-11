# 🔧 Solución: Error al Cargar Imágenes de Productos

## 📋 Problema

Al intentar subir una imagen de producto en el panel de administración aparece el error:
```
"Error del servidor: no existe directorio temporal"
```

Este error ocurre porque el servidor no tiene configurado un directorio temporal para procesar las cargas de archivos.

## ✅ Solución Rápida (Recomendada)

### Paso 1: Ejecutar Script de Configuración

1. Abre tu navegador y ve a:
   ```
   https://terapiascomplementariaselnath.cl/setup_temp_dir.php
   ```

2. El script automáticamente:
   - Creará el directorio `tmp` en la raíz del sitio
   - Configurará los permisos correctos (777)
   - Verificará que todo funcione

### Paso 2: Verificar que Funciona

1. Intenta subir una imagen de producto nuevamente
2. Si funciona, ¡listo! Puedes eliminar el archivo `setup_temp_dir.php`

## 🔨 Solución Manual (Si la automática falla)

### Opción A: Desde cPanel / Administrador de Archivos

1. **Conectarte al administrador de archivos de tu hosting**

2. **Ir a la carpeta raíz** de FloresElnath (donde está el archivo `index.php`)

3. **Crear una carpeta llamada `tmp`**:
   - Clic derecho → Nueva carpeta
   - Nombre: `tmp`

4. **Cambiar permisos de la carpeta**:
   - Clic derecho en la carpeta `tmp` → Permisos
   - Establecer: **755** o **777**
   - ✅ Aplicar a subdirectorios

5. **Verificar el archivo `.user.ini`**:
   - Abrir el archivo `.user.ini` en la raíz
   - Verificar que tenga esta línea:
     ```ini
     upload_tmp_dir = "tmp"
     ```

### Opción B: Desde SSH (Para usuarios avanzados)

```bash
cd /ruta/a/tu/sitio/FloresElnath
mkdir tmp
chmod 755 tmp
```

Luego editar `.user.ini`:
```bash
nano .user.ini
```

Agregar o verificar:
```ini
upload_tmp_dir = "tmp"
file_uploads = On
```

### Opción C: Contactar al Hosting

Si las opciones anteriores no funcionan, contacta a tu proveedor de hosting y pídeles que:

1. **Configuren el `upload_tmp_dir`** en el php.ini para tu cuenta
2. **Den permisos de escritura** en `/tmp` o en un directorio temporal específico

Dales esta información:
```
Necesito configurar el directorio temporal para carga de archivos PHP.
Error actual: UPLOAD_ERR_NO_TMP_DIR (código 6)
Necesito que configuren upload_tmp_dir en php.ini o que me den permisos
para usar /tmp o crear un directorio temporal en mi cuenta.
```

## 🧪 Verificar que Está Funcionando

### Test 1: Información PHP

Crea un archivo `test_upload.php` con este contenido:

```php
<?php
echo "<h2>Configuración de Carga de Archivos</h2>";
echo "<p><strong>upload_tmp_dir:</strong> " . ini_get('upload_tmp_dir') . "</p>";
echo "<p><strong>sys_get_temp_dir():</strong> " . sys_get_temp_dir() . "</p>";
echo "<p><strong>file_uploads:</strong> " . (ini_get('file_uploads') ? 'On' : 'Off') . "</p>";
echo "<p><strong>upload_max_filesize:</strong> " . ini_get('upload_max_filesize') . "</p>";

$tmpDir = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();
echo "<h3>Verificando directorio temporal:</h3>";
echo "<p><strong>Directorio:</strong> $tmpDir</p>";
echo "<p><strong>Existe:</strong> " . (file_exists($tmpDir) ? 'Sí' : 'No') . "</p>";
echo "<p><strong>Escribible:</strong> " . (is_writable($tmpDir) ? 'Sí' : 'No') . "</p>";
?>
```

Ábrelo en el navegador y verifica que todo diga "Sí".

### Test 2: Subir Producto

1. Ve al panel de administración
2. Tienda → Nuevo Producto
3. Completa los datos
4. Sube una imagen pequeña (menos de 1MB)
5. Guarda

Si funciona, el problema está resuelto.

## 🚨 Si Aún No Funciona

### Revisar Mensajes de Error Mejorados

Ahora el sistema te dará información más detallada cuando falle:

```json
{
  "success": false,
  "message": "Error del servidor: no existe directorio temporal",
  "solucion": "SOLUCIÓN: Crea una carpeta llamada 'tmp' en la raíz...",
  "error_code": 6,
  "tmp_dir": "tmp",
  "tmp_exists": false
}
```

Anota estos valores y:
- Si `tmp_exists` es `false`: el directorio no existe → créalo
- Si `error_code` es 6: problema con directorio temporal
- Si `error_code` es 7: problema con permisos de escritura

## 📂 Estructura de Directorios

Después de aplicar la solución, tu estructura debe verse así:

```
FloresElnath/
├── tmp/                    ← Nuevo directorio (permisos 755)
├── img/
│   └── productos/          ← Debe tener permisos 755
├── .user.ini               ← Debe tener upload_tmp_dir = "tmp"
├── php.ini                 ← Opcional, también puede configurarse aquí
├── setup_temp_dir.php      ← Script de configuración (eliminar después)
└── ... (otros archivos)
```

## 📝 Cambios Realizados en el Código

Para mejorar el manejo de este problema, se realizaron estos cambios:

### 1. `api/productos_admin.php`
- ✅ Intenta múltiples directorios temporales automáticamente
- ✅ Crea el directorio `/tmp` si no existe
- ✅ Da mensajes de error más claros con soluciones
- ✅ Incluye información de debugging (tmp_dir, tmp_exists)

### 2. `.user.ini`
- ✅ Cambiado `upload_tmp_dir = "/tmp"` a `upload_tmp_dir = "tmp"`
- ✅ Agregado `file_uploads = On`

### 3. `setup_temp_dir.php`
- ✅ Script para configurar automáticamente el directorio temporal

## 💡 Prevención Futura

Para evitar este problema en otros servidores:

1. Siempre crear el directorio `tmp` al instalar
2. Verificar permisos de `img/productos/`
3. Configurar `.user.ini` o `php.ini` correctamente
4. Probar subida de archivos después de cada migración

## 📞 Soporte

Si después de seguir todos estos pasos el problema persiste, proporciona esta información:

1. **Sistema Operativo del servidor:** (Linux/Windows)
2. **Panel de control:** (cPanel/Plesk/Otro)
3. **Versión de PHP:** (consultar en setup_temp_dir.php)
4. **Proveedor de hosting:** (nombre del proveedor)
5. **Respuesta JSON del error** (copiar el mensaje completo)

---

✅ **Última actualización:** Enero 2026
