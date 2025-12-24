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

    $busqueda = $_GET['busqueda'] ?? '';

    // Consulta base de clientes
    $sql = "
        SELECT
            nombre_cliente as nombre,
            email_cliente as email,
            telefono_cliente as telefono,
            COUNT(*) as total_pedidos,
            SUM(total) as total_gastado,
            MAX(fecha_pedido) as ultima_compra
        FROM pedidos
        WHERE 1=1
    ";

    $params = [];

    if ($busqueda) {
        $sql .= " AND (nombre_cliente LIKE ? OR email_cliente LIKE ? OR telefono_cliente LIKE ?)";
        $searchTerm = '%' . $busqueda . '%';
        $params = [$searchTerm, $searchTerm, $searchTerm];
    }

    $sql .= " GROUP BY email_cliente ORDER BY ultima_compra DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Estadísticas de clientes
    $stats = [];

    // Total de clientes
    $stmt = $pdo->query("SELECT COUNT(DISTINCT email_cliente) as count FROM pedidos");
    $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Nuevos clientes este mes
    $stmt = $pdo->query("
        SELECT COUNT(DISTINCT email_cliente) as count
        FROM pedidos
        WHERE MONTH(fecha_pedido) = MONTH(CURRENT_DATE())
        AND YEAR(fecha_pedido) = YEAR(CURRENT_DATE())
    ");
    $stats['nuevos_mes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Clientes frecuentes (2 o más pedidos)
    $stmt = $pdo->query("
        SELECT COUNT(*) as count
        FROM (
            SELECT email_cliente, COUNT(*) as pedidos
            FROM pedidos
            GROUP BY email_cliente
            HAVING pedidos >= 2
        ) as frecuentes
    ");
    $stats['frecuentes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    echo json_encode([
        'success' => true,
        'clientes' => $clientes,
        'estadisticas' => $stats
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al cargar clientes: ' . $e->getMessage()
    ]);
}
