<?php
ob_start(); // Capturar cualquier output accidental
require_once '../config/session.php';
require_once '../config/stored_procedures.php';
ob_end_clean(); // Limpiar el buffer

header('Content-Type: application/json');

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    $sp = new StoredProcedures();

    // Obtener filtros
    $estado = $_GET['estado'] ?? '';
    $busqueda = $_GET['busqueda'] ?? '';

    // Obtener pedidos usando procedimiento almacenado
    $pedidos = $sp->adminObtenerPedidos($estado, $busqueda);
    if (!is_array($pedidos)) {
        $pedidos = [];
    }

    // Obtener estadísticas usando procedimiento almacenado
    $statsData = $sp->adminDashboardEstadisticas();

    $stats = [
        'pendientes' => isset($statsData['pendientes']) ? (int)$statsData['pendientes'] : 0,
        'confirmados' => isset($statsData['confirmados']) ? (int)$statsData['confirmados'] : 0,
        'total' => isset($statsData['total_pedidos']) ? (int)$statsData['total_pedidos'] : 0
    ];

    echo json_encode([
        'success' => true,
        'pedidos' => $pedidos,
        'estadisticas' => $stats
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener pedidos: ' . $e->getMessage()
    ]);
}
?>
