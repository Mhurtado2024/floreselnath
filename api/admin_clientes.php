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

    $busqueda = $_GET['busqueda'] ?? '';

    // Obtener clientes usando procedimiento almacenado
    $clientes = $sp->obtenerClientes($busqueda);

    // Obtener estadísticas de clientes usando procedimiento almacenado
    $stats = $sp->estadisticasClientes();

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
