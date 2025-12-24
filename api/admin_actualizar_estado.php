<?php
ob_start(); // Capturar cualquier output accidental
require_once '../config/session.php';
require_once '../config/database.php';
ob_end_clean(); // Limpiar el buffer

header('Content-Type: application/json');

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $pedidoId = $input['pedido_id'] ?? null;
    $nuevoEstado = $input['nuevo_estado'] ?? null;

    if (!$pedidoId || !$nuevoEstado) {
        throw new Exception('Datos incompletos');
    }

    // Validar estado
    $estadosValidos = ['pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado'];
    if (!in_array($nuevoEstado, $estadosValidos)) {
        throw new Exception('Estado no válido');
    }

    $pdo = getDBConnection();

    // Actualizar estado
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->execute([$nuevoEstado, $pedidoId]);

    echo json_encode([
        'success' => true,
        'message' => 'Estado actualizado correctamente'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
