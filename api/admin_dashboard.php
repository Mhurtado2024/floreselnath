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
        'pendientes' => $statsData['pendientes'] ?? 0,
        'confirmados' => $statsData['confirmados'] ?? 0,
        'ingresos_mes' => $statsData['ingresos_mes'] ?? 0,
        'total_clientes' => $statsData['total_clientes'] ?? 0
    ];

    // Ventas por método de pago usando procedimiento almacenado
    $metodosPago = $sp->adminMetodosPago();

    // Productos más vendidos usando procedimiento almacenado
    $productosVendidos = $sp->adminProductosVendidos();

    // Pedidos recientes usando procedimiento almacenado
    $pedidosRecientes = $sp->adminPedidosRecientes();

    echo json_encode([
        'success' => true,
        'estadisticas' => $stats,
        'metodos_pago' => $metodosPago,
        'productos_vendidos' => $productosVendidos,
        'pedidos_recientes' => $pedidosRecientes
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al cargar dashboard: ' . $e->getMessage()
    ]);
}
