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
    $pedidoId = $_GET['id'] ?? null;

    if (!$pedidoId) {
        throw new Exception('ID de pedido no proporcionado');
    }

    $pdo = getDBConnection();

    // Obtener información del pedido con región y comuna
    $stmt = $pdo->prepare("
        SELECT
            p.*,
            r.nombre as region_nombre,
            c.nombre as comuna_nombre
        FROM pedidos p
        LEFT JOIN regiones r ON p.region_id = r.id
        LEFT JOIN comunas c ON p.comuna_id = c.id
        WHERE p.id = ?
    ");
    $stmt->execute([$pedidoId]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        throw new Exception('Pedido no encontrado');
    }

    // Obtener items del pedido
    $stmt = $pdo->prepare("SELECT * FROM detalle_pedidos WHERE pedido_id = ?");
    $stmt->execute([$pedidoId]);
    $items = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'pedido' => $pedido,
        'items' => $items
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
