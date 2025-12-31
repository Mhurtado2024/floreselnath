# Configuración de CRON para Recordatorios de Cupones

## 📋 Descripción

Este script se encarga de enviar recordatorios automáticos a los usuarios que tienen cupones próximos a expirar.

## ⏰ Recordatorios

El sistema envía recordatorios en los siguientes momentos:
- **15 días** antes de expirar
- **7 días** antes de expirar
- **2 días** antes de expirar

## 🔧 Configuración en Servidor Linux/Producción

### 1. Editar crontab

```bash
crontab -e
```

### 2. Agregar la siguiente línea

```bash
# Enviar recordatorios de cupones diariamente a las 9:00 AM
0 9 * * * /usr/bin/php /var/www/html/FloresElnath/cron/enviar_recordatorios_cupones.php >> /var/www/html/FloresElnath/logs/cron_cupones.log 2>&1
```

### 3. Verificar que el cron está configurado

```bash
crontab -l
```

## 💻 Prueba en Local (Windows/XAMPP)

### Opción 1: Ejecutar manualmente

```bash
cd C:\xampp\htdocs\FloresElnath\cron
php enviar_recordatorios_cupones.php
```

### Opción 2: Programar tarea en Windows

1. Abrir **Programador de Tareas** de Windows
2. Crear tarea básica
3. Nombre: "Recordatorios Cupones Elnath"
4. Desencadenador: Diariamente a las 9:00 AM
5. Acción: Iniciar programa
   - Programa: `C:\xampp\php\php.exe`
   - Argumentos: `C:\xampp\htdocs\FloresElnath\cron\enviar_recordatorios_cupones.php`

## 📊 Logs

Los resultados de cada ejecución se pueden guardar en un archivo de log:

```bash
# Crear directorio de logs si no existe
mkdir -p /var/www/html/FloresElnath/logs

# El output del cron se guardará automáticamente en:
# /var/www/html/FloresElnath/logs/cron_cupones.log
```

## 🧪 Verificar funcionamiento

Para verificar que el script funciona correctamente:

```bash
# Ejecutar manualmente
php enviar_recordatorios_cupones.php

# Deberías ver output como:
# === INICIO: Envío de recordatorios de cupones ===
# Fecha: 2025-12-30 09:00:00
#
# --- Procesando recordatorios a 15 días ---
# Cupones encontrados: 3
# Enviando a: usuario@ejemplo.com (Cupón: BIENVENIDA12345678)... ✓ Enviado
# ...
```

## 📝 Notas Importantes

1. **Horario**: Se recomienda ejecutar entre las 8:00 AM y 10:00 AM
2. **Frecuencia**: Una vez al día es suficiente
3. **Logs**: Revisar logs periódicamente para detectar errores
4. **Testing**: Probar en local antes de configurar en producción

## 🔍 Troubleshooting

### El cron no se ejecuta

```bash
# Verificar que PHP está en el PATH
which php

# Verificar permisos del script
chmod +x enviar_recordatorios_cupones.php

# Verificar logs del sistema
tail -f /var/log/syslog | grep CRON
```

### Los emails no se envían

1. Verificar configuración SMTP en `config/email.php`
2. Revisar logs de errores de PHP
3. Verificar que el servidor tiene acceso SMTP

### Cupones no se marcan como enviados

1. Verificar conexión a base de datos
2. Revisar permisos de usuario MySQL
3. Verificar que la tabla `cupones` existe
