# 🔍 Sistema de Diagnóstico

## Descripción

El archivo `diagnostico.php` es una herramienta completa para verificar el estado del sistema.

## ⚠️ Seguridad

**El archivo está PROTEGIDO por defecto** en el `.htaccess`.

### Para usarlo:

1. Edita `.htaccess` y comenta las líneas 42-45:
```apache
# <FilesMatch "^(diagnostico|test_|debug_).*\.php$">
#     Require all denied
# </FilesMatch>
```

2. Accede a `http://localhost/FloresElnath/diagnostico.php`

3. **Vuelve a descomentar** para protegerlo

## 📋 Qué Verifica

✅ Información del sistema (PHP, servidor, memoria)
✅ Archivos de configuración (.env, .htaccess, etc.)
✅ Variables de entorno
✅ Conexión a base de datos
✅ Tablas de la BD
✅ Extensiones PHP
✅ Permisos de directorios
✅ Configuración de seguridad

## 🚨 Importante

- Nunca dejes accesible en producción
- Elimínalo o protégelo siempre
- Guarda los resultados de forma segura
