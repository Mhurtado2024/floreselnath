<?php
/**
 * Configuración de headers de seguridad HTTP
 * Incluir este archivo al inicio de cada página
 */

// Prevenir clickjacking
header("X-Frame-Options: SAMEORIGIN");

// Prevenir MIME sniffing
header("X-Content-Type-Options: nosniff");

// Habilitar protección XSS del navegador
header("X-XSS-Protection: 1; mode=block");

// Política de referrer (no enviar URL completa a sitios externos)
header("Referrer-Policy: strict-origin-when-cross-origin");

// Política de permisos (desactivar APIs peligrosas)
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");

// Content Security Policy (CSP) - Ajustada para el sitio
// Permite scripts inline necesarios para Bootstrap y el sitio
header("Content-Security-Policy: " .
    "default-src 'self'; " .
    "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://www.googletagmanager.com https://www.google-analytics.com https://sdk.mercadopago.com; " .
    "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; " .
    "font-src 'self' https://cdn.jsdelivr.net https://fonts.gstatic.com; " .
    "img-src 'self' data: https: blob:; " .
    "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://sdk.mercadopago.com; " .
    "connect-src 'self' https://www.google-analytics.com https://api.mercadopago.com; " .
    "object-src 'none'; " .
    "base-uri 'self'; " .
    "form-action 'self';"
);

// HSTS - Forzar HTTPS (solo en producción)
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
}

// Prevenir que el navegador adivine el tipo de contenido
header("X-Permitted-Cross-Domain-Policies: none");
?>
