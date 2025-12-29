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

    $fechaDesde = $_GET['fecha_desde'] ?? date('Y-m-d', strtotime('-30 days'));
    $fechaHasta = $_GET['fecha_hasta'] ?? date('Y-m-d');

    // Resumen general usando procedimiento almacenado
    $resumen = $sp->reporteResumenVentas($fechaDesde, $fechaHasta);

    // Ventas por día usando procedimiento almacenado
    $ventasDiarias = $sp->reporteVentasDiarias($fechaDesde, $fechaHasta);

    // Ventas por método de pago usando procedimiento almacenado
    $metodosPago = $sp->reporteMetodosPago($fechaDesde, $fechaHasta);

    // Top 10 productos usando procedimiento almacenado
    $topProductos = $sp->reporteTopProductos($fechaDesde, $fechaHasta);

    // Detalle de ventas usando procedimiento almacenado
    $detalleVentas = $sp->reporteDetalleVentas($fechaDesde, $fechaHasta);

    echo json_encode([
        'success' => true,
        'resumen' => $resumen,
        'ventas_diarias' => $ventasDiarias,
        'metodos_pago' => $metodosPago,
        'top_productos' => $topProductos,
        'detalle_ventas' => $detalleVentas
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al generar reporte: ' . $e->getMessage()
    ]);
}
