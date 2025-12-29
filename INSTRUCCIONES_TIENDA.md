# Gestión de Productos - Panel de Administración

## Acceso

1. Ingresa al panel de administración: `terapiascomplementariaselnath.cl/admin`
2. Inicia sesión con tus credenciales
3. Click en la pestaña **"Tienda"** en el menú superior

## Agregar Nuevo Producto

1. Click en el botón **"Agregar Nuevo Producto"**
2. Completa el formulario:

   ### Campos Obligatorios:
   - **Nombre del Producto**: Nombre descriptivo (ej: "Flores de Bach Uso General")
   - **Categoría**: Selecciona de las opciones:
     - Flores de Bach
     - Cremas
     - Elíxires
     - Otros
   - **Descripción**: Descripción detallada del producto
   - **Precio 1**: Precio para la cantidad base (requerido)

   ### Campos Opcionales:
   - **Imagen**: Sube una imagen del producto (JPG, PNG, WebP - máximo 2MB)
   - **Stock**: Cantidad disponible (deja 100 o más para stock "ilimitado")
   - **Precio 2 y 3**: Precios adicionales para diferentes cantidades
   - **Cantidad 2 y 3**: Cantidades correspondientes a los precios 2 y 3
   - **Producto activo**: Marca para que el producto sea visible en la tienda

3. Click en **"Guardar Producto"**

## Editar Producto

1. En la lista de productos, localiza el producto que deseas editar
2. Click en el botón **"Editar"** (ícono de lápiz)
3. Modifica los campos necesarios
4. Click en **"Guardar Producto"**

**Nota sobre imágenes**:
- Si subes una nueva imagen, reemplazará la anterior automáticamente
- Si no seleccionas una nueva imagen, se mantendrá la actual

## Activar/Desactivar Producto

- Click en el botón **"Activar"** o **"Desactivar"** según el estado actual
- Los productos desactivados NO aparecen en la tienda pública
- Los productos desactivados se muestran con badge rojo "Inactivo"

## Eliminar Producto

1. Click en el botón **"Eliminar"** (ícono de basura)
2. Confirma la acción
3. El producto y su imagen se eliminarán permanentemente

⚠️ **Advertencia**: Esta acción NO se puede deshacer.

## Configuración de Precios

El sistema permite configurar hasta 3 niveles de precio por cantidad:

**Ejemplo:**
- 1 unidad a $10.000
- 2 unidades a $15.000 ($7.500 c/u)
- 3 unidades a $20.000 ($6.666 c/u)

Esto permite ofrecer descuentos por cantidad automáticamente.

## Gestión de Stock

- **Stock ≥ 100**: Se muestra como "Stock ilimitado" en el admin
- **Stock < 100**: Se muestra la cantidad exacta
- El sistema NO controla stock automáticamente (debes actualizarlo manualmente)

## Categorías de Productos

Las categorías predefinidas son:
- **Flores de Bach**: Esencias florales y formulaciones personalizadas
- **Cremas**: Cremas corporales y faciales con base de flores
- **Elíxires**: Elíxires de geometría sagrada y otros
- **Otros**: Productos que no encajan en las categorías anteriores

## Formatos de Imagen Recomendados

Para mejores resultados:
- **Formato**: JPG o PNG
- **Tamaño**: 800x800 píxeles (cuadrado)
- **Peso**: Menor a 500KB (máximo 2MB)
- **Fondo**: Preferiblemente fondo blanco o transparente

## Visualización en la Tienda

Los productos activos aparecerán automáticamente en:
- Página de tienda (`/tienda.php`)
- Filtrados por categoría
- Ordenados alfabéticamente

## Solución de Problemas

### La imagen no se sube
- Verifica que el tamaño sea menor a 2MB
- Verifica que el formato sea JPG, PNG o WebP
- Verifica que el directorio `img/productos/` tenga permisos de escritura

### Los cambios no se reflejan
- Refresca la página del panel admin (F5)
- Verifica tu conexión a internet
- Revisa que estés logueado correctamente

### El producto no aparece en la tienda
- Verifica que el producto esté marcado como "Activo"
- Verifica que tenga al menos un precio configurado
- Limpia la caché del navegador

## API Endpoints

El sistema utiliza el archivo `api/productos_admin.php` para:
- **GET**: Obtener lista de productos o un producto específico
- **POST**: Crear o actualizar producto
- **PUT**: Cambiar estado activo/inactivo
- **DELETE**: Eliminar producto

## Archivos Relacionados

- `/admin/tienda.php` - Panel de administración de productos
- `/api/productos_admin.php` - API para gestión de productos
- `/api/productos.php` - API pública para mostrar productos en la tienda
- `/img/productos/` - Directorio de imágenes de productos
- `/tienda.php` - Página pública de la tienda

## Notas de Seguridad

- Solo usuarios autenticados pueden acceder al panel admin
- Las imágenes se validan por tipo y tamaño
- Los nombres de archivo se sanitizan automáticamente
- Las imágenes antiguas se eliminan al actualizar
