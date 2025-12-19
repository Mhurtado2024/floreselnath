<?php
require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT id, nombre, imagen, categoria FROM productos ORDER BY id");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Productos en la Base de Datos</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Ruta Imagen</th><th>Existe?</th></tr>";

    foreach ($productos as $producto) {
        $rutaCompleta = __DIR__ . '/' . $producto['imagen'];
        $existe = file_exists($rutaCompleta) ? '✓ SÍ' : '✗ NO';
        echo "<tr>";
        echo "<td>{$producto['id']}</td>";
        echo "<td>{$producto['nombre']}</td>";
        echo "<td>{$producto['categoria']}</td>";
        echo "<td>{$producto['imagen']}</td>";
        echo "<td>{$existe}</td>";
        echo "</tr>";
    }

    echo "</table>";

    echo "<h3>Archivos disponibles en img/productos/:</h3>";
    $archivos = glob(__DIR__ . '/img/productos/*.*');
    echo "<ul>";
    foreach ($archivos as $archivo) {
        echo "<li>" . basename($archivo) . "</li>";
    }
    echo "</ul>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
