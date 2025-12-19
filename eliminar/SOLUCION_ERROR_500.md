# Solución: Error 500 en API de Productos

## 🔴 Problema Actual

El navegador muestra estos errores:
- **Error 500** en `api/productos.php`
- **Error 500** en `api/carrito.php`
- **SyntaxError: Unexpected end of JSON input**

Esto indica que el servidor está devolviendo un error en lugar de los datos JSON esperados.

---

## 🔍 Diagnóstico

### **Paso 1: Verificar conexión y datos**

Accede a estos URLs en orden:

1. **https://floreselnath.cl/debug_api.php**
   - Verifica la conexión a la base de datos
   - Muestra los productos en la BD
   - Identifica errores específicos

2. **https://floreselnath.cl/api/productos_debug.php**
   - Versión de debug del API
   - Muestra errores detallados
   - Revisa la respuesta JSON

### **Paso 2: Identificar el problema**

Los errores 500 típicamente son causados por:

#### ❌ **Opción A: Credenciales incorrectas**
Si ves error de conexión, verifica en `config/database.php`:
```php
define('DB_HOST', 's470.v2nets.com');
define('DB_USER', 'admin');
define('DB_PASS', 'admin.2025');
define('DB_NAME', 'skycloud_floreselnath');
```

#### ❌ **Opción B: Base de datos vacía o sin actualizar**
Si la conexión funciona pero no hay productos, ejecuta:
`limpiar_y_actualizar_productos.sql` en phpMyAdmin

#### ❌ **Opción C: Tabla no existe**
Si la tabla `productos` no existe, ejecuta:
`database_produccion.sql` en phpMyAdmin

---

## ✅ Solución Paso a Paso

### **1. Verificar Credenciales de Base de Datos**

En tu panel de hosting, verifica:
- ✅ Nombre del servidor MySQL
- ✅ Nombre de usuario de la base de datos
- ✅ Contraseña de la base de datos
- ✅ Nombre de la base de datos

Si son diferentes a las del archivo `config/database.php`, actualízalas.

### **2. Limpiar y Actualizar la Base de Datos**

En **phpMyAdmin**:

1. Selecciona la base de datos `skycloud_floreselnath`

2. Ve a **SQL** y ejecuta este código:

```sql
-- Verificar que la tabla existe
SHOW TABLES LIKE 'productos';

-- Ver productos actuales
SELECT * FROM productos;

-- Si hay productos duplicados o problemas, ejecutar:
DELETE FROM productos;
ALTER TABLE productos AUTO_INCREMENT = 1;

-- Insertar productos limpios
INSERT INTO productos (nombre, descripcion, imagen, categoria, precio_1, precio_2, precio_3, cantidad_1, cantidad_2, cantidad_3, stock, activo) VALUES
('Flores de Bach Uso General', 'Flores de Bach para uso general. Formulación personalizada según tus necesidades emocionales.', 'img/productos/flores-bach-general.jpg', 'Flores de Bach', 10000, 15000, 20000, 1, 2, 3, 100, 1),
('Flores de Bach Según Sello Astrológico', 'Flores de Bach específicamente seleccionadas según tu sello astrológico para trabajar aspectos personales profundos.', 'img/productos/flores-bach-astrologico.jpg', 'Flores de Bach', 10000, 15000, 20000, 1, 2, 3, 100, 1),
('Crema Corporal 100ml Base de Flores', 'Crema corporal de 100ml elaborada con base de flores de Bach. Hidratación profunda con beneficios emocionales.', 'img/productos/crema-corporal.jpg', 'Cremas', 10000, 15000, 20000, 1, 2, 3, 100, 1),
('Crema Facial 50ml Base de Flores', 'Crema facial de 50ml con base de flores de Bach. Cuidado facial natural con propiedades energéticas.', 'img/productos/crema-facial.jpg', 'Cremas', 10000, 15000, 20000, 1, 2, 3, 100, 1);
```

3. Verifica que se insertaron correctamente:
```sql
SELECT COUNT(*) FROM productos;
-- Debe devolver 4
```

### **3. Verificar Permisos de Usuario**

Asegúrate de que el usuario `admin` tenga permisos sobre `skycloud_floreselnath`:

```sql
SHOW GRANTS FOR 'admin'@'%';
```

Debe tener permisos de SELECT, INSERT, UPDATE, DELETE.

### **4. Probar el API**

Después de los pasos anteriores:

1. **Accede a:** `https://floreselnath.cl/api/productos_debug.php`
   - Debe devolver JSON con `"success": true`
   - Debe mostrar 4 productos

2. **Accede a:** `https://floreselnath.cl/api/productos.php`
   - Debe devolver un array JSON con 4 productos

3. **Accede a:** `https://floreselnath.cl/tienda.php`
   - Los productos deben aparecer

---

## 🐛 Si el error persiste

### **Revisar logs del servidor**

En tu panel de hosting, busca:
- `error_log` o `php_errors.log`
- Revisa los últimos errores

### **Verificar permisos de archivos**

```bash
chmod 755 api/
chmod 644 api/productos.php
chmod 644 config/database.php
```

### **Probar conexión directa**

Crea un archivo `test_simple.php`:

```php
<?php
try {
    $pdo = new PDO(
        "mysql:host=s470.v2nets.com;dbname=skycloud_floreselnath",
        "admin",
        "admin.2025"
    );
    echo "✅ Conexión exitosa";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
```

Accede a `https://floreselnath.cl/test_simple.php`

---

## 📋 Checklist

- [ ] Ejecutar `debug_api.php` para ver el error específico
- [ ] Verificar credenciales en `config/database.php`
- [ ] Limpiar y reinsertar productos en phpMyAdmin
- [ ] Verificar permisos del usuario de BD
- [ ] Probar `api/productos_debug.php`
- [ ] Probar `api/productos.php`
- [ ] Verificar que la tienda carga productos
- [ ] **ELIMINAR archivos de debug** por seguridad

---

## 🔒 Archivos a ELIMINAR después de solucionar

Por seguridad, elimina estos archivos:
- `debug_api.php`
- `test_productos.php`
- `api/productos_debug.php`
- `test_simple.php` (si lo creaste)

---

## 💡 Causa más Probable

Basado en el error 500, lo más probable es:

1. **Las credenciales de la BD están incorrectas**, o
2. **El usuario no tiene permisos sobre la base de datos**, o
3. **La tabla productos no existe o está vacía**

Ejecuta los pasos en orden y verifica cada uno.

---

**Fecha:** 19 de Diciembre, 2024
