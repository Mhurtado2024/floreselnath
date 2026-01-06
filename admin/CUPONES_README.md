# 🎟️ Módulo de Gestión de Cupones - Panel de Administración

## 📋 Descripción

El módulo de cupones permite administrar cupones de descuento para los clientes de Flores Elnath. Incluye creación manual, seguimiento de uso, y estadísticas detalladas.

## 🚀 Acceso

- **URL**: `http://tudominio.com/admin/cupones.php`
- **Requiere**: Autenticación de administrador

## ✨ Funcionalidades

### 1. Dashboard de Estadísticas

El panel principal muestra 4 métricas clave:

- **Cupones Activos**: Cupones válidos y sin usar
- **Cupones Usados**: Total de cupones ya utilizados
- **Por Expirar (7 días)**: Cupones que expiran en los próximos 7 días
- **Descuentos Aplicados**: Suma total de descuentos otorgados

### 2. Filtros de Búsqueda

**Por Estado:**
- Todos
- Activos (válidos y sin usar)
- Usados (ya aplicados en compras)
- Expirados (vencidos sin usar)

**Por Tipo:**
- Todos
- Registro (creados automáticamente al registrarse)
- Promoción (campañas especiales)
- Manual (creados por el administrador)

**Búsqueda de texto:**
- Por código de cupón
- Por email del usuario
- Por nombre del usuario

### 3. Crear Cupón Manual

**Campos requeridos:**

1. **Usuario (Email)**: Email del usuario registrado
   - Debe existir en la base de datos
   - Debe estar activo

2. **Código del Cupón**:
   - Máximo 20 caracteres
   - Se convierte automáticamente a mayúsculas
   - Debe ser único
   - Botón "Generar" crea código aleatorio

3. **Descuento (%)**:
   - Entre 1% y 100%
   - Por defecto: 10%

4. **Días de Vigencia**:
   - Entre 1 y 365 días
   - Por defecto: 30 días

5. **Tipo**:
   - Manual
   - Promoción

**Ejemplo de creación:**
```
Email: cliente@example.com
Código: ELNATH2025
Descuento: 15%
Días de Vigencia: 60
Tipo: Promoción
```

### 4. Ver Detalles de Cupón

Al hacer clic en el ícono 👁️ (ojo) se muestra información completa:

- Código del cupón
- Estado actual
- Datos del usuario
- Tipo de cupón
- Porcentaje de descuento
- Días restantes de vigencia
- Fechas de creación y expiración
- Si fue usado: fecha de uso y ID de pedido
- Recordatorios enviados (15, 7 y 2 días)

### 5. Desactivar Cupón

- Solo cupones activos no usados pueden desactivarse
- Botón con ícono ❌ en la tabla
- Requiere confirmación
- Acción irreversible

### 6. Desactivar Cupones Expirados

- Botón en la barra superior
- Desactiva TODOS los cupones expirados de una vez
- Muestra cantidad de cupones afectados
- Útil para limpieza masiva

## 📊 Tabla de Cupones

### Columnas:

1. **ID**: Identificador único
2. **Código**: Código del cupón (clickeable para copiar)
3. **Usuario**: Nombre y email del propietario
4. **Tipo**: Badge de color según tipo
5. **Descuento**: Porcentaje
6. **Creación**: Fecha y hora de creación
7. **Expiración**: Fecha y hora de vencimiento
8. **Estado**: Badge de color:
   - 🟢 Activo (verde)
   - 🔵 Usado (azul)
   - 🔴 Expirado (rojo)
   - ⚫ Desactivado (gris)
9. **Acciones**: Botones de Ver y Desactivar

## 🔧 API Endpoints

El módulo utiliza `/admin/api/cupones.php`:

### GET - Listar Cupones
```
GET /admin/api/cupones.php?estado=activos&tipo=todos
```

**Parámetros:**
- `estado`: todos|activos|usados|expirados
- `tipo`: todos|registro|promocion|manual

**Respuesta exitosa:**
```json
{
  "success": true,
  "cupones": [
    {
      "id": 1,
      "codigo": "BIENVENIDA12345",
      "user_id": 5,
      "nombre_usuario": "Juan Pérez",
      "email_usuario": "juan@example.com",
      "tipo": "registro",
      "descuento_porcentaje": "10.00",
      "fecha_creacion": "2025-01-06 10:00:00",
      "fecha_expiracion": "2025-02-05 10:00:00",
      "usado": 0,
      "activo": 1,
      ...
    }
  ]
}
```

### POST - Crear Cupón
```json
{
  "accion": "crear",
  "email": "cliente@example.com",
  "codigo": "PROMO2025",
  "descuento": 15,
  "diasVigencia": 30,
  "tipo": "promocion"
}
```

### POST - Desactivar Cupón
```json
{
  "accion": "desactivar",
  "cupon_id": 5
}
```

### POST - Desactivar Expirados
```json
{
  "accion": "desactivar_expirados"
}
```

## 🎨 Estilos y UX

- **Tarjetas de estadísticas**: Con efecto hover que eleva la tarjeta
- **Badges de colores**: Identificación visual rápida de estados
- **Tabla responsiva**: Se adapta a diferentes tamaños de pantalla
- **Modales de Bootstrap**: Para crear cupones y ver detalles
- **Filtros en tiempo real**: La búsqueda funciona mientras escribes
- **Iconos intuitivos**: Bootstrap Icons para todas las acciones

## 🔒 Seguridad

- ✅ Requiere autenticación de administrador
- ✅ Validación de permisos en cada solicitud
- ✅ Validación de datos en frontend y backend
- ✅ Códigos de cupón únicos (verificación en BD)
- ✅ Protección contra inyección SQL (PDO prepared statements)
- ✅ Límite de 500 cupones en listado (performance)

## 🐛 Solución de Problemas

### Error: "Usuario no encontrado o inactivo"
- Verifica que el email existe en la tabla `usuarios`
- Verifica que el usuario tenga `activo = 1`

### Error: "El código ya existe"
- El código debe ser único
- Usa el botón "Generar" para crear uno automático

### No se cargan los cupones
1. Verifica que la sesión de admin esté activa
2. Abre la consola del navegador (F12) para ver errores
3. Verifica que el archivo `/admin/api/cupones.php` existe

### La tabla no existe
- Ejecuta: `http://localhost/floreselnath/admin/verificar_cupones_db.php`
- O ejecuta el SQL en `sql/create_cupones_table.sql`

## 📝 Notas Importantes

1. **Cupones automáticos**: Los cupones de bienvenida se crean automáticamente al registrar usuarios (ver `config/cupones.php`)

2. **Recordatorios**: El sistema tiene configurado envío de recordatorios a los 15, 7 y 2 días antes de expirar (requiere cron configurado)

3. **Límite de resultados**: La tabla muestra máximo 500 cupones por consulta

4. **Ordenamiento**: Los cupones se ordenan por fecha de creación (más recientes primero)

5. **Integración con checkout**: Para que los cupones funcionen en el proceso de compra, debe estar implementada la integración en `carrito.php` y el checkout

## 🔄 Actualizaciones Futuras Sugeridas

- [ ] Exportar cupones a Excel/CSV
- [ ] Cupones de uso múltiple
- [ ] Cupones con monto fijo de descuento
- [ ] Cupones por categoría de producto
- [ ] Gráficas de uso de cupones en el tiempo
- [ ] Notificaciones push cuando se usa un cupón

## 📞 Soporte

Para reportar bugs o sugerencias, contactar al desarrollador del sistema.

---

✅ **Módulo completado y funcional** - Enero 2026
