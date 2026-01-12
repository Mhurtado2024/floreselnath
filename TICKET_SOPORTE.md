# Ticket para Soporte de SkyCloud

## Asunto
Configurar upload_tmp_dir para permitir subida de archivos en PHP

## Descripción del Problema

Mi aplicación web no puede subir archivos porque `upload_tmp_dir` no está configurado en PHP. Todos los intentos de subida fallan con error **UPLOAD_ERR_NO_TMP_DIR (error code 6)**.

## Dominio Afectado
**terapiascomplementariaselnath.cl**

## Detalles Técnicos

- **Versión de PHP:** 8.3 (ea-php83)
- **Servidor:** LiteSpeed con PHP-FPM
- **Error:** `UPLOAD_ERR_NO_TMP_DIR` (código 6)
- **Configuración actual:** `upload_tmp_dir` = (no configurado)

## Lo que Intenté

He intentado configurar `upload_tmp_dir` usando:

1. ✗ **MultiPHP INI Editor** - Los cambios no se aplican
2. ✗ **Archivo `.user.ini`** - El servidor no lo lee
3. ✗ **Archivo `.htaccess`** - No funciona con PHP-FPM
4. ✗ **`ini_set()` en PHP** - No puede cambiar `upload_tmp_dir` en runtime

## Lo que Necesito

**Por favor configuren `upload_tmp_dir` para mi cuenta/dominio.**

Pueden usar cualquiera de estas opciones:

### Opción 1: Usar /tmp del sistema (RECOMENDADO)
```ini
upload_tmp_dir = "/tmp"
```

### Opción 2: Directorio personalizado
```ini
upload_tmp_dir = "/home/skycloud/tmp"
```

Si eligen la Opción 2, necesito que:
1. Creen el directorio `/home/skycloud/tmp`
2. Le den permisos 1777 o 755
3. Configuren PHP para usarlo

## Verificación

Después de la configuración, puedo verificar que funciona accediendo a:
```
https://terapiascomplementariaselnath.cl/verificar_config.php
```

Debería mostrar:
- `upload_tmp_dir: /tmp` (o el directorio configurado)
- `file_uploads: 1`

## Páginas para Probar

Una vez configurado, probaré en:
- `https://terapiascomplementariaselnath.cl/test_upload_simple.php`
- `https://terapiascomplementariaselnath.cl/admin/tienda.php`

## Información Adicional

- Mi aplicación es una tienda online que necesita subir imágenes de productos
- Los archivos son imágenes JPG/PNG de máximo 4MB
- Este problema afecta toda la funcionalidad de administración de productos

## Urgencia

**ALTA** - La aplicación no puede funcionar sin poder subir imágenes.

---

**Nombre:** Marco Hurtado
**Cuenta:** skycloud
**Dominio:** terapiascomplementariaselnath.cl
**Fecha:** 2026-01-12
