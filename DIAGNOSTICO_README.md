# 🔍 Archivos de Diagnóstico - Guía de Uso

## 📋 Resumen

Este proyecto incluye **2 archivos de diagnóstico** con diferentes propósitos:

| Archivo | Uso | Seguridad | Información Mostrada |
|---------|-----|-----------|---------------------|
| `diagnostico_sistema.php` | **DESARROLLO LOCAL** | Ninguna | Completa y detallada |
| `diagnostico_produccion.php` | **SERVIDOR PRODUCCIÓN** | Alta | Limitada y segura |

---

## 🖥️ 1. diagnostico_sistema.php - DESARROLLO

### ✅ Usar cuando:
- Estás desarrollando en `localhost`
- Necesitas información detallada de errores
- Quieres ver todos los procedimientos almacenados
- Necesitas probar datos de muestra
- Estás depurando problemas

### 📊 Características:
- ✅ Muestra errores SQL completos
- ✅ Lista todos los 25+ procedimientos almacenados
- ✅ Muestra datos de productos, pedidos, configuración
- ✅ Tests detallados con JSON de respuesta
- ✅ 10 secciones completas de diagnóstico
- ✅ Acordeones con información expandible
- ✅ Tabs con datos de muestra
- ⚠️ **SIN protección por contraseña**
- ⚠️ **Muestra información sensible**

### 🚨 NUNCA usar en producción:
```
❌ http://tudominio.com/diagnostico_sistema.php  ❌
```

**Motivos:**
1. No tiene autenticación
2. Expone estructura de base de datos
3. Muestra credenciales (host, usuario, etc.)
4. Lista todos los procedimientos almacenados
5. Muestra datos de clientes y pedidos
6. Expone errores SQL detallados

---

## 🔒 2. diagnostico_produccion.php - PRODUCCIÓN

### ✅ Usar cuando:
- El sitio está en un servidor público
- Necesitas verificar que todo funcione bien
- Quieres monitorear el estado del sistema
- Necesitas diagnosticar problemas en vivo

### 🛡️ Características de Seguridad:

#### 1. **Autenticación por Contraseña**
```php
define('DIAGNOSTICO_PASSWORD', 'TU_CLAVE_SUPER_SEGURA_AQUI');
```

**IMPORTANTE:** Cambia esta contraseña antes de subir a producción:
```php
// ❌ MAL - No cambies esto:
define('DIAGNOSTICO_PASSWORD', 'TU_CLAVE_SUPER_SEGURA_AQUI');

// ✅ BIEN - Usa una contraseña fuerte:
define('DIAGNOSTICO_PASSWORD', 'X9k#mP2$vL8@qR5!');
```

#### 2. **Restricción por IP (Opcional)**
```php
define('DIAGNOSTICO_IP_PERMITIDA', ''); // Dejar vacío para permitir cualquier IP
// O especificar tu IP:
define('DIAGNOSTICO_IP_PERMITIDA', '203.0.113.45');
```

#### 3. **Ocultación de Datos Sensibles**
```
✅ NO muestra credenciales de BD
✅ NO muestra errores SQL detallados
✅ NO muestra datos de clientes
✅ NO lista todos los procedimientos (solo críticos)
```

#### 4. **Sistema de Logging**
```php
// Registra todos los accesos en el log de PHP
error_log("Diagnóstico accedido desde IP: {$_SERVER['REMOTE_ADDR']}");
```

#### 5. **Información Limitada**
Solo muestra:
- ✅ Extensiones PHP críticas (5 en lugar de 8)
- ✅ Tablas principales (6 en lugar de 7)
- ✅ Procedimientos críticos (4 en lugar de 25)
- ✅ Tests funcionales básicos
- ✅ Archivos API críticos (4 en lugar de 10)

---

## 🚀 Configuración para Producción

### Paso 1: Cambiar la Contraseña

Edita `diagnostico_produccion.php` línea 8:

```php
define('DIAGNOSTICO_PASSWORD', 'MiClaveSuperSegura2024!');
```

**Genera una contraseña segura:**
- Mínimo 12 caracteres
- Mayúsculas, minúsculas, números, símbolos
- No uses palabras del diccionario
- Herramienta: https://www.lastpass.com/es/features/password-generator

### Paso 2: (Opcional) Restringir por IP

Si siempre accedes desde la misma IP:

```php
define('DIAGNOSTICO_IP_PERMITIDA', '190.45.123.45'); // Tu IP pública
```

Para conocer tu IP: https://www.whatismyip.com/

### Paso 3: Subir a Producción

```bash
# Subir solo el archivo de producción
scp diagnostico_produccion.php usuario@servidor:/ruta/web/

# NO subir el de desarrollo
# ❌ diagnostico_sistema.php
```

### Paso 4: Acceder

```
https://tudominio.com/diagnostico_produccion.php
```

Se te pedirá la contraseña que configuraste.

---

## 📋 Comparación Detallada

### Información Mostrada:

| Característica | Desarrollo | Producción |
|----------------|-----------|-----------|
| **Credenciales BD** | ✅ Muestra todo | ❌ Ocultas |
| **Host BD** | ✅ Visible | ❌ Oculto |
| **Usuario BD** | ✅ Visible | ❌ Oculto |
| **Errores SQL** | ✅ Detallados | ❌ Solo en logs |
| **Procedimientos** | ✅ Todos (25+) | ⚠️ Solo críticos (4) |
| **Datos de Productos** | ✅ Sí (5 productos) | ❌ No |
| **Datos de Pedidos** | ✅ Sí (5 pedidos) | ❌ No |
| **Datos de Config** | ✅ Sí (todos) | ❌ No |
| **Tests Detallados** | ✅ JSON completo | ⚠️ Solo resumen |
| **Autenticación** | ❌ No | ✅ Contraseña |
| **Logging** | ❌ No | ✅ Registra accesos |

### Tests Realizados:

| Test | Desarrollo | Producción |
|------|-----------|-----------|
| Extensiones PHP | 8 extensiones | 5 críticas |
| Tablas BD | 7 tablas | 6 principales |
| Procedimientos | 25+ procedimientos | 4 críticos |
| Vistas | 2 vistas | ❌ No verifica |
| Triggers | 2 triggers | ❌ No verifica |
| Tests SP | 3 tests detallados | 3 tests básicos |
| Archivos API | 10 archivos | 4 críticos |

---

## ⚠️ Recomendaciones de Seguridad

### Para DESARROLLO (localhost):
```
✅ Usa diagnostico_sistema.php
✅ No lo subas a producción
✅ Elimínalo antes del deploy
```

### Para PRODUCCIÓN:
```
✅ Usa diagnostico_produccion.php
✅ Cambia la contraseña
✅ Considera restricción por IP
✅ Elimínalo después de diagnosticar
✅ O muévelo a carpeta protegida
```

### Mejor Práctica:
```bash
# Renombrar el archivo en producción
diagnostico_produccion.php → diag_x93k2m.php

# O moverlo a carpeta protegida
/admin/tools/diagnostico.php
```

---

## 🔐 Qué Hacer Después de Diagnosticar

1. **Revisa los logs del servidor:**
   ```bash
   tail -f /var/log/php_errors.log
   ```

2. **Elimina el archivo si ya no lo necesitas:**
   ```bash
   rm diagnostico_produccion.php
   ```

3. **O protégelo con .htaccess:**
   ```apache
   <Files "diagnostico_produccion.php">
       Require ip 190.45.123.45
   </Files>
   ```

4. **Cambia la contraseña periódicamente**

---

## 📝 Ejemplo de Uso

### Escenario: Problema en Producción

```
1. Cliente reporta: "No se cargan los productos"

2. Acceder a: https://mitienda.com/diagnostico_produccion.php

3. Ingresar contraseña

4. Revisar sección "6. Test Funcional"
   - ¿Productos activos: 0? → Problema con BD
   - ¿Error al obtener productos? → Problema con SP

5. Revisar sección "5. Procedimientos Almacenados"
   - ¿sp_obtener_productos falta? → Ejecutar SQL

6. Solucionar el problema

7. Recargar diagnóstico para verificar

8. Cerrar sesión
```

---

## 🎯 Resumen Rápido

| Acción | Archivo a Usar |
|--------|----------------|
| Desarrollo local | `diagnostico_sistema.php` |
| Servidor de pruebas | `diagnostico_produccion.php` |
| Producción | `diagnostico_produccion.php` |
| Mostrar a cliente | ❌ Ninguno |
| Depurar errores locales | `diagnostico_sistema.php` |
| Verificar deploy | `diagnostico_produccion.php` |

---

## 🆘 Problemas Comunes

### "No puedo acceder al diagnóstico"
- Verifica la contraseña
- Revisa restricción de IP
- Verifica permisos del archivo (644)

### "Muestra error de BD"
- Verifica `config/database.php`
- Revisa credenciales en producción
- Verifica que MySQL esté corriendo

### "Tests fallan en producción"
- Ejecuta `procedimientos_almacenados.sql`
- Verifica permisos de usuario BD
- Revisa logs de MySQL

---

**Estado Actual:**
- ✅ `diagnostico_sistema.php` - Listo para desarrollo (**ACTUALIZADO 2025-12-29**)
- ✅ `diagnostico_produccion.php` - Listo para producción (**ACTUALIZADO 2025-12-29**)
- ✅ `diagnostico.php` - Diagnóstico básico rápido (proteger en producción)

## 📋 Novedades - Actualización 2025-12-29

### Nuevas Verificaciones Agregadas:

#### ✅ Variables de Entorno (.env)
- Verifica existencia del archivo `.env`
- Comprueba configuración de variables críticas: `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_CHARSET`
- **diagnostico_sistema.php**: Muestra valores (oculta contraseña)
- **diagnostico_produccion.php**: Solo verifica existencia

#### ✅ Tablas de Seguridad
- `usuarios_admin` - Sistema de autenticación con bcrypt
- `carrusel` - Carruseles administrables
- `carrusel_secciones_config` - Control de carruseles por sección

#### ✅ Archivos de Seguridad
- `config/env.php` - Cargador de variables de entorno
- `config/csrf.php` - Protección contra CSRF
- `config/security_headers.php` - Headers HTTP de seguridad
- `config/admin_auth.php` - Autenticación centralizada
- `.htaccess` - Configuración Apache con headers de seguridad

#### ✅ Protecciones en .htaccess
- `X-Frame-Options` - Anti-clickjacking
- `X-Content-Type-Options` - Prevención MIME sniffing
- `Content-Security-Policy` - Política de seguridad de contenido
- Protección archivo `.env` - Bloquea acceso público

### Diferencias Clave:

| Aspecto | diagnostico.php | diagnostico_sistema.php | diagnostico_produccion.php |
|---------|----------------|-------------------------|---------------------------|
| **Protección** | ❌ Sin contraseña | ❌ Sin contraseña | ✅ Con contraseña |
| **Datos sensibles** | ⚠️ Muestra algunos | ✅ Muestra todos | ❌ Ocultos |
| **Nivel detalle** | Básico (7 secciones) | Completo (10+ secciones) | Moderado (10 secciones) |
| **Procedimientos** | ❌ No verifica | ✅ Todos (25+) | ⚠️ Solo críticos (4) |
| **Datos muestra** | ❌ No muestra | ✅ Productos/pedidos | ❌ Solo conteos |
| **Uso recomendado** | Debug rápido local | Desarrollo completo | Servidor producción |

**Recuerda:** NUNCA uses el archivo de desarrollo en producción. Siempre usa el archivo de producción con contraseña cambiada.
