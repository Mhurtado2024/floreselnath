<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
require_once '../config/stored_procedures.php';

try {
    $sp = new StoredProcedures();
    $productos = $sp->obtenerProductos();

    // Obtener colores para cada producto
    foreach ($productos as &$producto) {
        $producto['colores'] = $sp->obtenerColoresProducto($producto['id']);
    }

    // Log para debugging
    error_log("Productos encontrados: " . count($productos));

    // Si no hay productos, devolver array vacío pero con éxito
    echo json_encode(empty($productos) ? [] : $productos);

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
