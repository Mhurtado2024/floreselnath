<?php
/**
 * Configuración de Google Maps API
 *
 * Para obtener tu API Key:
 * 1. Ve a https://console.cloud.google.com/
 * 2. Crea un nuevo proyecto o selecciona uno existente
 * 3. Habilita "Places API" y "Maps JavaScript API"
 * 4. Ve a "Credenciales" y crea una API Key
 * 5. Restringe la API Key a tu dominio para seguridad
 * 6. Reemplaza 'TU_GOOGLE_MAPS_API_KEY' con tu clave real
 */

// IMPORTANTE: Reemplaza esto con tu API Key real de Google Maps
define('GOOGLE_MAPS_API_KEY', 'TU_GOOGLE_MAPS_API_KEY');

/**
 * Función para obtener la API key
 */
function getGoogleMapsApiKey() {
    return GOOGLE_MAPS_API_KEY;
}
?>
