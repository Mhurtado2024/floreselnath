# 📹 Cómo Agregar Testimonios con Videos de Instagram

## 🎯 Paso 1: Ejecutar Script SQL

Primero, ejecuta el archivo **`agregar_video_testimonios.sql`** en phpMyAdmin para agregar las columnas necesarias:

```sql
ALTER TABLE `testimonios`
ADD COLUMN `video_url` varchar(500) DEFAULT NULL AFTER `testimonio`,
ADD COLUMN `tipo_testimonio` enum('texto','video','texto_video') DEFAULT 'texto' AFTER `video_url`;
```

---

## 📱 Paso 2: Obtener URL del Video de Instagram

### **Desde la aplicación móvil:**
1. Abre el post de Instagram que quieres compartir
2. Toca los 3 puntos (⋯) en la esquina superior derecha
3. Selecciona **"Copiar enlace"**
4. La URL se verá así: `https://www.instagram.com/p/ABC123xyz/`

### **Desde el navegador web:**
1. Abre Instagram en el navegador
2. Ve al post que quieres compartir
3. Copia la URL de la barra de direcciones
4. La URL se verá así: `https://www.instagram.com/p/ABC123xyz/`

---

## 💾 Paso 3: Agregar Testimonio con Video en la Base de Datos

Ve a phpMyAdmin y ejecuta uno de estos ejemplos:

### **Opción A: Solo Video (sin texto)**
```sql
INSERT INTO testimonios (nombre, testimonio, video_url, tipo_testimonio, aprobado)
VALUES (
    'Ana María González',
    '',
    'https://www.instagram.com/p/ABC123xyz/',
    'video',
    1
);
```

### **Opción B: Video + Texto**
```sql
INSERT INTO testimonios (nombre, testimonio, video_url, tipo_testimonio, aprobado)
VALUES (
    'Pedro Rodríguez',
    'Excelente terapia, me ayudó muchísimo con mi ansiedad. Totalmente recomendado!',
    'https://www.instagram.com/p/ABC123xyz/',
    'texto_video',
    1
);
```

### **Opción C: Solo Texto (como siempre)**
Los usuarios pueden seguir agregando testimonios normales desde el formulario web.

---

## 🎨 Cómo se Verá en la Página

### **Testimonios con video:**
- Mostrarán un ícono de cámara 🎥 en lugar del ícono de persona
- El video se incrustará en el testimonio
- Puedes tener video + texto o solo video

### **Testimonios sin video:**
- Funcionan igual que antes
- Solo muestran texto con el ícono de persona

---

## ✅ Tipos de Video Soportados

### **Instagram:**
- ✅ URLs como: `https://www.instagram.com/p/ABC123xyz/`
- ✅ Reels
- ✅ Posts con video
- ✅ IGTV

### **YouTube:**
- ✅ URLs como: `https://www.youtube.com/watch?v=ABC123`
- ✅ URLs cortas: `https://youtu.be/ABC123`

---

## 📋 Ejemplo Completo

Supongamos que tienes este video de Instagram: `https://www.instagram.com/p/C5a8b9cXyZ1/`

### **SQL para insertarlo:**
```sql
INSERT INTO testimonios (nombre, testimonio, video_url, tipo_testimonio, aprobado)
VALUES (
    'Carla Westermayer',
    'Mira mi experiencia con las Flores de Bach! Han cambiado mi vida completamente ✨',
    'https://www.instagram.com/p/C5a8b9cXyZ1/',
    'texto_video',
    1
);
```

### **Resultado en la página:**
- Se mostrará una card con:
  - Nombre: Carla Westermayer
  - Ícono de cámara de video
  - Video de Instagram embebido
  - Texto: "Mira mi experiencia..."

---

## 🔧 Parámetros de la Tabla

| Campo | Descripción | Valores |
|-------|-------------|---------|
| `nombre` | Nombre de la persona | Texto (2-100 caracteres) |
| `testimonio` | Texto del testimonio | Texto (0-1000 caracteres, puede estar vacío si es solo video) |
| `video_url` | URL del video | URL completa de Instagram o YouTube |
| `tipo_testimonio` | Tipo de testimonio | `'texto'`, `'video'`, o `'texto_video'` |
| `aprobado` | Si se muestra en la web | `0` = No, `1` = Sí |

---

## 🚀 Archivos Modificados

Para que esto funcione, debes subir estos archivos a producción:

```
✅ index.php (actualizado con soporte para videos)
✅ api/testimonios.php (actualizado para incluir video_url)
✅ agregar_video_testimonios.sql (ejecutar una sola vez)
```

---

## 💡 Tips

1. **Moderación:** Si quieres aprobar testimonios manualmente, usa `aprobado = 0` y cámbialo a `1` cuando quieras publicarlo

2. **Orden:** Los testimonios se muestran del más reciente al más antiguo

3. **Límite:** Solo se muestran los últimos 50 testimonios

4. **Responsive:** Los videos se adaptan automáticamente al tamaño de la pantalla

---

## ❓ Preguntas Frecuentes

**P: ¿Puedo agregar videos desde el formulario web?**
R: No, por ahora solo se pueden agregar videos directamente en la base de datos. El formulario web es solo para testimonios de texto.

**P: ¿El video se descarga a mi servidor?**
R: No, el video se muestra directamente desde Instagram/YouTube usando un iframe. No consume espacio en tu servidor.

**P: ¿Funcionan los Reels de Instagram?**
R: Sí, los Reels funcionan igual que los posts normales.

**P: ¿Puedo tener un testimonio solo con video, sin texto?**
R: Sí, solo deja el campo `testimonio` vacío y usa `tipo_testimonio = 'video'`.

---

¡Listo! Ahora puedes agregar testimonios con videos de Instagram a tu sitio web 🎉
