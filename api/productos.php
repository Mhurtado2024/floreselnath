<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
require_once '../config/database.php';

try {
    $pdo = getDBConnection();

    // Obtener todos los productos activos
    $stmt = $pdo->query("
        SELECT id, nombre, descripcion, imagen, categoria,
               precio_1, precio_2, precio_3,
               cantidad_1, cantidad_2, cantidad_3,
               stock
        FROM productos
        WHERE activo = 1
        ORDER BY id ASC
    ");

    $productos = $stmt->fetchAll();

    // Log para debugging
    error_log("Productos encontrados: " . count($productos));

    // Si no hay productos, devolver array vacío pero con éxito
    if (empty($productos)) {
        echo json_encode([]);
    } else {
        echo json_encode($productos);
    }

} catch (PDOException $e) {
    error_log("Error de base de datos al obtener productos: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Error de conexión a base de datos',
        'details' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Error al obtener productos: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Error al obtener productos',
        'details' => $e->getMessage()
    ]);
}
?>
