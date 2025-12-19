<?php
/**
 * Script de debug para API de productos
 * Acceder a: https://floreselnath.cl/debug_api.php
 * ELIMINAR después de usar
 */

// Mostrar todos los errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug API - Flores Elnath</h1>";
echo "<hr>";

// Test 1: Verificar que el archivo de configuración existe
echo "<h2>Test 1: Archivo de configuración</h2>";
if (file_exists('config/database.php')) {
    echo "✅ config/database.php existe<br>";
    require_once 'config/database.php';
    echo "✅ Archivo cargado correctamente<br>";
    echo "Host: " . DB_HOST . "<br>";
    echo "Database: " . DB_NAME . "<br>";
    echo "User: " . DB_USER . "<br>";
} else {
    echo "❌ config/database.php NO existe<br>";
    die();
}

echo "<hr>";

// Test 2: Intentar conectar
echo "<h2>Test 2: Conexión a base de datos</h2>";
try {
    $pdo = getDBConnection();
    echo "✅ Conexión exitosa<br>";
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
    die();
}

echo "<hr>";

// Test 3: Verificar tabla productos
echo "<h2>Test 3: Tabla productos</h2>";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'productos'");
    $exists = $stmt->fetch();
    if ($exists) {
        echo "✅ Tabla productos existe<br>";
    } else {
        echo "❌ Tabla productos NO existe<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 4: Contar productos
echo "<h2>Test 4: Cantidad de productos</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
    $result = $stmt->fetch();
    echo "Total productos: " . $result['total'] . "<br>";

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
    $result = $stmt->fetch();
    echo "Productos activos: " . $result['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 5: Ejecutar query de API
echo "<h2>Test 5: Query del API</h2>";
try {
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
    echo "✅ Query ejecutado correctamente<br>";
    echo "Productos encontrados: " . count($productos) . "<br><br>";

    if (count($productos) > 0) {
        echo "<h3>Productos:</h3>";
        echo "<pre>";
        print_r($productos);
        echo "</pre>";

        echo "<h3>JSON:</h3>";
        echo "<pre>";
        echo json_encode($productos, JSON_PRETTY_PRINT);
        echo "</pre>";
    } else {
        echo "⚠️ No hay productos activos en la base de datos<br>";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 6: Verificar el API directamente
echo "<h2>Test 6: Simular llamada al API</h2>";
try {
    ob_start();
    include 'api/productos.php';
    $output = ob_get_clean();

    echo "Salida del API:<br>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";

    $decoded = json_decode($output);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ JSON válido<br>";
    } else {
        echo "❌ JSON inválido: " . json_last_error_msg() . "<br>";
    }

} catch (Exception $e) {
    echo "❌ Error al incluir API: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p style='color: red; font-weight: bold;'>⚠️ ELIMINAR ESTE ARCHIVO después de usar</p>";
?>
