<?php
/**
 * Validación de autenticación para el panel de administración
 * Incluir este archivo al inicio de cada API admin
 */

require_once __DIR__ . '/session.php';

/**
 * Verifica que el usuario esté autenticado como admin
 * Termina la ejecución si no lo está
 */
function verificarAdmin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'No autorizado. Debes iniciar sesión como administrador.'
        ]);
        exit;
    }

    // SEGURIDAD: Validar que la IP no haya cambiado (prevenir session hijacking)
    if (isset($_SESSION['admin_ip']) && $_SESSION['admin_ip'] !== $_SERVER['REMOTE_ADDR']) {
        session_destroy();
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Sesión inválida. Tu IP ha cambiado. Por favor, inicia sesión nuevamente.'
        ]);
        exit;
    }

    // SEGURIDAD: Validar que el user agent no haya cambiado
    if (isset($_SESSION['admin_user_agent']) && $_SESSION['admin_user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        session_destroy();
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Sesión inválida. Tu navegador ha cambiado. Por favor, inicia sesión nuevamente.'
        ]);
        exit;
    }
}

// Ejecutar verificación automáticamente
verificarAdmin();
?>
