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
    $pdo = getDBConnection();

    $fechaDesde = $_GET['fecha_desde'] ?? date('Y-m-d', strtotime('-30 days'));
    $fechaHasta = $_GET['fecha_hasta'] ?? date('Y-m-d');

    // Resumen general
    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) as num_pedidos,
            COALESCE(SUM(total), 0) as total_ventas,
            COALESCE(AVG(total), 0) as ticket_promedio
        FROM pedidos
        WHERE DATE(fecha_pedido) BETWEEN ? AND ?
        AND estado != 'cancelado'
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $resumen = $stmt->fetch(PDO::FETCH_ASSOC);

    // Total de productos vendidos
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(dp.cantidad), 0) as total
        FROM detalle_pedidos dp
        INNER JOIN pedidos p ON dp.pedido_id = p.id
        WHERE DATE(p.fecha_pedido) BETWEEN ? AND ?
        AND p.estado != 'cancelado'
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $resumen['productos_vendidos'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Ventas por día
    $stmt = $pdo->prepare("
        SELECT
            DATE(fecha_pedido) as fecha,
            SUM(total) as total
        FROM pedidos
        WHERE DATE(fecha_pedido) BETWEEN ? AND ?
        AND estado != 'cancelado'
        GROUP BY DATE(fecha_pedido)
        ORDER BY fecha ASC
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $ventasDiarias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ventas por método de pago
    $stmt = $pdo->prepare("
        SELECT
            metodo_pago,
            COUNT(*) as cantidad,
            SUM(total) as total
        FROM pedidos
        WHERE DATE(fecha_pedido) BETWEEN ? AND ?
        AND estado != 'cancelado'
        GROUP BY metodo_pago
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $metodosPago = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Top 10 productos
    $stmt = $pdo->prepare("
        SELECT
            dp.nombre_producto,
            SUM(dp.cantidad) as total_vendido,
            SUM(dp.subtotal) as total_ingresos
        FROM detalle_pedidos dp
        INNER JOIN pedidos p ON dp.pedido_id = p.id
        WHERE DATE(p.fecha_pedido) BETWEEN ? AND ?
        AND p.estado != 'cancelado'
        GROUP BY dp.nombre_producto
        ORDER BY total_vendido DESC
        LIMIT 10
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $topProductos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Detalle de ventas
    $stmt = $pdo->prepare("
        SELECT
            numero_pedido,
            nombre_cliente,
            email_cliente,
            total,
            metodo_pago,
            estado,
            fecha_pedido
        FROM pedidos
        WHERE DATE(fecha_pedido) BETWEEN ? AND ?
        ORDER BY fecha_pedido DESC
    ");
    $stmt->execute([$fechaDesde, $fechaHasta]);
    $detalleVentas = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
