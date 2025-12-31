<?php
/**
 * API para validar cupones de descuento
 */

header('Content-Type: application/json');
require_once '../config/session.php';
require_once '../config/cupones.php';

// Solo permitir POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

try {
    // Obtener datos JSON
    $input = json_decode(file_get_contents('php://input'), true);
    $codigo = strtoupper(trim($input['codigo'] ?? ''));

    if (empty($codigo)) {
        echo json_encode([
            'success' => false,
            'error' => 'Por favor, ingresa un código de cupón'
        ]);
        exit;
    }

    // Verificar si el usuario está logueado
    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'success' => false,
            'error' => 'Debes iniciar sesión para usar cupones'
        ]);
        exit;
    }

    $user_id = $_SESSION['user_id'];

    // Validar el cupón
    $resultado = validarCupon($codigo, $user_id);

    if ($resultado['valido']) {
        echo json_encode([
            'success' => true,
            'descuento' => $resultado['descuento'],
            'cupon_id' => $resultado['cupon_id'],
            'codigo' => $codigo
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => $resultado['error'] ?? 'Cupón no válido'
        ]);
    }

} catch (Exception $e) {
    error_log("Error en validar_cupon.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Error al validar el cupón. Intenta nuevamente.'
    ]);
}
?>
