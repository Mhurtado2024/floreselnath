<?php
require_once 'config/database.php';

$pdo = getDBConnection();

echo "<h2>Asignar imagen al producto ID 21 (Bolsas de género Hindús)</h2>";
echo "<hr>";

// Imágenes disponibles
$imagenes = [
    'img/productos/bolsaGenero1.png',
    'img/productos/bolsaGenero2.png',
    'img/productos/bolsaGenero3.png',
    'img/productos/bolsaGenero4.png',
    'img/productos/bolsaGeneroTodas.png'
];

echo "<h3>Selecciona la imagen para el producto:</h3>";
echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;'>";

foreach ($imagenes as $img) {
    $nombre = basename($img);
    echo "<div style='border: 2px solid #ddd; border-radius: 8px; padding: 10px; text-align: center;'>";
    echo "<img src='$img' style='max-width: 100%; height: 200px; object-fit: cover; border-radius: 5px;'><br>";
    echo "<strong>$nombre</strong><br><br>";
    echo "<button onclick=\"asignarImagen('$img')\" style='padding: 8px 16px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;'>Usar esta imagen</button>";
    echo "</div>";
}

echo "</div>";

// Manejar la asignación
if (isset($_GET['imagen'])) {
    $imagenPath = $_GET['imagen'];

    try {
        $stmt = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = 21");
        $stmt->execute([$imagenPath]);

        echo "<div style='background: #e8f5e9; padding: 20px; border-left: 4px solid #4caf50; margin: 20px 0;'>";
        echo "<h3 style='color: #2e7d32;'>✅ Imagen asignada correctamente</h3>";
        echo "<p>La imagen <code>$imagenPath</code> ha sido asignada al producto.</p>";
        echo "<img src='$imagenPath' style='max-width: 400px; border: 2px solid #ddd; border-radius: 8px;'>";
        echo "</div>";

        echo "<p><a href='admin/tienda.php' style='display: inline-block; padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px;'>← Volver al Panel Admin</a></p>";

    } catch (PDOException $e) {
        echo "<div style='background: #ffebee; padding: 15px; border-left: 4px solid #f44336;'>";
        echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
        echo "</div>";
    }
}
?>

<script>
function asignarImagen(ruta) {
    window.location.href = '?imagen=' + encodeURIComponent(ruta);
}
</script>

<hr>
<p style='color: #666;'><em>Este script es temporal. Elimínalo después de asignar la imagen.</em></p>
