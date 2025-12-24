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

    // Obtener filtros
    $estado = $_GET['estado'] ?? '';
    $busqueda = $_GET['busqueda'] ?? '';

    // Construir query
    $query = "SELECT * FROM pedidos WHERE 1=1";
    $params = [];

    if ($estado) {
        $query .= " AND estado = ?";
        $params[] = $estado;
    }

    if ($busqueda) {
        $query .= " AND (numero_pedido LIKE ? OR nombre_cliente LIKE ? OR email_cliente LIKE ?)";
        $busquedaParam = "%$busqueda%";
        $params[] = $busquedaParam;
        $params[] = $busquedaParam;
        $params[] = $busquedaParam;
    }

    $query .= " ORDER BY fecha_pedido DESC LIMIT 100";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll();

    // Obtener estadísticas
    $stats = [
        'pendientes' => 0,
        'confirmados' => 0,
        'total' => 0
    ];

    $stmtStats = $pdo->query("
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
            SUM(CASE WHEN estado = 'confirmado' THEN 1 ELSE 0 END) as confirmados
        FROM pedidos
    ");
    $statsData = $stmtStats->fetch();

    if ($statsData) {
        $stats = [
            'pendientes' => $statsData['pendientes'],
            'confirmados' => $statsData['confirmados'],
            'total' => $statsData['total']
        ];
    }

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
