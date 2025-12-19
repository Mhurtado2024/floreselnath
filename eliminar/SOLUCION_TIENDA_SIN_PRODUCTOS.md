# Solución: Tienda sin productos en floreselnath.cl

## 🔍 Diagnóstico del Problema

La tienda no muestra productos porque:

1. **Productos duplicados en la base de datos** (IDs 1 y 5 son iguales)
2. **La base de datos puede no tener los productos correctos**
3. **Posible error de conexión a la API**

---

## ✅ Solución Paso a Paso

### **Paso 1: Ejecutar el Script de Diagnóstico**

1. Accede a: **https://floreselnath.cl/test_productos.php**
2. Este script te mostrará:
   - Estado de la conexión a la base de datos
   - Cantidad de productos
   - Lista completa de productos
   - Productos duplicados
   - Estado del API

3. Revisa los resultados y toma nota de cualquier error

### **Paso 2: Limpiar y Actualizar Productos**

1. Accede a **phpMyAdmin** en tu hosting
2. Selecciona la base de datos `skycloud_floreselnath`
3. Ve a la pestaña **SQL**
4. Copia y pega el contenido del archivo `limpiar_y_actualizar_productos.sql`
5. Haz clic en **Ejecutar**

Este script hará lo siguiente:
- ✅ Eliminará todos los productos existentes (incluyendo duplicados)
- ✅ Reiniciará el contador de IDs
- ✅ Insertará 4 productos correctos y únicos

### **Paso 3: Verificar los Productos**

Después de ejecutar el script, verifica en phpMyAdmin:

```sql
SELECT * FROM productos;
```

Deberías ver exactamente **4 productos**:
- ID 1: Flores de Bach Uso General
- ID 2: Flores de Bach Según Sello Astrológico
- ID 3: Crema Corporal 100ml Base de Flores
- ID 4: Crema Facial 50ml Base de Flores

### **Paso 4: Probar el API**

1. Accede directamente a: **https://floreselnath.cl/api/productos.php**
2. Deberías ver un JSON con los 4 productos
3. Si ves un error, revisa los logs del servidor

### **Paso 5: Verificar la Tienda**

1. Accede a: **https://floreselnath.cl/tienda.php**
2. Los productos deberían aparecer correctamente
3. Si aún no aparecen, abre la **Consola del Navegador** (F12) y revisa los errores

---

## 🐛 Debugging Adicional

### Si el API devuelve error:

1. Revisa que el archivo `config/database.php` tenga las credenciales correctas:
   ```php
   define('DB_HOST', 's470.v2nets.com');
   define('DB_USER', 'admin');
   define('DB_PASS', 'admin.2025');
   define('DB_NAME', 'skycloud_floreselnath');
   ```

2. Verifica que el usuario `admin` tenga permisos sobre la base de datos

### Si el API devuelve array vacío:

1. Verifica que los productos tengan `activo = 1`:
   ```sql
   UPDATE productos SET activo = 1;
   ```

2. Verifica que los productos existan:
   ```sql
   SELECT COUNT(*) FROM productos;
   ```

### Si la tienda no carga el API:

1. Abre la consola del navegador (F12)
2. Ve a la pestaña **Network**
3. Recarga la página
4. Busca la llamada a `api/productos.php`
5. Verifica el status code (debe ser 200)
6. Revisa la respuesta

---

## 📋 Checklist de Verificación

- [ ] Ejecutar `test_productos.php` para diagnosticar
- [ ] Ejecutar `limpiar_y_actualizar_productos.sql` en phpMyAdmin
- [ ] Verificar que hay exactamente 4 productos en la BD
- [ ] Probar `api/productos.php` directamente en el navegador
- [ ] Verificar que `tienda.php` muestre los productos
- [ ] **ELIMINAR** `test_productos.php` por seguridad

---

## 🔒 Seguridad

**IMPORTANTE:** Después de completar las pruebas, elimina los siguientes archivos del servidor:

- `test_productos.php` - Script de diagnóstico
- `test_connection.php` - Si existe
- `test_email.php` - Si existe

Estos archivos contienen información sensible y no deben estar accesibles públicamente.

---

## 📞 Archivos Creados

1. **`limpiar_y_actualizar_productos.sql`** - Script para limpiar y reinsertar productos
2. **`test_productos.php`** - Script de diagnóstico (ELIMINAR después de usar)
3. **Este documento** - Guía de solución

---

## 🎯 Resultado Esperado

Después de seguir estos pasos:

1. ✅ La tienda mostrará 4 productos
2. ✅ No habrá productos duplicados
3. ✅ El carrito funcionará correctamente
4. ✅ Los productos estarán correctamente categorizados

---

**Fecha:** 19 de Diciembre, 2024
