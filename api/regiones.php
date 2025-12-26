<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $pdo = getDBConnection();

    $stmt = $pdo->query("
        SELECT id, nombre, numero_romano, codigo
        FROM regiones
        ORDER BY nombre
    ");

    $regiones = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
