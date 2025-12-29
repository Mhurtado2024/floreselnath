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

    // Estadísticas generales usando procedimiento almacenado
    $statsData = $sp->adminDashboardEstadisticas();

    $stats = [
        'pendientes' => isset($statsData['pendientes']) ? (int)$statsData['pendientes'] : 0,
        'confirmados' => isset($statsData['confirmados']) ? (int)$statsData['confirmados'] : 0,
        'ingresos_mes' => isset($statsData['ingresos_mes']) ? (float)$statsData['ingresos_mes'] : 0,
        'total_clientes' => isset($statsData['total_clientes']) ? (int)$statsData['total_clientes'] : 0
    ];

    // Ventas por método de pago usando procedimiento almacenado
    $metodosPago = $sp->adminMetodosPago();
    if (!is_array($metodosPago)) {
        $metodosPago = [];
    }

    // Productos más vendidos usando procedimiento almacenado
    $productosVendidos = $sp->adminProductosVendidos();
    if (!is_array($productosVendidos)) {
        $productosVendidos = [];
    }

    // Pedidos recientes usando procedimiento almacenado
    $pedidosRecientes = $sp->adminPedidosRecientes();
    if (!is_array($pedidosRecientes)) {
        $pedidosRecientes = [];
    }

    echo json_encode([
        'success' => true,
        'estadisticas' => $stats,
        'metodos_pago' => $metodosPago,
        'productos_vendidos' => $productosVendidos,
        'pedidos_recientes' => $pedidosRecientes
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al cargar dashboard: ' . $e->getMessage()
    ]);
}
