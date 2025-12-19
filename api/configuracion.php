<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $pdo = getDBConnection();

    // Obtener todas las configuraciones relevantes
    $stmt = $pdo->query("SELECT clave, valor FROM configuracion");
    $configuraciones = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    echo json_encode($configuraciones);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Error al obtener configuración'
    ]);
}
?>
