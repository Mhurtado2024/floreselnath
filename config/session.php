<?php
/**
 * Configuración centralizada de sesiones PHP
 *
 * IMPORTANTE: Incluir este archivo ANTES de cualquier session_start()
 * para garantizar que las sesiones funcionen en producción
 */

// Solo configurar si la sesión no ha iniciado
if (!session_id()) {
    // Configurar directorio personalizado para sesiones
    $session_path = dirname(__DIR__) . '/tmp/sessions';

    // Crear directorio si no existe
    if (!is_dir($session_path)) {
        @mkdir($session_path, 0755, true);
    }

    // Intentar usar directorio personalizado si es escribible
    if (is_dir($session_path) && is_writable($session_path)) {
        ini_set('session.save_path', $session_path);
    }

    // Configuración de sesiones
    ini_set('session.gc_probability', 1);
    ini_set('session.gc_divisor', 100);
    ini_set('session.gc_maxlifetime', 7200); // 2 horas
    ini_set('session.cookie_lifetime', 0); // Hasta cerrar navegador
    ini_set('session.cookie_httponly', 1); // Seguridad
    ini_set('session.use_only_cookies', 1); // Solo usar cookies

    // Iniciar sesión
    session_start();
}
?>
