<?php
/**
 * Protección CSRF (Cross-Site Request Forgery)
 */

/**
 * Genera un token CSRF y lo guarda en sesión
 * @return string Token CSRF
 */
function generarTokenCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica que el token CSRF sea válido
 * @param string $token Token a verificar
 * @return bool True si es válido
 */
function verificarTokenCSRF($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Obtiene el token CSRF actual
 * @return string Token CSRF
 */
function obtenerTokenCSRF() {
    return $_SESSION['csrf_token'] ?? generarTokenCSRF();
}

/**
 * Genera un campo hidden con el token CSRF para formularios
 * @return string HTML del campo hidden
 */
function campoCSRF() {
    $token = generarTokenCSRF();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

/**
 * Verifica el token CSRF de una petición POST o PUT
 * Termina la ejecución si el token es inválido
 */
function validarCSRF() {
    $metodo = $_SERVER['REQUEST_METHOD'];

    // Solo validar en peticiones que modifican datos
    if (in_array($metodo, ['POST', 'PUT', 'DELETE', 'PATCH'])) {
        $token = null;

        // Obtener token según el método
        if ($metodo === 'POST') {
            $token = $_POST['csrf_token'] ?? null;
        } else {
            // Para PUT/DELETE, buscar en el body
            parse_str(file_get_contents("php://input"), $_PUT);
            $token = $_PUT['csrf_token'] ?? null;
        }

        // También aceptar token en header
        if (!$token) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        }

        if (!verificarTokenCSRF($token)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Token CSRF inválido. Por seguridad, recarga la página e intenta nuevamente.'
            ]);
            exit;
        }
    }
}
?>
