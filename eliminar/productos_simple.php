<?php
/**
 * Versión simplificada del API de productos
 * Sin dependencias externas para probar la conexión
 */

// Mostrar errores para debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    // Conectar directamente sin usar archivo de config
    $pdo = new PDO(
        "mysql:host=s470.v2nets.com;dbname=skycloud_floreselnath;charset=utf8mb4",
        "admin",
        "admin.2025",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    // Query simple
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

    // Devolver productos
    echo json_encode($productos, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'type' => 'PDOException',
        'message' => $e->getMessage(),
        'code' => $e->getCode()
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'type' => 'Exception',
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
