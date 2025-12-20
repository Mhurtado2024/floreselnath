# Solución: Carrito no funciona en Producción

## 🔍 Diagnóstico

El problema de que los productos no se agreguen al carrito en producción es causado por **sesiones de PHP que no funcionan correctamente**.

### ¿Por qué funciona en local pero no en producción?

- **Local (XAMPP)**: Las sesiones funcionan automáticamente porque el servidor tiene permisos completos
- **Producción**: El servidor compartido tiene restricciones de seguridad y permisos limitados

---

## ✅ Solución Paso a Paso

### **Paso 1: Crear carpeta para sesiones**

Conéctate al **File Manager** de cPanel o por **FTP** y crea esta estructura:

```
/home/skycloud/floreselnath.cl/
├── tmp/
│   └── sessions/    ← CREAR ESTA CARPETA
```

**Permisos necesarios:**
- Carpeta `tmp`: **755**
- Carpeta `sessions`: **755**

**Desde cPanel File Manager:**
1. Ve a la raíz de tu sitio (`/home/skycloud/floreselnath.cl/`)
2. Click derecho → "New Folder" → Nombre: `tmp`
3. Entra a la carpeta `tmp`
4. Click derecho → "New Folder" → Nombre: `sessions`
5. Click derecho en `sessions` → Permissions → Asigna `755`

---

### **Paso 2: Subir archivo .user.ini actualizado**

Ya actualicé el archivo `.user.ini` con la configuración de sesiones.

**Sube el archivo `.user.ini` a la raíz de tu sitio:**

```
/home/skycloud/floreselnath.cl/.user.ini
```

**Contenido del archivo:**
```ini
; Habilitar extensiones de MySQL para PHP
extension=pdo_mysql.so
extension=mysqli.so

; Configuración adicional
display_errors = Off
log_errors = On
error_log = /home/skycloud/floreselnath.cl/logs/php_errors.log

; Configuración de sesiones PHP (para que funcione el carrito)
session.save_path = "/home/skycloud/floreselnath.cl/tmp/sessions"
session.gc_probability = 1
session.gc_divisor = 100
session.gc_maxlifetime = 7200
session.cookie_lifetime = 0
session.use_cookies = 1
session.use_only_cookies = 1
session.cookie_httponly = 1
```

---

### **Paso 3: Subir archivo de test**

Sube el archivo `test_sesiones.php` a la raíz de tu sitio.

---

### **Paso 4: Esperar 5 minutos**

⏱️ **IMPORTANTE:** El servidor tarda hasta **5 minutos** en cargar los cambios del archivo `.user.ini`.

---

### **Paso 5: Probar las sesiones**

1. Abre en tu navegador:
   ```
   https://floreselnath.cl/test_sesiones.php
   ```

2. **Recarga la página varias veces**

3. **¿Qué debe pasar?**
   - ✅ **CORRECTO:** El contador debe aumentar cada vez que recargas (1, 2, 3, 4...)
   - ❌ **ERROR:** El contador siempre dice "Primera visita"

---

## 📊 Interpretación de Resultados

### ✅ Si el contador aumenta:
**¡Las sesiones funcionan!** El carrito debería funcionar correctamente.

- Ve a la tienda: `https://floreselnath.cl/tienda.php`
- Agrega productos al carrito
- Verifica que el contador del carrito flotante aumente

### ❌ Si el contador NO aumenta:

**Posibles causas:**

1. **La carpeta `tmp/sessions` no existe o no tiene permisos**
   - Verificar que existe en: `/home/skycloud/floreselnath.cl/tmp/sessions`
   - Verificar permisos: 755

2. **El .user.ini no se ha cargado todavía**
   - Esperar 5-10 minutos más
   - Recargar la página de test

3. **El servidor no permite personalizar session.save_path**
   - Contactar soporte del hosting
   - Pedir que habiliten personalización de sesiones

---

## 🔧 Solución Alternativa (si lo anterior no funciona)

Si el servidor no permite configurar `session.save_path` mediante `.user.ini`, podemos modificar el código para usar una sesión basada en cookies o base de datos.

**Opción 1: Sesiones en Base de Datos**
Implementar un sistema de sesiones usando MySQL.

**Opción 2: Almacenamiento en LocalStorage**
Usar JavaScript para guardar el carrito localmente (no requiere sesiones PHP).

---

## 📝 Verificación Final

Después de aplicar la solución:

- [ ] Carpeta `tmp/sessions` creada con permisos 755
- [ ] Archivo `.user.ini` subido a la raíz
- [ ] Esperado al menos 5 minutos
- [ ] `test_sesiones.php` muestra contador incrementando
- [ ] Productos se agregan al carrito en la tienda
- [ ] Contador del carrito flotante funciona
- [ ] El carrito persiste al navegar entre páginas

---

## 🆘 Si Nada Funciona

Contacta al **soporte técnico de tu hosting** con esta información:

> "Necesito que las sesiones de PHP funcionen correctamente en mi sitio. Las sesiones no persisten entre peticiones. ¿Pueden verificar que `session.save_path` esté configurado correctamente y que mi usuario tenga permisos para escribir en el directorio de sesiones? Actualmente estoy usando PHP 8.4.15 en LiteSpeed."

---

**Fecha:** 19 de Diciembre, 2024
**Problema:** Carrito no añade productos en producción
**Causa:** Sesiones PHP no funcionan
**Solución:** Configurar `session.save_path` personalizado
