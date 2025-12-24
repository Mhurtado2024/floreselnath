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

    // Estadísticas generales
    $stats = [];

    // Pedidos pendientes
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM pedidos WHERE estado = 'pendiente'");
    $stats['pendientes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Pedidos confirmados
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM pedidos WHERE estado = 'confirmado'");
    $stats['confirmados'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Ingresos del mes actual
    $stmt = $pdo->query("
        SELECT COALESCE(SUM(total), 0) as total
        FROM pedidos
        WHERE MONTH(fecha_pedido) = MONTH(CURRENT_DATE())
        AND YEAR(fecha_pedido) = YEAR(CURRENT_DATE())
        AND estado != 'cancelado'
    ");
    $stats['ingresos_mes'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Total de clientes únicos
    $stmt = $pdo->query("SELECT COUNT(DISTINCT email_cliente) as count FROM pedidos");
    $stats['total_clientes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Ventas por método de pago (últimos 30 días)
    $stmt = $pdo->query("
        SELECT
            metodo_pago,
            COUNT(*) as cantidad,
            SUM(total) as total
        FROM pedidos
        WHERE fecha_pedido >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
        AND estado != 'cancelado'
        GROUP BY metodo_pago
    ");
    $metodosPago = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Productos más vendidos
    $stmt = $pdo->query("
        SELECT
            dp.nombre_producto,
            SUM(dp.cantidad) as total_vendido
        FROM detalle_pedidos dp
        INNER JOIN pedidos p ON dp.pedido_id = p.id
        WHERE p.estado != 'cancelado'
        AND p.fecha_pedido >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
        GROUP BY dp.nombre_producto
        ORDER BY total_vendido DESC
        LIMIT 5
    ");
    $productosVendidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Pedidos recientes
    $stmt = $pdo->query("
        SELECT
            id,
            numero_pedido,
            nombre_cliente,
            total,
            estado,
            fecha_pedido
        FROM pedidos
        ORDER BY fecha_pedido DESC
        LIMIT 10
    ");
    $pedidosRecientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
