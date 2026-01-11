<?php
require_once 'config/database.php';

$pdo = getDBConnection();

echo "<h2>Corrección de Productos sin Imagen</h2>";

try {
    // Buscar productos con imagen NULL
    $stmt = $pdo->query("SELECT id, nombre, imagen FROM productos WHERE imagen IS NULL OR imagen = ''");
    $productosSinImagen = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($productosSinImagen)) {
        echo "<div style='background: #e8f5e9; padding: 20px; border-left: 4px solid #4caf50;'>";
        echo "<h3 style='color: #2e7d32; margin-top: 0;'>✅ Todo está correcto</h3>";
        echo "<p>No hay productos sin imagen en la base de datos.</p>";
        echo "</div>";
        exit;
    }

    echo "<div style='background: #fff3e0; padding: 15px; border-left: 4px solid #ff9800; margin: 20px 0;'>";
    echo "<p><strong>⚠️ Se encontraron " . count($productosSinImagen) . " productos sin imagen:</strong></p>";
    echo "</div>";

    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
    echo "<tr style='background: #f5f5f5;'><th>ID</th><th>Nombre</th><th>Imagen Actual</th><th>Sugerencia</th></tr>";

    // Buscar archivos disponibles en img/productos
    $archivosDisponibles = glob(__DIR__ . '/img/productos/*');
    $archivosMap = [];
    foreach ($archivosDisponibles as $archivo) {
        $nombreArchivo = basename($archivo);
        $archivosMap[strtolower($nombreArchivo)] = 'img/productos/' . $nombreArchivo;
    }

    foreach ($productosSinImagen as $p) {
        $sugerencia = '';
        $nombreLimpio = strtolower(preg_replace('/[^a-z0-9]/i', '', $p['nombre']));

        // Buscar archivo similar
        foreach ($archivosMap as $archivo => $ruta) {
            $archivoLimpio = strtolower(preg_replace('/[^a-z0-9]/i', '', pathinfo($archivo, PATHINFO_FILENAME)));
            if (strpos($archivoLimpio, substr($nombreLimpio, 0, 5)) !== false || strpos($nombreLimpio, substr($archivoLimpio, 0, 5)) !== false) {
                $sugerencia = $ruta;
                break;
            }
        }

        echo "<tr>";
        echo "<td>{$p['id']}</td>";
        echo "<td><strong>{$p['nombre']}</strong></td>";
        echo "<td style='color: red;'><em>NULL</em></td>";

        if ($sugerencia) {
            echo "<td>";
            echo "<div style='margin-bottom: 10px;'>";
            echo "<img src='$sugerencia' style='max-width: 150px; border: 2px solid #ddd; border-radius: 5px;'><br>";
            echo "<code style='font-size: 11px;'>$sugerencia</code>";
            echo "</div>";
            echo "<button onclick=\"asignarImagen({$p['id']}, '$sugerencia', '{$p['nombre']}')\" style='padding: 8px 15px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;'>✓ Asignar esta imagen</button>";
            echo "</td>";
        } else {
            echo "<td style='color: #999;'><em>No se encontró imagen similar</em></td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    echo "<hr>";
    echo "<h3>Todas las imágenes disponibles:</h3>";
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; margin: 20px 0;'>";

    foreach ($archivosDisponibles as $archivo) {
        $nombreArchivo = basename($archivo);
        $rutaRelativa = 'img/productos/' . $nombreArchivo;
        $tamano = round(filesize($archivo) / 1024, 2);

        echo "<div style='border: 2px solid #ddd; border-radius: 8px; padding: 10px; text-align: center;'>";
        echo "<img src='$rutaRelativa' style='max-width: 100%; height: 150px; object-fit: cover; border-radius: 5px;'><br>";
        echo "<small><code style='font-size: 10px;'>$nombreArchivo</code></small><br>";
        echo "<small style='color: #666;'>($tamano KB)</small>";
        echo "</div>";
    }
    echo "</div>";

    echo "<hr>";
    echo "<div style='margin: 30px 0;'>";
    echo "<a href='admin/tienda.php' style='display: inline-block; padding: 12px 24px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>← Volver al Panel Admin</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-left: 4px solid #f44336;'>";
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>

<script>
function asignarImagen(productoId, rutaImagen, nombreProducto) {
    if (confirm(`¿Asignar la imagen "${rutaImagen}" al producto "${nombreProducto}"?`)) {
        fetch('', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=asignar&producto_id=${productoId}&imagen_path=${encodeURIComponent(rutaImagen)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✓ Imagen asignada correctamente');
                location.reload();
            } else {
                alert('✗ Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error al asignar imagen: ' + error);
        });
    }
}
</script>

<?php
// Manejar la asignación de imagen
if (isset($_POST['action']) && $_POST['action'] === 'asignar') {
    $productoId = $_POST['producto_id'];
    $imagenPath = $_POST['imagen_path'];

    try {
        $stmt = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = ?");
        $stmt->execute([$imagenPath, $productoId]);

        echo json_encode(['success' => true, 'message' => 'Imagen asignada correctamente']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
?>
