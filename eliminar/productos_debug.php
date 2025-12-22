<?php
/**
 * API de productos con debugging
 * Acceder a: https://floreselnath.cl/api/productos_debug.php
 * Este archivo muestra errores detallados para diagnosticar el problema
 * ELIMINAR después de resolver el problema
 */

// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

try {
    // Verificar que el archivo de configuración existe
    if (!file_exists('../config/database.php')) {
        throw new Exception('Archivo de configuración no encontrado');
    }

    require_once '../config/database.php';

    // Verificar que las constantes estén definidas
    if (!defined('DB_HOST')) {
        throw new Exception('Constantes de base de datos no definidas');
    }

    // Intentar conectar
    $pdo = getDBConnection();

    // Verificar que la tabla existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'productos'");
    $tablaExiste = $stmt->fetch();

    if (!$tablaExiste) {
        throw new Exception('La tabla productos no existe en la base de datos');
    }

    // Obtener todos los productos activos
    $stmt = $pdo->query("
        SELECT id, nombre, descripcion, imagen, categoria,
               precio_1, precio_2, precio_3,
               cantidad_1, cantidad_2, cantidad_3,
               stock, activo
        FROM productos
        WHERE activo = 1
        ORDER BY id ASC
    ");

    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'count' => count($productos),
        'productos' => $productos,
        'debug' => [
            'host' => DB_HOST,
            'database' => DB_NAME,
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error de base de datos',
        'message' => $e->getMessage(),
        'code' => $e->getCode(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error general',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_PRETTY_PRINT);
}
?>
