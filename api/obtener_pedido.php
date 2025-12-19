<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $numeroPedido = $_GET['numero'] ?? null;

    if (!$numeroPedido) {
        throw new Exception('Número de pedido no proporcionado');
    }

    $pdo = getDBConnection();

    // Obtener información del pedido
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE numero_pedido = ?");
    $stmt->execute([$numeroPedido]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        throw new Exception('Pedido no encontrado');
    }

    // Obtener items del pedido
    $stmt = $pdo->prepare("
        SELECT * FROM detalle_pedidos
        WHERE pedido_id = ?
    ");
    $stmt->execute([$pedido['id']]);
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
