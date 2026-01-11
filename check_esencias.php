<?php
require_once 'config/database.php';

$pdo = getDBConnection();

// Buscar producto de esencias
$stmt = $pdo->query("SELECT id, nombre, imagen FROM productos WHERE nombre LIKE '%esencia%' OR nombre LIKE '%Esencia%'");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Productos con 'Esencia' en el nombre:</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Ruta Imagen</th><th>¿Existe?</th><th>Preview</th></tr>";

foreach ($productos as $p) {
    $rutaCompleta = __DIR__ . '/' . $p['imagen'];
    $existe = file_exists($rutaCompleta) ? '✓ Sí' : '✗ NO';
    $existeStyle = file_exists($rutaCompleta) ? 'color: green;' : 'color: red;';

    echo "<tr>";
    echo "<td>{$p['id']}</td>";
    echo "<td><strong>{$p['nombre']}</strong></td>";
    echo "<td><code>{$p['imagen']}</code></td>";
    echo "<td style='{$existeStyle}'><strong>{$existe}</strong></td>";

    if (file_exists($rutaCompleta)) {
        echo "<td><img src='{$p['imagen']}' style='max-width: 150px; border: 2px solid #ccc;'></td>";
    } else {
        echo "<td style='background: #ffebee;'>Archivo no encontrado</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Archivos disponibles en img/productos/:</h3>";
$archivos = glob(__DIR__ . '/img/productos/*');
echo "<ul>";
foreach ($archivos as $archivo) {
    $nombreArchivo = basename($archivo);
    $tamano = round(filesize($archivo) / 1024, 2);
    echo "<li><code>$nombreArchivo</code> ({$tamano} KB)</li>";
}
echo "</ul>";
?>
