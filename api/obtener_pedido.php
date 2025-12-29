<?php
header('Content-Type: application/json');
require_once '../config/stored_procedures.php';

try {
    $numeroPedido = $_GET['numero'] ?? null;

    if (!$numeroPedido) {
        throw new Exception('Número de pedido no proporcionado');
    }

    $sp = new StoredProcedures();

    // Obtener información del pedido usando procedimiento almacenado
    $pedido = $sp->obtenerPedidoPorNumero($numeroPedido);

    if (!$pedido) {
        throw new Exception('Pedido no encontrado');
    }

    // Obtener items del pedido usando procedimiento almacenado
    $items = $sp->obtenerItemsPedido($pedido['id']);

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
