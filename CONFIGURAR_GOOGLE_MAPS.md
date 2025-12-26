# Configuración de Google Maps API para Autocompletado de Direcciones

Este sistema utiliza Google Maps Places API para proporcionar autocompletado automático de direcciones en el checkout.

## 📋 Requisitos

1. Cuenta de Google (Gmail)
2. Tarjeta de crédito (Google requiere validación, pero hay créditos gratuitos mensuales)

## 🚀 Pasos para Obtener tu API Key

### 1. Acceder a Google Cloud Console

1. Ve a: https://console.cloud.google.com/
2. Inicia sesión con tu cuenta de Google
3. Acepta los términos y condiciones si es tu primera vez

### 2. Crear un Nuevo Proyecto

1. Haz clic en el menú desplegable del proyecto (arriba a la izquierda)
2. Haz clic en "**Nuevo Proyecto**"
3. Nombre del proyecto: `Flores Elnath` (o el nombre que prefieras)
4. Haz clic en "**Crear**"
5. Espera unos segundos a que se cree el proyecto

### 3. Habilitar las APIs Necesarias

1. En el menú de la izquierda, ve a: **APIs y servicios** → **Biblioteca**
2. Busca y habilita estas dos APIs:
   - **Places API** (para autocompletado de direcciones)
   - **Maps JavaScript API** (para visualización de mapas)

Para cada una:
- Haz clic en la API
- Haz clic en "**Habilitar**"
- Espera a que se active

### 4. Crear una API Key

1. Ve a: **APIs y servicios** → **Credenciales**
2. Haz clic en "**+ Crear credenciales**"
3. Selecciona "**Clave de API**"
4. Se generará una API Key automáticamente
5. **COPIA LA CLAVE** (la necesitarás en el paso 6)

### 5. Restringir la API Key (IMPORTANTE para Seguridad)

1. En la ventana de la API Key recién creada, haz clic en "**RESTRINGIR CLAVE**"
2. En "**Restricciones de aplicación**":
   - Selecciona "**Referentes HTTP (sitios web)**"
   - Agrega tus dominios permitidos:
     ```
     localhost/*
     127.0.0.1/*
     tudominio.com/*
     www.tudominio.com/*
     ```

3. En "**Restricciones de API**":
   - Selecciona "**Restringir clave**"
   - Marca solo estas dos APIs:
     - Places API
     - Maps JavaScript API

4. Haz clic en "**Guardar**"

### 6. Configurar la API Key en tu Proyecto

1. Abre el archivo: `config/maps_config.php`
2. Busca esta línea:
   ```php
   define('GOOGLE_MAPS_API_KEY', 'TU_GOOGLE_MAPS_API_KEY');
   ```
3. Reemplaza `TU_GOOGLE_MAPS_API_KEY` con tu API Key real:
   ```php
   define('GOOGLE_MAPS_API_KEY', 'AIzaSyBxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
   ```
4. Guarda el archivo

## 💰 Costos y Créditos Gratuitos

Google Maps Platform ofrece:
- **$200 USD de crédito mensual GRATIS**
- El autocompletado de direcciones cuesta aproximadamente $0.017 por solicitud
- Con los $200 gratuitos puedes hacer aproximadamente **11,000 autocompletados al mes GRATIS**

### Cálculo de Uso Esperado:
- Si tienes 100 clientes al mes que usan el checkout
- Cada cliente hace ~5 búsquedas de dirección
- Total: 500 solicitudes al mes
- Costo: ~$8.50 USD
- **GRATIS con los créditos mensuales**

## ✅ Verificar que Funciona

1. Ve a tu página de checkout: `http://localhost/FloresElnath/checkout.php`
2. Selecciona "Envío a Domicilio"
3. Selecciona una región y comuna
4. En el campo "Dirección Completa", comienza a escribir una dirección
5. Deberían aparecer sugerencias automáticas de Google Maps
6. Al seleccionar una dirección, aparecerá un ✓ verde

## 🔧 Solución de Problemas

### Problema: No aparecen sugerencias
**Solución**:
- Verifica que la API Key esté correctamente configurada en `config/maps_config.php`
- Asegúrate de haber habilitado "Places API" y "Maps JavaScript API"
- Revisa la consola del navegador (F12) para ver errores

### Problema: Error "This API key is not authorized"
**Solución**:
- Verifica las restricciones de dominio en Google Cloud Console
- Asegúrate de que `localhost` esté en la lista de referentes permitidos

### Problema: Error de facturación
**Solución**:
- Google requiere una tarjeta de crédito para validación
- Ve a: **Facturación** en Google Cloud Console
- Agrega una forma de pago
- No te cobrarán si te mantienes dentro de los $200 mensuales gratuitos

## 📱 Características Implementadas

✅ **Autocompletado inteligente**
- Sugerencias en tiempo real mientras escribes
- Restringido solo a direcciones de Chile
- Validación automática de dirección existente

✅ **Indicador visual**
- ✓ Verde cuando la dirección es válida
- Campo con fondo verde claro para confirmación visual

✅ **Extracción de datos**
- Detecta automáticamente comuna y región de la dirección
- Registra la información en la consola del navegador

✅ **Experiencia de usuario**
- Placeholder descriptivo
- Ayuda contextual con iconos
- Limpieza automática de validación al editar

## 🔐 Seguridad

- ✅ API Key restringida por dominio
- ✅ API Key restringida solo a APIs necesarias
- ✅ Validación de dirección en el cliente
- ✅ Almacenamiento seguro de la API Key en archivo de configuración PHP

## 📚 Documentación Adicional

- [Google Maps Platform - Places API](https://developers.google.com/maps/documentation/places/web-service/overview)
- [Autocompletado de Places](https://developers.google.com/maps/documentation/javascript/place-autocomplete)
- [Precios de Google Maps Platform](https://mapsplatform.google.com/pricing/)

---

**¿Necesitas ayuda?** Contacta al desarrollador del sistema.
