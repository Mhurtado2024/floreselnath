# Sistema de Tipos de Producto - FloresElnath

## 📋 Descripción General

Sistema completo para clasificar productos por tipos (Flores de Bach, Cremas, etc.) con gestión CRUD desde el panel de administración.

## 🗄️ Estructura de Base de Datos

### Tabla `tipos_producto`

```sql
CREATE TABLE tipos_producto (
  id INT(11) PRIMARY KEY AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT,
  slug VARCHAR(100) UNIQUE NOT NULL,
  orden INT(11) DEFAULT 0,
  activo TINYINT(1) DEFAULT 1,
  fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Relación con `productos`

- Campo `tipo_producto_id` agregado a la tabla `productos`
- Relación Foreign Key con CASCADE
- Permite NULL (productos sin tipo asignado)

## 📁 Archivos Creados/Modificados

### Nuevos Archivos:

1. **`sql/create_tipos_producto_table.sql`**
   - Script SQL completo para crear tabla y relación
   - Inserción de tipos iniciales (Flores de Bach, Cremas)
   - Migración automática de productos existentes
   - Queries de verificación

2. **`admin/api/tipos_producto.php`**
   - API REST completa para CRUD de tipos
   - Acciones: listar, obtener, crear, actualizar, eliminar, cambiar_estado
   - Validaciones de seguridad y datos
   - Generación automática de slugs únicos
   - Previene eliminación si hay productos asociados

### Archivos Modificados:

3. **`admin/tienda.php`**
   - Botón "Gestionar Tipos de Producto"
   - Modal con formulario CRUD
   - Select de tipo en formulario de productos
   - Campo categoría convertido a opcional
   - Badge de tipo en lista de productos
   - JavaScript completo para gestión

4. **`api/productos_admin.php`**
   - Campo `tipo_producto_id` agregado a INSERT y UPDATE
   - JOIN con tipos_producto en consultas GET
   - Ordenamiento por tipo de producto

## 🎯 Funcionalidades Implementadas

### Panel de Administración:

#### 1. Gestión de Tipos de Producto

**Botón:** "Gestionar Tipos de Producto"
- Abre modal con CRUD completo
- Formulario para crear/editar tipos
- Tabla con todos los tipos registrados

**Campos del Formulario:**
- **Nombre*** (requerido, max 100 caracteres)
- **Descripción** (opcional)
- **Orden** (numérico, para ordenar en tienda)
- **Estado** (Activo/Inactivo)

**Funciones:**
- ✅ Crear nuevo tipo
- ✅ Editar tipo existente
- ✅ Eliminar tipo (solo si no tiene productos)
- ✅ Ver cantidad de productos por tipo
- ✅ Generación automática de slug único

#### 2. Asignación de Tipo a Productos

**En el formulario de productos:**
- Select "Tipo de Producto" (requerido)
- Carga dinámica de tipos activos
- Muestra tipo actual al editar
- Campo "Categoría" ahora es opcional (para subtipo)

**Visualización:**
- Badge azul con nombre del tipo
- Badge verde/rojo para estado activo/inactivo
- Ordenamiento por tipo en lista

## 🔧 Instalación

### 1. Ejecutar SQL

```bash
# En phpMyAdmin o tu gestor de BD
mysql -u usuario -p floreselnath < sql/create_tipos_producto_table.sql
```

O ejecutar manualmente en phpMyAdmin:
1. Abrir phpMyAdmin
2. Seleccionar base de datos `floreselnath`
3. Ir a pestaña "SQL"
4. Copiar contenido de `sql/create_tipos_producto_table.sql`
5. Ejecutar

### 2. Verificar Datos

```sql
-- Ver todos los tipos de producto
SELECT * FROM tipos_producto ORDER BY orden;

-- Ver productos con sus tipos
SELECT
  p.id,
  p.nombre,
  tp.nombre as tipo_producto,
  p.precio_1,
  p.stock
FROM productos p
LEFT JOIN tipos_producto tp ON p.tipo_producto_id = tp.id
ORDER BY tp.orden, p.nombre;
```

### 3. Migración de Productos Existentes

El SQL incluye migración automática:
- Productos con "Bach" o "Flores" → Tipo "Flores de Bach"
- Productos con "Crema" → Tipo "Cremas"
- Resto → Sin tipo asignado (NULL)

Revisar y ajustar manualmente desde el panel admin si es necesario.

## 📖 Uso

### Crear un Nuevo Tipo de Producto:

1. Ir a **Panel Admin** → **Gestión de Productos**
2. Click en **"Gestionar Tipos de Producto"**
3. En el modal, completar formulario:
   - Nombre: "Aceites Esenciales"
   - Descripción: "Aceites puros y mezclas aromáticas"
   - Orden: 3
   - Estado: Activo ✓
4. Click **"Guardar"**
5. El tipo aparece en la tabla
6. Ahora disponible en el select de productos

### Asignar Tipo a un Producto:

1. **Al crear nuevo producto:**
   - Campo "Tipo de Producto" es obligatorio
   - Seleccionar del dropdown

2. **Al editar producto existente:**
   - Se muestra el tipo actual seleccionado
   - Cambiar si es necesario

### Eliminar un Tipo:

⚠️ **Solo se puede eliminar si NO tiene productos asociados**

1. Primero, reasignar todos los productos a otro tipo
2. Luego, click en botón **Eliminar** (🗑️)
3. Confirmar eliminación

## 🎨 Vista en Tienda (Próximo Paso)

Para implementar filtros por tipo en la tienda pública:

### Modificar `tienda.php`:

```php
// Obtener productos con tipos
$stmt = $pdo->query("
    SELECT p.*, tp.nombre as tipo_producto_nombre, tp.slug as tipo_slug
    FROM productos p
    LEFT JOIN tipos_producto tp ON p.tipo_producto_id = tp.id
    WHERE p.activo = 1 AND (tp.activo = 1 OR tp.id IS NULL)
    ORDER BY tp.orden, p.nombre
");
```

### Agregar Filtros:

```html
<!-- Filtros por tipo -->
<div class="mb-4">
    <button class="btn btn-outline-primary" data-tipo="todos">Todos</button>
    <button class="btn btn-outline-primary" data-tipo="flores-de-bach">Flores de Bach</button>
    <button class="btn btn-outline-primary" data-tipo="cremas">Cremas</button>
</div>
```

## 🔒 Seguridad

- ✅ Validación de autenticación admin
- ✅ Prepared statements (PDO)
- ✅ Sanitización de inputs
- ✅ Validación de longitud de campos
- ✅ Protección contra slugs duplicados
- ✅ Verificación de productos asociados antes de eliminar

## 🐛 Solución de Problemas

### Error: "Column 'tipo_producto_id' doesn't exist"
**Solución:** Ejecutar el SQL de migración

### No aparecen tipos en el select
**Solución:**
1. Verificar que existan tipos activos en BD
2. Revisar consola del navegador por errores
3. Verificar permisos de API

### No se puede eliminar un tipo
**Motivo:** Tiene productos asociados
**Solución:**
1. Ir a productos
2. Cambiar tipo de esos productos
3. Luego eliminar el tipo vacío

## 📊 Estadísticas y Queries Útiles

```sql
-- Contar productos por tipo
SELECT
    tp.nombre as tipo,
    COUNT(p.id) as total_productos,
    SUM(p.activo = 1) as activos,
    SUM(p.activo = 0) as inactivos
FROM tipos_producto tp
LEFT JOIN productos p ON tp.id = p.tipo_producto_id
GROUP BY tp.id
ORDER BY tp.orden;

-- Productos sin tipo asignado
SELECT id, nombre, categoria
FROM productos
WHERE tipo_producto_id IS NULL;

-- Tipos más populares (por cantidad de productos)
SELECT
    tp.nombre,
    COUNT(p.id) as total
FROM tipos_producto tp
INNER JOIN productos p ON tp.id = p.tipo_producto_id
GROUP BY tp.id
ORDER BY total DESC;
```

## 🚀 Próximas Mejoras Sugeridas

1. **Filtros en Tienda Pública**
   - Botones de filtro por tipo
   - URL amigables (/tienda/flores-de-bach)
   - Contador de productos por tipo

2. **Imágenes por Tipo**
   - Imagen representativa de cada tipo
   - Banner en página de tipo

3. **SEO**
   - Meta tags por tipo
   - Páginas dedicadas por tipo
   - Breadcrumbs

4. **Analytics**
   - Productos más vistos por tipo
   - Ventas por tipo de producto

## 📝 Notas Técnicas

- **Slugs:** Generados automáticamente desde el nombre
- **Orden:** Campo numérico para ordenar tipos en tienda
- **Cascade:** Al eliminar tipo, productos quedan con NULL (no se eliminan)
- **Validación:** Nombre único no enforced en BD, pero slug sí

## 👨‍💻 Mantenimiento

### Backup Recomendado:

```bash
# Antes de modificar tipos
mysqldump -u usuario -p floreselnath tipos_producto productos > backup_tipos_$(date +%Y%m%d).sql
```

### Logs:

Los errores se registran en:
- PHP error_log del servidor
- Consola del navegador (JavaScript)
- Respuestas JSON de API

---

**Versión:** 1.0
**Fecha:** 2026-01-05
**Autor:** Claude Code
**Proyecto:** FloresElnath - Terapias Complementarias
