# Estructura del Proyecto - Flores Elnath

## 📁 Estructura de Archivos (Limpia)

```
FloresElnath/
│
├── 📄 index.php                          # Página principal
├── 📄 tienda.php                         # Catálogo de productos
├── 📄 servicios.php                      # Catálogo de terapias
├── 📄 contacto.php                       # Formulario de contacto
├── 📄 carrito.php                        # Carrito de compras
├── 📄 checkout.php                       # Proceso de pago
├── 📄 confirmacion.php                   # Confirmación de pedido
├── 📄 confirmacion_servicio.php          # Confirmación de reserva
├── 📄 detalle_servicio.php               # Detalle de terapia individual
├── 📄 procesar_pago_servicio.php         # Procesamiento de pago de servicios
├── 📄 header.php                         # Encabezado común
├── 📄 footer.php                         # Pie de página común
│
├── 📂 config/
│   ├── database.php                      # Configuración de base de datos
│   ├── email.php                         # Configuración de emails
│   └── mercadopago.php                   # Configuración de Mercado Pago
│
├── 📂 api/
│   ├── productos.php                     # API: Obtener productos
│   ├── carrito.php                       # API: Gestión de carrito
│   ├── procesar_pedido.php               # API: Procesar pedidos
│   ├── procesar_reserva.php              # API: Procesar reservas
│   ├── procesar_contacto.php             # API: Procesar formulario contacto
│   ├── calcular_envio.php                # API: Calcular costos de envío
│   ├── obtener_pedido.php                # API: Obtener info de pedido
│   ├── mercadopago_webhook.php           # Webhook de Mercado Pago
│   ├── configuracion.php                 # API: Configuración del sistema
│   ├── admin_pedidos.php                 # API Admin: Listar pedidos
│   ├── admin_pedido_detalle.php          # API Admin: Detalle de pedido
│   └── admin_actualizar_estado.php       # API Admin: Actualizar estado
│
├── 📂 admin/
│   ├── index.php                         # Panel de administración
│   └── logout.php                        # Cerrar sesión admin
│
├── 📂 css/
│   └── styles.css                        # Estilos personalizados
│
├── 📂 img/
│   ├── productos/                        # Imágenes de productos
│   ├── carrusel/                         # Imágenes de terapias
│   └── flores/                           # Imágenes adicionales
│
├── 📂 vendor/
│   └── phpmailer/                        # Librería de emails
│
├── 📂 eliminar/                          # ⚠️ Archivos a eliminar
│   └── (archivos de prueba y debug)
│
├── 📄 database_produccion.sql            # Script SQL para producción
├── 📄 limpiar_y_actualizar_productos.sql # Script para limpiar productos
├── 📄 .user.ini                          # Configuración PHP
├── 📄 README.md                          # Documentación general
├── 📄 INSTRUCCIONES_PRODUCCION.md        # Guía de despliegue
└── 📄 INSTRUCCIONES_INSTALACION.md       # Guía de instalación
```

---

## 🎯 Archivos Principales

### **Páginas Públicas**
- `index.php` - Landing page con información principal
- `tienda.php` - Catálogo de productos (Flores de Bach, Cremas)
- `servicios.php` - Catálogo de terapias (Biomagnetismo, Reiki, etc.)
- `contacto.php` - Formulario de contacto
- `carrito.php` - Visualización del carrito de compras
- `checkout.php` - Proceso de finalización de compra
- `confirmacion.php` - Página de confirmación de pedido
- `detalle_servicio.php` - Detalle individual de cada terapia

### **APIs (Backend)**
Todas las APIs están en la carpeta `/api/`:
- **Productos**: Obtener catálogo
- **Carrito**: Agregar, eliminar, actualizar productos
- **Pedidos**: Procesar compras
- **Reservas**: Procesar reservas de terapias
- **Contacto**: Enviar mensajes de contacto
- **Admin**: Gestión de pedidos (panel administrativo)

### **Configuración**
Carpeta `/config/`:
- `database.php` - Conexión a MySQL
- `email.php` - Configuración de SMTP
- `mercadopago.php` - Integración de pagos

### **Administración**
Carpeta `/admin/`:
- Panel para gestionar pedidos y reservas

---

## 🗑️ Carpeta "eliminar"

La carpeta `eliminar/` contiene:
- Archivos de testing y debugging
- Copias de respaldo
- Scripts SQL antiguos
- Documentación de troubleshooting

**Esta carpeta NO debe subirse a producción y puede ser eliminada.**

---

## 📊 Base de Datos

### **Script Principal**
- `database_produccion.sql` - Script completo para crear la BD en producción

### **Tablas Principales**
1. **productos** - Productos de Flores de Bach y Cremas
2. **terapias** - Servicios de terapias complementarias
3. **pedidos** - Pedidos de clientes
4. **detalle_pedidos** - Items de cada pedido
5. **configuracion** - Configuración del sistema

---

## 🔧 Configuración para Producción

### **Base de Datos**
```php
Host: s470.v2nets.com
Usuario: skycloud_admin
Base de datos: skycloud_floreselnath
```

### **Email**
```php
SMTP: mail.floreselnath.cl
Puerto: 465 (SSL)
Usuario: ventas@floreselnath.cl
```

---

## 🚀 Archivos a Subir a Producción

Subir TODOS los archivos EXCEPTO:
- ❌ Carpeta `eliminar/`
- ❌ Archivos `.git` (si existen)
- ❌ `node_modules` (si existe)

---

## 📝 Notas Importantes

1. **Extensiones PHP Requeridas**: `pdo_mysql`, `mysqli`
2. **Versión PHP**: 8.4+ (compatible)
3. **Servidor Web**: Apache o LiteSpeed
4. **SSL**: Requerido (HTTPS)

---

**Última actualización:** 19 de Diciembre, 2024
