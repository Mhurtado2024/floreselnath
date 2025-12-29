# Gestión de Terapias - Panel de Administración

## ✅ Sistema Instalado y Funcionando

La tabla de terapias ya está configurada con todas las terapias y sus precios correctos.

## Acceso al Panel

1. Ve a: `https://terapiascomplementariaselnath.cl/admin`
2. Inicia sesión
3. Click en **"Terapias"** en el menú

## Terapias Configuradas

| Terapia | Precio | Imagen |
|---------|--------|--------|
| Biomagnetismo | $25.000 | img/Biomagnetismo.jpg |
| Cruz de Ankh | $25.000 | img/Cruz de Ankh.jpg |
| Flores de Bach | $10.000 | img/Flores de Bach.jpg |
| Geometría Sagrada | $15.000 | img/Geometría Sagrada.jpg |
| Reiki | $20.000 | img/Reiki.jpg |
| Tameana | $25.000 | img/Tameana.jpg |

## Gestión de Terapias

### Agregar Nueva Terapia

1. En el panel de terapias, completa el formulario:
   - **Nombre** *: Nombre de la terapia
   - **Precio (CLP)** *: Precio de la sesión
   - **Descripción** *: Descripción detallada
   - **Duración**: Por defecto "1 hora"
   - **Modalidad**: Por defecto "Presencial o a distancia"
   - **Orden**: Número para ordenar (menor aparece primero)
   - **Imagen**: Sube una foto (JPG, PNG, WebP - máx 2MB)
   - **Activa**: Marca para que sea visible en el sitio

2. Click en **"Guardar"**

### Editar Terapia

1. En la tabla, click en el botón **Editar** (lápiz azul)
2. Modifica los campos necesarios
3. Si quieres cambiar la imagen, sube una nueva (la anterior se eliminará automáticamente)
4. Click en **"Guardar"**

### Eliminar Terapia

1. Click en el botón **Eliminar** (basura roja)
2. Confirma la acción
3. La terapia y su imagen se eliminarán permanentemente

⚠️ **Advertencia**: No se puede deshacer

### Activar/Desactivar

- Edita la terapia
- Marca o desmarca el checkbox **"Activa"**
- Guarda

Las terapias inactivas NO aparecen en `terapias.php`

## Campos de la Tabla

```sql
CREATE TABLE terapias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    duracion VARCHAR(100) DEFAULT '1 hora',
    modalidad VARCHAR(255) DEFAULT 'Presencial o a distancia',
    precio DECIMAL(10,2) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    orden INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
```

## Visualización en el Sitio

Las terapias activas aparecen en:
- **`/terapias.php`**: Página pública con todas las terapias
- Ordenadas por el campo `orden`
- Con precio, imagen y botón "Pagar y Reservar"

## Formatos de Imagen Recomendados

- **Formato**: JPG o PNG
- **Tamaño**: 1200x800 píxeles (horizontal)
- **Peso**: Menor a 500KB (máximo 2MB)
- **Ubicación**: Se guardan en `/img/`

## Modificar Precios

Para cambiar precios de las terapias existentes:

1. Accede al panel admin de terapias
2. Click en **Editar** en la terapia
3. Modifica el campo **Precio (CLP)**
4. Guarda

O por SQL directamente:

```sql
UPDATE terapias SET precio = 30000 WHERE nombre = 'Biomagnetismo';
UPDATE terapias SET precio = 12000 WHERE nombre = 'Flores de Bach';
```

## Solución de Problemas

### La imagen no se muestra
- Verifica que el archivo existe en `/img/`
- Verifica que el nombre de archivo sea correcto
- Verifica permisos de lectura

### La terapia no aparece en terapias.php
- Verifica que esté marcada como **Activa**
- Limpia caché del navegador
- Verifica que la consulta SQL en `terapias.php` funcione

### Error al subir imagen
- Verifica tamaño (máx 2MB)
- Verifica formato (JPG, PNG, WebP)
- Verifica que `/img/` tenga permisos de escritura

## Archivos Relacionados

- `/terapias.php` - Página pública de terapias
- `/admin/terapias.php` - Panel de administración
- `/img/` - Directorio de imágenes
- `/detalle_terapia.php` - Página de detalle (si existe)

## Estructura Simple

Este sistema usa una estructura simple y directa:
- No usa slugs
- No usa colores personalizados
- No usa iconos emoji
- Solo los campos esenciales para funcionar

Es compatible 100% con el código existente en `terapias.php`.

## Backup

Antes de hacer cambios importantes:

```sql
-- Exportar terapias
SELECT * FROM terapias INTO OUTFILE '/tmp/terapias_backup.csv'
FIELDS TERMINATED BY ',' ENCLOSED BY '"'
LINES TERMINATED BY '\n';
```

O desde phpMyAdmin: Exportar → SQL

## Notas Importantes

✅ Todas las terapias tienen precios configurados
✅ Todas las imágenes están en `/img/`
✅ El sistema es simple y funcional
✅ Compatible con el código existente
✅ No requiere configuración adicional

El panel de administración permite gestionar fácilmente todas las terapias sin tocar código ni base de datos directamente.
