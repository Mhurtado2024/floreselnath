# 📦 Instrucciones de Instalación - Tienda Flores Elnath

## 🎯 Resumen
Este sistema incluye una tienda online completa con carrito de compras, gestión de pedidos y preparación para integración con Mercado Pago.

---

## 📋 Requisitos Previos

- **Servidor Web**: Apache (XAMPP, WAMP, MAMP, etc.)
- **PHP**: Versión 7.4 o superior
- **MySQL**: Versión 5.7 o superior
- **Navegador Web**: Cualquier navegador moderno

---

## 🚀 Pasos de Instalación

### 1. Configurar la Base de Datos

1. Abre **phpMyAdmin** en tu navegador:
   ```
   http://localhost/phpmyadmin
   ```

2. Importa el archivo `database.sql`:
   - Clic en "Importar" en el menú superior
   - Selecciona el archivo `database.sql`
   - Clic en "Continuar"

   **O ejecuta manualmente:**
   - Copia todo el contenido de `database.sql`
   - Pégalo en la pestaña SQL de phpMyAdmin
   - Clic en "Continuar"

### 2. Configurar la Conexión a la Base de Datos

Edita el archivo `config/database.php` si es necesario:

```php
define('DB_HOST', 'localhost');     // Normalmente no cambiar
define('DB_USER', 'root');          // Usuario de MySQL
define('DB_PASS', '');              // Contraseña de MySQL (vacía en XAMPP por defecto)
define('DB_NAME', 'floreselnath');  // Nombre de la base de datos
```

### 3. Crear Carpeta para Imágenes de Productos

Las imágenes de los productos deben estar en:
```
img/productos/
```

Coloca las imágenes con estos nombres:
- `flores-bach-general.jpg`
- `flores-bach-astrologico.jpg`
- `crema-corporal.jpg`
- `crema-facial.jpg`

**Nota**: Si no tienes las imágenes, el sistema mostrará una imagen por defecto.

### 4. Verificar Permisos

Asegúrate de que Apache tenga permisos de lectura/escritura en:
- `config/`
- `api/`
- Todo el directorio del proyecto

---

## 🔧 Configuración Inicial

### Acceso al Panel de Administración

1. Dirígete a:
   ```
   http://localhost/floreselnath/admin/
   ```

2. Contraseña por defecto: `admin123`

   **⚠️ IMPORTANTE**: Cambia esta contraseña en producción editando `admin/index.php` línea 5:
   ```php
   $admin_password = 'TU_NUEVA_CONTRASEÑA_SEGURA';
   ```

### Configurar Costos de Envío

Los costos de envío se configuran en la tabla `configuracion` de la base de datos:

```sql
UPDATE configuracion SET valor = '5000' WHERE clave = 'costo_envio_base';
UPDATE configuracion SET valor = '50000' WHERE clave = 'envio_gratis_desde';
UPDATE configuracion SET valor = 'Tu dirección aquí' WHERE clave = 'punto_retiro_direccion';
UPDATE configuracion SET valor = 'Lunes a Viernes 9:00 - 18:00' WHERE clave = 'punto_retiro_horario';
```

---

## 💳 Configurar Mercado Pago (Opcional)

### Paso 1: Crear Cuenta en Mercado Pago

1. Ve a [https://www.mercadopago.cl](https://www.mercadopago.cl)
2. Crea una cuenta de vendedor
3. Completa la verificación de identidad

### Paso 2: Obtener Credenciales

1. Ve al [Panel de Desarrolladores](https://www.mercadopago.cl/developers/panel)
2. Crea una nueva aplicación
3. Copia:
   - **Public Key** (TEST o PROD)
   - **Access Token** (TEST o PROD)

### Paso 3: Configurar en la Base de Datos

Ejecuta en phpMyAdmin:

```sql
-- Para ambiente de pruebas (TEST)
UPDATE configuracion SET valor = 'TEST-tu-public-key-aqui' WHERE clave = 'mercadopago_public_key';
UPDATE configuracion SET valor = 'TEST-tu-access-token-aqui' WHERE clave = 'mercadopago_access_token';
UPDATE configuracion SET valor = '1' WHERE clave = 'mercadopago_activo';

-- Cuando estés listo para producción, usa las credenciales PROD
```

### Paso 4: Configurar Webhook (Producción)

1. En el panel de Mercado Pago, configura la URL de notificaciones:
   ```
   https://tudominio.com/api/mercadopago_webhook.php
   ```

2. El webhook procesará automáticamente los pagos aprobados/rechazados

---

## 📱 Estructura del Sistema

### Páginas Principales

- **`index.php`** - Página de inicio
- **`tienda.php`** - Catálogo de productos
- **`carrito.php`** - Carrito de compras
- **`checkout.php`** - Formulario de pago
- **`confirmacion.php`** - Confirmación de pedido
- **`admin/index.php`** - Panel de administración

### Archivos API

- **`api/productos.php`** - Obtener productos
- **`api/carrito.php`** - Gestión del carrito
- **`api/procesar_pedido.php`** - Crear pedidos
- **`api/admin_pedidos.php`** - Listar pedidos (admin)
- **`api/admin_actualizar_estado.php`** - Actualizar estado de pedidos

### Configuración

- **`config/database.php`** - Conexión a base de datos
- **`config/mercadopago.php`** - Integración con Mercado Pago

---

## 🧪 Pruebas del Sistema

### 1. Probar la Tienda

1. Ve a `http://localhost/floreselnath/tienda.php`
2. Agrega productos al carrito
3. Ve al carrito y verifica que se muestren correctamente
4. Procede al checkout

### 2. Probar un Pedido Completo

1. Completa el formulario de checkout
2. Selecciona "Retiro en Punto" o "Envío a Domicilio"
3. Haz clic en "Realizar Pedido"
4. Verifica que te redirija a la página de confirmación
5. Ve al panel de administración y verifica que aparezca el pedido

### 3. Probar el Panel de Administración

1. Accede a `http://localhost/floreselnath/admin/`
2. Ingresa la contraseña
3. Verifica las estadísticas
4. Cambia el estado de un pedido
5. Ve los detalles de un pedido

---

## 🔄 Flujo de Compra Completo

1. **Cliente navega** → `tienda.php`
2. **Cliente agrega productos** → Carrito en sesión
3. **Cliente ve carrito** → `carrito.php`
4. **Cliente procede al checkout** → `checkout.php`
5. **Cliente completa datos** → Formulario
6. **Sistema crea pedido** → Base de datos
7. **Cliente ve confirmación** → `confirmacion.php`
8. **Admin recibe pedido** → Panel de administración
9. **Admin confirma pedido** → Cambio de estado
10. **[Futuro] Cliente paga** → Mercado Pago
11. **[Futuro] Pago confirmado** → Webhook actualiza estado

---

## 📊 Base de Datos

### Tablas Principales

1. **`productos`**
   - Información de productos
   - Precios por cantidad (1, 2, 3 unidades)
   - Stock

2. **`pedidos`**
   - Información del pedido
   - Datos del cliente
   - Tipo de entrega
   - Estados: pendiente, confirmado, preparando, enviado, entregado, cancelado

3. **`detalle_pedidos`**
   - Items de cada pedido
   - Cantidades y precios

4. **`configuracion`**
   - Configuraciones del sistema
   - Costos de envío
   - Credenciales de Mercado Pago

---

## 🎨 Personalización

### Cambiar Colores

Los colores principales se pueden cambiar en cada archivo PHP en la sección `<style>`:

```css
/* Color principal (morado) */
#4a148c

/* Gradiente */
linear-gradient(135deg, #667eea 0%, #764ba2 100%)
```

### Agregar Más Productos

1. Accede a phpMyAdmin
2. Ve a la tabla `productos`
3. Inserta nuevos productos:

```sql
INSERT INTO productos (nombre, descripcion, imagen, categoria, precio_1, precio_2, precio_3)
VALUES ('Nombre del Producto', 'Descripción', 'img/productos/imagen.jpg', 'Categoría', 10000, 18000, 25000);
```

---

## 🐛 Solución de Problemas

### Error: "No se puede conectar a la base de datos"

- Verifica que MySQL esté corriendo
- Revisa las credenciales en `config/database.php`
- Asegúrate de que la base de datos `floreselnath` exista

### Los productos no se muestran

- Verifica que ejecutaste el script `database.sql`
- Revisa la consola del navegador (F12) para errores JavaScript
- Verifica que la tabla `productos` tenga datos

### El carrito no funciona

- Verifica que las sesiones PHP estén habilitadas
- Revisa la consola del navegador para errores
- Verifica los permisos de carpetas

### No puedo acceder al admin

- Verifica la contraseña en `admin/index.php`
- Asegúrate de que las sesiones PHP funcionen
- Borra las cookies del navegador

---

## 📧 Configurar Emails (Opcional)

Para enviar emails de confirmación, edita `api/procesar_pedido.php`:

1. Instala PHPMailer:
   ```bash
   composer require phpmailer/phpmailer
   ```

2. Configura SMTP en la función `enviarEmailPedido()`

---

## 🔒 Seguridad en Producción

Antes de subir a producción:

1. **Cambiar contraseña de admin** en `admin/index.php`
2. **Usar credenciales seguras de MySQL**
3. **Habilitar HTTPS**
4. **Configurar emails reales**
5. **Usar credenciales PROD de Mercado Pago**
6. **Habilitar logs de errores**
7. **Hacer backup regular de la base de datos**

---

## 📝 Mantenimiento

### Backup de la Base de Datos

En phpMyAdmin:
1. Selecciona la base de datos `floreselnath`
2. Clic en "Exportar"
3. Selecciona "Rápido" o "Personalizado"
4. Descarga el archivo .sql

### Ver Logs de Errores

Los errores se registran en:
- Logs de Apache: `xampp/apache/logs/error.log`
- Logs de PHP: Configurar en `php.ini`

---

## 🆘 Soporte

Para problemas o dudas:
1. Revisa esta documentación
2. Revisa los logs de errores
3. Verifica la consola del navegador (F12)

---

## ✅ Checklist de Instalación

- [ ] Base de datos creada e importada
- [ ] Configuración de `config/database.php` verificada
- [ ] Carpeta `img/productos/` creada
- [ ] Imágenes de productos agregadas
- [ ] Acceso al panel de administración verificado
- [ ] Contraseña de admin cambiada (producción)
- [ ] Prueba de compra completa realizada
- [ ] Configuración de envío actualizada
- [ ] [Opcional] Mercado Pago configurado

---

## 🎉 ¡Listo!

Tu tienda online está configurada y lista para recibir pedidos.

**Próximos pasos sugeridos:**
1. Agrega tus productos reales con imágenes
2. Personaliza colores y textos
3. Configura Mercado Pago para pagos online
4. Prueba exhaustivamente antes de lanzar
5. Configura backup automático de la base de datos
