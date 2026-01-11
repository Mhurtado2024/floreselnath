<?php
require_once 'config/database.php';

$pdo = getDBConnection();

echo "<h2>Actualizar Imagen de Esencias</h2>";

try {
    // Verificar que el archivo existe
    $imagenPath = 'img/productos/esencias.png';
    $rutaCompleta = __DIR__ . '/' . $imagenPath;

    if (!file_exists($rutaCompleta)) {
        echo "<div style='background: #ffebee; padding: 15px; border-left: 4px solid #f44336;'>";
        echo "<p style='color: red;'><strong>ERROR:</strong> El archivo <code>$imagenPath</code> no existe.</p>";
        echo "</div>";
        exit;
    }

    echo "<div style='background: #e8f5e9; padding: 15px; border-left: 4px solid #4caf50; margin: 10px 0;'>";
    echo "<p><strong>✓ Archivo encontrado:</strong> <code>$imagenPath</code></p>";
    echo "<p><strong>Tamaño:</strong> " . round(filesize($rutaCompleta) / 1024, 2) . " KB</p>";
    echo "</div>";

    // Vista previa
    echo "<div style='margin: 20px 0;'>";
    echo "<h3>Vista previa:</h3>";
    echo "<img src='$imagenPath' style='max-width: 400px; border: 3px solid #ddd; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>";
    echo "</div>";

    // Actualizar en la base de datos
    $stmt = $pdo->prepare("UPDATE productos SET imagen = ? WHERE nombre = ?");
    $stmt->execute([$imagenPath, 'Esencias']);
    $affected = $stmt->rowCount();

    if ($affected > 0) {
        echo "<div style='background: #e8f5e9; padding: 20px; border-left: 4px solid #4caf50; margin: 20px 0;'>";
        echo "<h3 style='color: #2e7d32; margin-top: 0;'>✅ Actualización Exitosa</h3>";
        echo "<p>La imagen del producto <strong>Esencias</strong> ha sido actualizada correctamente.</p>";
        echo "<p><strong>Ruta guardada:</strong> <code>$imagenPath</code></p>";
        echo "</div>";

        // Verificar el resultado
        echo "<hr>";
        echo "<h3>Verificación:</h3>";
        $stmtCheck = $pdo->query("SELECT id, nombre, imagen FROM productos WHERE nombre = 'Esencias'");
        $producto = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr style='background: #f5f5f5;'><th>ID</th><th>Nombre</th><th>Imagen</th></tr>";
        echo "<tr>";
        echo "<td>{$producto['id']}</td>";
        echo "<td><strong>{$producto['nombre']}</strong></td>";
        echo "<td><code>{$producto['imagen']}</code></td>";
        echo "</tr>";
        echo "</table>";

        echo "<div style='margin: 30px 0;'>";
        echo "<a href='tienda.php' style='display: inline-block; padding: 12px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>🛍️ Ver en Tienda</a> ";
        echo "<a href='admin/tienda.php' style='display: inline-block; padding: 12px 24px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>⚙️ Panel Admin</a>";
        echo "</div>";

    } else {
        echo "<div style='background: #fff3e0; padding: 15px; border-left: 4px solid #ff9800;'>";
        echo "<p style='color: #e65100;'><strong>⚠️ Advertencia:</strong> No se encontró ningún producto con el nombre 'Esencias'.</p>";
        echo "</div>";

        // Mostrar todos los productos para ayudar
        echo "<hr>";
        echo "<h3>Productos disponibles:</h3>";
        $stmtAll = $pdo->query("SELECT id, nombre, imagen FROM productos ORDER BY id DESC LIMIT 10");
        $productos = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #f5f5f5;'><th>ID</th><th>Nombre</th><th>Imagen Actual</th></tr>";
        foreach ($productos as $p) {
            $imgStatus = $p['imagen'] ? '✓' : '✗ NULL';
            $imgColor = $p['imagen'] ? 'green' : 'red';
            echo "<tr>";
            echo "<td>{$p['id']}</td>";
            echo "<td><strong>{$p['nombre']}</strong></td>";
            echo "<td style='color: $imgColor;'>" . ($p['imagen'] ?: '<em>NULL</em>') . " $imgStatus</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

} catch (PDOException $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-left: 4px solid #f44336;'>";
    echo "<p style='color: red;'><strong>Error de base de datos:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>
