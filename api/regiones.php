<?php
header('Content-Type: application/json');
require_once '../config/stored_procedures.php';

try {
    $sp = new StoredProcedures();
    $regiones = $sp->obtenerRegiones();

    echo json_encode([
        'success' => true,
        'regiones' => $regiones
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener regiones: ' . $e->getMessage()
    ]);
}
?>
