<?php
header('Content-Type: application/json');
require_once '../config/stored_procedures.php';

try {
    $sp = new StoredProcedures();

    // Obtener todas las configuraciones usando procedimiento almacenado
    $configuraciones = $sp->obtenerConfiguracion();

    echo json_encode($configuraciones);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Error al obtener configuración'
    ]);
}
?>
