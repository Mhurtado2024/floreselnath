<?php
// Archivo de prueba de conexión a la base de datos
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Prueba de Conexión a Base de Datos</h2>";

require_once 'config/database.php';

echo "<p><strong>Configuración:</strong></p>";
echo "Host: " . DB_HOST . "<br>";
echo "Usuario: " . DB_USER . "<br>";
echo "Base de datos: " . DB_NAME . "<br>";
echo "Charset: " . DB_CHARSET . "<br>";

echo "<hr>";

try {
    echo "<p>Intentando conectar...</p>";
    $pdo = getDBConnection();
    echo "<p style='color: green;'><strong>✓ Conexión exitosa!</strong></p>";

    // Probar consulta de productos
    echo "<p>Probando consulta de productos...</p>";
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

    echo "<p style='color: green;'><strong>✓ Consulta exitosa!</strong></p>";
    echo "<p>Productos encontrados: " . count($productos) . "</p>";

    if (count($productos) > 0) {
        echo "<h3>Productos:</h3>";
        echo "<pre>";
        print_r($productos);
        echo "</pre>";
    } else {
        echo "<p style='color: orange;'>⚠ No hay productos en la base de datos</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>✗ Error de conexión:</strong></p>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>✗ Error:</strong></p>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>
