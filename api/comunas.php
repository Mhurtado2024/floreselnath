<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    $regionId = $_GET['region_id'] ?? null;

    if (!$regionId) {
        throw new Exception('ID de región no proporcionado');
    }

    $pdo = getDBConnection();

    $stmt = $pdo->prepare("
        SELECT id, nombre
        FROM comunas
        WHERE region_id = ?
        ORDER BY nombre
    ");

    $stmt->execute([$regionId]);
    $comunas = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
