# Instrucciones para Despliegue en Producción - Flores Elnath

## Sitio Web: floreselnath.cl

---

## ✅ Cambios Realizados

### 1. **Configuración de Base de Datos** (`config/database.php`)
Se actualizó la configuración para apuntar a la base de datos de producción:

**ANTES (Desarrollo):**
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'floreselnath');
```

**AHORA (Producción):**
```php
define('DB_HOST', 's470.v2nets.com');
define('DB_USER', 'admin');
define('DB_PASS', 'admin.2025');
define('DB_NAME', 'skycloud_floreselnath');
```

### 2. **URLs Actualizadas a Producción**

Se actualizaron las siguientes URLs de `localhost` a `https://floreselnath.cl`:

- **`procesar_pago_servicio.php`**: URLs de retorno de Mercado Pago
- **`api/procesar_reserva.php`**: Enlace al panel de administración
- **`api/procesar_pedido.php`**: Enlace al panel de administración

### 3. **Script SQL Generado**

Se creó el archivo **`database_produccion.sql`** que contiene:
- Creación de todas las tablas necesarias
- Datos iniciales de productos (Flores de Bach y Cremas)
- Datos iniciales de terapias (Cruz de Ankh, Biomagnetismo, Reiki, Tameana)
- Configuración inicial del sistema

---

## 📋 Pasos para Desplegar en Producción

### **Paso 1: Subir archivos al servidor**

1. Conectarse al servidor de hosting mediante FTP/SFTP
2. Subir todos los archivos del proyecto a la carpeta raíz del dominio `floreselnath.cl`
3. Asegurarse de que la estructura de carpetas se mantenga intacta

### **Paso 2: Configurar la Base de Datos**

1. Acceder a **phpMyAdmin** en el panel de hosting
2. Seleccionar la base de datos `skycloud_floreselnath`
3. Importar el archivo **`database_produccion.sql`**
4. Verificar que todas las tablas se hayan creado correctamente:
   - `productos`
   - `terapias`
   - `pedidos`
   - `detalle_pedidos`
   - `configuracion`

### **Paso 3: Verificar Imágenes**

Asegurarse de que las siguientes carpetas de imágenes existan y contengan las imágenes correctas:

- `img/productos/` (productos de Flores de Bach y Cremas)
- `img/carrusel/` (imágenes de terapias)

### **Paso 4: Configurar Mercado Pago**

1. Acceder a la tabla `configuracion` en phpMyAdmin
2. Actualizar las credenciales de Mercado Pago:

```sql
UPDATE configuracion SET valor = 'TU_PUBLIC_KEY_AQUI' WHERE clave = 'mercadopago_public_key';
UPDATE configuracion SET valor = 'TU_ACCESS_TOKEN_AQUI' WHERE clave = 'mercadopago_access_token';
UPDATE configuracion SET valor = '1' WHERE clave = 'mercadopago_activo';
```

**IMPORTANTE:** Asegurarse de usar las credenciales de **PRODUCCIÓN** de Mercado Pago, NO las de prueba.

### **Paso 5: Configurar Punto de Retiro**

Actualizar la información del punto de retiro en la base de datos:

```sql
UPDATE configuracion SET valor = 'Tu dirección completa aquí' WHERE clave = 'punto_retiro_direccion';
UPDATE configuracion SET valor = 'Tu horario de atención' WHERE clave = 'punto_retiro_horario';
```

### **Paso 6: Verificar Correo Electrónico**

La configuración de email ya está lista en `config/email.php`:

- **SMTP Host:** mail.floreselnath.cl
- **Puerto:** 465 (SSL)
- **Usuario:** ventas@floreselnath.cl
- **Contraseña:** flores.2025

Verificar que estas credenciales sean correctas en el servidor de correo.

### **Paso 7: Configurar Permisos**

Asegurarse de que las carpetas tengan los permisos correctos:

```bash
chmod 755 /carpetas
chmod 644 /archivos.php
chmod 755 vendor/
```

### **Paso 8: Verificar SSL/HTTPS**

1. Asegurarse de que el certificado SSL esté instalado y activo
2. Verificar que todas las páginas redirijan de HTTP a HTTPS
3. Comprobar que no haya contenido mixto (HTTP en páginas HTTPS)

### **Paso 9: Probar el Sitio**

Realizar las siguientes pruebas:

1. **Productos:**
   - Ver catálogo de productos
   - Agregar productos al carrito
   - Realizar un pedido de prueba

2. **Servicios/Terapias:**
   - Ver terapias disponibles
   - Realizar una reserva de prueba

3. **Correos:**
   - Verificar que se envíen confirmaciones a clientes
   - Verificar que se envíen notificaciones al administrador

4. **Panel de Administración:**
   - Acceder a `/admin/`
   - Ver pedidos
   - Actualizar estados

5. **Mercado Pago:**
   - Probar flujo completo de pago
   - Verificar webhooks

---

## 🔐 Credenciales de Producción

### Base de Datos
- **Host:** s470.v2nets.com
- **Usuario:** admin
- **Contraseña:** admin.2025
- **Base de datos:** skycloud_floreselnath

### Email
- **Servidor:** mail.floreselnath.cl
- **Usuario:** ventas@floreselnath.cl
- **Contraseña:** flores.2025
- **Puerto:** 465 (SSL)

---

## ⚠️ Notas Importantes

1. **Seguridad:**
   - NO subir archivos de configuración con credenciales a repositorios públicos
   - Cambiar las contraseñas predeterminadas después del despliegue
   - Implementar autenticación fuerte para el panel de administración

2. **Backup:**
   - Configurar backups automáticos de la base de datos
   - Mantener copias de seguridad de los archivos del sitio

3. **Monitoreo:**
   - Revisar logs de errores regularmente
   - Monitorear el funcionamiento de Mercado Pago
   - Verificar que los correos se estén enviando correctamente

4. **Mantenimiento:**
   - Mantener PHP y dependencias actualizadas
   - Revisar y actualizar periódicamente las credenciales de acceso

---

## 📞 Contacto y Soporte

Para soporte adicional o dudas sobre el despliegue, contactar al desarrollador.

---

**Fecha de creación:** 19 de Diciembre, 2024
**Versión:** 1.0
