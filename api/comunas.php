<?php
header('Content-Type: application/json');
require_once '../config/stored_procedures.php';

try {
    $regionId = $_GET['region_id'] ?? null;

    if (!$regionId) {
        throw new Exception('ID de región no proporcionado');
    }

    $sp = new StoredProcedures();
    $comunas = $sp->obtenerComunasPorRegion($regionId);

    echo json_encode([
        'success' => true,
        'comunas' => $comunas
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener comunas: ' . $e->getMessage()
    ]);
}
?>
