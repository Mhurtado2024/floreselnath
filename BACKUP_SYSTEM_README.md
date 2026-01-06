# Sistema de Backup Automático - FloresElnath

## Descripción General

Sistema completo de backup y restauración de base de datos accesible desde el panel de administración. Genera backups completos en formato SQL incluyendo estructura, datos, procedimientos almacenados, vistas, triggers y funciones.

---

## Archivos del Sistema

### Backend (API)

**`admin/api/backup_database.php`**
- API REST completa para gestión de backups
- Generación dinámica de SQL
- Descubrimiento automático de objetos de base de datos

### Frontend (UI)

**`admin/backup.php`**
- Interfaz de usuario en panel de administración
- Gestión visual de backups
- Integrado en menú de navegación

### Almacenamiento

**`backups/`** (directorio)
- Creado automáticamente al primer backup
- Almacena archivos `.sql` generados
- Ubicación: raíz del proyecto

---

## Funcionalidades Implementadas

### 1. Crear Backup

**Botón:** "Crear Backup Ahora"

**Proceso:**
1. Se conecta a la base de datos `skycloud_floreselnath`
2. Descubre automáticamente todos los objetos:
   - Todas las tablas con estructura y datos
   - Procedimientos almacenados (PROCEDURES)
   - Funciones (FUNCTIONS)
   - Vistas (VIEWS)
   - Triggers
3. Genera archivo SQL completo
4. Guarda en `backups/backup_skycloud_floreselnath_YYYY-MM-DD_HH-mm-ss.sql`

**Características:**
- Timestamp automático en nombre de archivo
- Desactiva FOREIGN_KEY_CHECKS durante restore
- Incluye transacciones (BEGIN/COMMIT)
- Comentarios descriptivos en SQL
- Encoding UTF-8

### 2. Listar Backups

**Vista de tabla con:**
- Nombre del archivo
- Fecha de creación
- Tamaño del archivo (auto-formateado: B, KB, MB, GB)
- Acciones disponibles

**Ordenamiento:** Descendente por fecha (más recientes primero)

### 3. Descargar Backup

**Funcionalidad:**
- Click en botón de descarga
- Descarga directa del archivo SQL
- Headers HTTP correctos para descarga
- Nombre de archivo preservado

**Uso:**
- Para guardar backup fuera del servidor
- Para compartir backup
- Para restauración manual en otro servidor

### 4. Eliminar Backup

**Funcionalidad:**
- Modal de confirmación antes de eliminar
- Muestra nombre del archivo a eliminar
- Advertencia: "Esta acción no se puede deshacer"
- Eliminación física del archivo del servidor

**Seguridad:**
- Confirmación obligatoria
- Validación de nombre de archivo (basename)
- Solo elimina archivos en directorio backups/

---

## API Endpoints

### `GET api/backup_database.php?accion=crear_backup`

**Crea nuevo backup**

**Response:**
```json
{
  "success": true,
  "message": "Backup creado exitosamente",
  "filename": "backup_skycloud_floreselnath_2026-01-05_14-30-25.sql",
  "filepath": "/path/to/backups/backup_skycloud_floreselnath_2026-01-05_14-30-25.sql",
  "size": "2.45 MB",
  "timestamp": "2026-01-05_14-30-25"
}
```

### `GET api/backup_database.php?accion=listar_backups`

**Lista todos los backups disponibles**

**Response:**
```json
{
  "success": true,
  "backups": [
    {
      "filename": "backup_skycloud_floreselnath_2026-01-05_14-30-25.sql",
      "filepath": "/path/to/file.sql",
      "size": "2.45 MB",
      "date": "2026-01-05 14:30:25",
      "timestamp": 1736089825
    }
  ]
}
```

### `GET api/backup_database.php?accion=descargar_backup&filename=xxx.sql`

**Descarga un backup específico**

**Headers:**
- Content-Type: application/sql
- Content-Disposition: attachment
- Content-Length: [tamaño]

### `POST api/backup_database.php?accion=eliminar_backup`

**Elimina un backup**

**Request Body:**
```json
{
  "filename": "backup_skycloud_floreselnath_2026-01-05_14-30-25.sql"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Backup eliminado exitosamente"
}
```

---

## Funciones Principales del Backend

### `generateBackupSQL($pdo, $dbName)`

Genera el SQL completo del backup.

**Proceso:**
1. Header con información del backup
2. Configuración MySQL (FOREIGN_KEY_CHECKS, etc.)
3. Backup de todas las tablas
4. Backup de procedimientos
5. Backup de funciones
6. Backup de vistas
7. Backup de triggers
8. Footer (COMMIT, restore checks)

### `backupTable($pdo, $dbName, $table)`

Genera backup de una tabla específica.

**Incluye:**
- DROP TABLE IF EXISTS
- CREATE TABLE (estructura completa)
- INSERT INTO para cada registro
- Quotes correctos para valores NULL y strings
- Contador de registros en comentario

### `backupProcedures($pdo, $dbName)`

Genera backup de procedimientos almacenados.

**Características:**
- Usa DELIMITER $$ para procedimientos
- DROP PROCEDURE IF EXISTS
- Maneja DEFINER correctamente
- Preserva lógica completa del procedimiento

### `backupFunctions($pdo, $dbName)`

Similar a procedimientos, pero para funciones.

### `backupViews($pdo, $dbName)`

Backup de vistas.

**Incluye:**
- DROP VIEW IF EXISTS
- CREATE VIEW completo
- Preserva definición de SELECT

### `backupTriggers($pdo, $dbName)`

Backup de triggers.

**Características:**
- Asocia trigger con su tabla
- Usa DELIMITER $$
- DROP TRIGGER IF EXISTS
- SQL Original Statement completo

---

## Cómo Usar

### Crear un Backup:

1. Ir a **Panel Admin** → **Backup**
2. Click en **"Crear Backup Ahora"**
3. Esperar confirmación (modal con información del archivo)
4. El backup aparece automáticamente en la lista

### Descargar un Backup:

1. En la tabla de backups
2. Click en botón verde de descarga (icono download)
3. El archivo se descarga al equipo local

### Eliminar un Backup:

1. En la tabla de backups
2. Click en botón rojo de eliminar (icono trash)
3. Confirmar en el modal
4. El backup se elimina del servidor

---

## Restaurar un Backup

### Opción 1: phpMyAdmin (Recomendado)

1. Descargar el backup desde el panel admin
2. Abrir phpMyAdmin
3. Seleccionar base de datos `skycloud_floreselnath`
4. Ir a pestaña **"Importar"**
5. Seleccionar archivo SQL descargado
6. Click **"Continuar"**
7. Esperar a que complete la importación

### Opción 2: MySQL CLI

```bash
mysql -u usuario -p skycloud_floreselnath < backup_skycloud_floreselnath_2026-01-05_14-30-25.sql
```

### Opción 3: Restauración a Nueva Base de Datos

Para crear una base de datos nueva desde un backup:

1. Crear base de datos:
```sql
CREATE DATABASE skycloud_floreselnath_restaurada
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

2. Importar backup:
```bash
mysql -u usuario -p skycloud_floreselnath_restaurada < backup.sql
```

---

## Seguridad

### Autenticación
- ✅ Solo administradores autenticados pueden acceder
- ✅ Validación de sesión en cada request
- ✅ HTTP 401 si no está autenticado

### Validación de Inputs
- ✅ Validación de nombres de archivo (basename)
- ✅ Solo permite archivos con patrón `backup_*.sql`
- ✅ Path traversal prevention

### Protección de Archivos
- ✅ Directorio backups/ fuera de web root (recomendado)
- ✅ Validación de existencia de archivo antes de operar
- ✅ Headers correctos para descarga

### SQL Injection
- ✅ Prepared statements en todas las queries
- ✅ PDO::quote() para valores dinámicos
- ✅ Sanitización de nombres de tablas/objetos

---

## Ventajas del Sistema

### 1. Completamente Automático
- No requiere intervención manual
- Descubre automáticamente nuevos objetos de BD
- Future-proof: funciona con cambios futuros

### 2. Backup Completo
- Tablas + Datos
- Procedimientos almacenados
- Funciones
- Vistas
- Triggers
- Todo lo necesario para restauración completa

### 3. Fácil de Usar
- Interfaz visual intuitiva
- Un solo click para crear backup
- Descarga directa
- No requiere conocimientos técnicos

### 4. Seguro
- Autenticación requerida
- Validaciones en backend
- Archivos protegidos

### 5. Compatible
- Archivos SQL estándar
- Compatible con phpMyAdmin
- Compatible con MySQL CLI
- Portable entre servidores

---

## Mantenimiento

### Limpieza de Backups Antiguos

**Manual:**
1. Ir a panel de backup
2. Eliminar backups antiguos uno por uno

**Automático (futuro):**
Podría implementarse:
- Rotación automática (mantener últimos N backups)
- Eliminación por antigüedad (> 30 días)
- Compresión GZIP para ahorrar espacio

### Monitoreo de Espacio en Disco

Los backups pueden ocupar espacio considerable:
- Verificar regularmente el tamaño de `backups/`
- Mover backups antiguos a almacenamiento externo
- Considerar compresión para backups antiguos

### Backup Fuera del Servidor

**Recomendación:**
Descargar backups periódicamente a:
- Almacenamiento local
- Google Drive / Dropbox
- Otro servidor
- Servicio de backup en la nube

---

## Solución de Problemas

### Error: "No autorizado"
**Causa:** Sesión expirada o no autenticado
**Solución:** Volver a iniciar sesión en el panel admin

### Error: "Error al guardar el archivo de backup"
**Causa:** Permisos insuficientes en directorio backups/
**Solución:**
```bash
chmod 755 backups/
chown www-data:www-data backups/
```

### Error: "Archivo de backup no encontrado"
**Causa:** Archivo eliminado o movido manualmente
**Solución:** Refrescar lista de backups

### Backup muy lento o timeout
**Causa:** Base de datos muy grande
**Solución:**
- Aumentar max_execution_time en php.ini
- Considerar backup por partes
- Usar mysqldump directamente desde servidor

### No se crea el directorio backups/
**Causa:** Permisos insuficientes
**Solución:**
```bash
mkdir backups
chmod 755 backups
```

---

## Queries Útiles

### Verificar tamaño de la base de datos:
```sql
SELECT
    table_schema as 'Database',
    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as 'Size (MB)'
FROM information_schema.TABLES
WHERE table_schema = 'skycloud_floreselnath'
GROUP BY table_schema;
```

### Ver todos los objetos de la base de datos:
```sql
-- Tablas
SELECT TABLE_NAME FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'skycloud_floreselnath' AND TABLE_TYPE = 'BASE TABLE';

-- Procedimientos
SELECT ROUTINE_NAME FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'skycloud_floreselnath' AND ROUTINE_TYPE = 'PROCEDURE';

-- Funciones
SELECT ROUTINE_NAME FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'skycloud_floreselnath' AND ROUTINE_TYPE = 'FUNCTION';

-- Vistas
SELECT TABLE_NAME FROM information_schema.VIEWS
WHERE TABLE_SCHEMA = 'skycloud_floreselnath';

-- Triggers
SELECT TRIGGER_NAME, EVENT_OBJECT_TABLE FROM information_schema.TRIGGERS
WHERE TRIGGER_SCHEMA = 'skycloud_floreselnath';
```

---

## Mejoras Futuras Sugeridas

1. **Backup Programado**
   - Cron job diario/semanal
   - Configuración de horario desde panel
   - Notificaciones por email

2. **Compresión GZIP**
   - Reducir tamaño de archivos
   - Descompresión automática al restaurar
   - Ahorro de espacio en disco

3. **Restauración Desde Panel**
   - Upload de archivo SQL
   - Restauración con un click
   - Preview antes de restaurar

4. **Backup Incremental**
   - Solo cambios desde último backup
   - Menor tiempo de generación
   - Menor espacio ocupado

5. **Almacenamiento en la Nube**
   - Upload automático a Google Drive
   - Backup a AWS S3
   - FTP a servidor externo

6. **Historial de Backups**
   - Registro de cuándo se creó cada backup
   - Quién lo creó (usuario admin)
   - Notas/comentarios por backup

7. **Comparación de Backups**
   - Diff entre dos backups
   - Ver qué cambió entre fechas
   - Útil para debugging

---

## Notas Técnicas

### Formato de Nombre de Archivo
```
backup_[nombre_bd]_[YYYY-MM-DD]_[HH-mm-ss].sql
```

Ejemplo:
```
backup_skycloud_floreselnath_2026-01-05_14-30-25.sql
```

### Headers SQL Generados
```sql
-- ============================================
-- BACKUP AUTOMÁTICO DE BASE DE DATOS
-- Base de datos: skycloud_floreselnath
-- Fecha: 2026-01-05 14:30:25
-- Generado automáticamente por FloresElnath
-- ============================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
```

### Encoding
- UTF-8 (utf8mb4_unicode_ci)
- Compatible con caracteres especiales españoles
- Emojis soportados

---

## Conclusión

El sistema de backup automático proporciona una solución completa y fácil de usar para proteger los datos de FloresElnath. Con un solo click, se puede crear un respaldo completo de toda la base de datos, incluyendo no solo los datos sino también toda la lógica de negocio (procedimientos, triggers, etc.).

**Recomendación:** Crear backups regularmente, especialmente antes de:
- Cambios importantes en la estructura de BD
- Actualizaciones de código
- Migraciones de datos
- Despliegues a producción

---

**Versión:** 1.0
**Fecha:** 2026-01-05
**Autor:** Claude Code
**Proyecto:** FloresElnath - Terapias Complementarias
