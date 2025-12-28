<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Verificar que es una petición del administrador
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

try {
    $pdo = getDBConnection();
    $fecha_desde = $_GET['fecha_desde'] ?? date('Y-m-d');
    $fecha_hasta = $_GET['fecha_hasta'] ?? date('Y-m-d');
    $fecha_hoy = date('Y-m-d');

    // Obtener visitas del día actual (sin procedimiento almacenado)
    $stmt = $pdo->prepare("
        SELECT
            COUNT(DISTINCT ip_address) as visitas_unicas,
            COUNT(*) as total_visitas
        FROM visitas
        WHERE fecha = ?
    ");
    $stmt->execute([$fecha_hoy]);
    $visitas_hoy = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener visitas del período especificado
    $stmt = $pdo->prepare("
        SELECT
            fecha,
            COUNT(DISTINCT ip_address) as visitas_unicas,
            COUNT(*) as total_visitas
        FROM visitas
        WHERE fecha BETWEEN ? AND ?
        GROUP BY fecha
        ORDER BY fecha
    ");
    $stmt->execute([$fecha_desde, $fecha_hasta]);
    $visitas_periodo = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener estadísticas generales
    $stmt = $pdo->prepare("
        SELECT
            COUNT(DISTINCT fecha) as dias_registrados,
            COUNT(DISTINCT ip_address) as visitantes_unicos,
            COUNT(*) as total_visitas,
            MIN(fecha) as primera_visita,
            MAX(fecha) as ultima_visita
        FROM visitas
    ");
    $stmt->execute();
    $estadisticas_generales = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener páginas más visitadas del día
    $stmt = $pdo->prepare("
        SELECT
            pagina,
            COUNT(*) as visitas
        FROM visitas
        WHERE fecha = ?
        GROUP BY pagina
        ORDER BY visitas DESC
        LIMIT 10
    ");
    $stmt->execute([$fecha_hoy]);
    $paginas_populares = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener visitas de los últimos 30 días para el gráfico histórico
    $fecha_hace_30_dias = date('Y-m-d', strtotime('-30 days'));
    $stmt = $pdo->prepare("
        SELECT
            fecha,
            COUNT(DISTINCT ip_address) as visitas_unicas,
            COUNT(*) as total_visitas
        FROM visitas
        WHERE fecha >= ?
        GROUP BY fecha
        ORDER BY fecha ASC
    ");
    $stmt->execute([$fecha_hace_30_dias]);
    $visitas_historico = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener visitas de la última semana
    $fecha_hace_7_dias = date('Y-m-d', strtotime('-7 days'));
    $stmt = $pdo->prepare("
        SELECT
            COUNT(DISTINCT ip_address) as visitas_unicas,
            COUNT(*) as total_visitas
        FROM visitas
        WHERE fecha >= ?
    ");
    $stmt->execute([$fecha_hace_7_dias]);
    $visitas_semana = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener visitas del mes actual
    $primer_dia_mes = date('Y-m-01');
    $stmt = $pdo->prepare("
        SELECT
            COUNT(DISTINCT ip_address) as visitas_unicas,
            COUNT(*) as total_visitas,
            COUNT(DISTINCT fecha) as dias_con_visitas
        FROM visitas
        WHERE fecha >= ?
    ");
    $stmt->execute([$primer_dia_mes]);
    $visitas_mes = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'visitas_hoy' => [
            'visitas_unicas' => $visitas_hoy['visitas_unicas'] ?? 0,
            'total_visitas' => $visitas_hoy['total_visitas'] ?? 0
        ],
        'visitas_semana' => [
            'visitas_unicas' => $visitas_semana['visitas_unicas'] ?? 0,
            'total_visitas' => $visitas_semana['total_visitas'] ?? 0,
            'promedio_diario' => round(($visitas_semana['total_visitas'] ?? 0) / 7, 1)
        ],
        'visitas_mes' => [
            'visitas_unicas' => $visitas_mes['visitas_unicas'] ?? 0,
            'total_visitas' => $visitas_mes['total_visitas'] ?? 0,
            'dias_con_visitas' => $visitas_mes['dias_con_visitas'] ?? 0
        ],
        'visitas_historico' => $visitas_historico,
        'visitas_periodo' => $visitas_periodo,
        'estadisticas_generales' => $estadisticas_generales,
        'paginas_populares' => $paginas_populares
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener estadísticas de visitas',
        'error' => $e->getMessage()
    ]);
}
