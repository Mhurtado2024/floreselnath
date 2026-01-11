<?php
require_once 'config/database.php';

$producto_id = 18;

$pdo = getDBConnection();

// Verificar que el producto existe
$stmt = $pdo->prepare("SELECT nombre FROM productos WHERE id = ?");
$stmt->execute([$producto_id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    die("ERROR: El producto con ID $producto_id no existe.");
}

echo "<h2>Insertando colores para: {$producto['nombre']} (ID: $producto_id)</h2>";

// Colores basados en la imagen de porta-inciensos con flores
$colores = [
    ['nombre' => 'Azul Turquesa', 'hex' => '#00A9CE', 'stock' => 10],
    ['nombre' => 'Verde Bosque', 'hex' => '#228B22', 'stock' => 10],
    ['nombre' => 'Azul Índigo', 'hex' => '#4B0082', 'stock' => 10],
    ['nombre' => 'Rosado Frambuesa', 'hex' => '#C72C48', 'stock' => 10]
];

try {
    // Eliminar colores existentes del producto 18 (si hay)
    $stmtDeleteExisting = $pdo->prepare("DELETE FROM producto_colores WHERE producto_id = ?");
    $stmtDeleteExisting->execute([$producto_id]);
    $eliminados = $stmtDeleteExisting->rowCount();

    if ($eliminados > 0) {
        echo "<p style='color: orange;'>⚠️ Se eliminaron {$eliminados} colores existentes del producto</p>";
    }

    echo "<hr>";

    $stmt = $pdo->prepare("
        INSERT INTO producto_colores (producto_id, color_nombre, color_hex, stock, activo)
        VALUES (?, ?, ?, ?, 1)
    ");

    $insertados = 0;
    foreach ($colores as $color) {
        $stmt->execute([
            $producto_id,
            $color['nombre'],
            $color['hex'],
            $color['stock']
        ]);

        $insertados++;
        echo "<p style='color: green;'>✓ Color '{$color['nombre']}' insertado correctamente (Stock: {$color['stock']})</p>";
    }

    echo "<hr>";
    echo "<h3 style='color: green;'>✅ Proceso completado: $insertados colores insertados</h3>";

    // Mostrar todos los colores del producto
    echo "<hr>";
    echo "<h3>Colores del Producto ID $producto_id:</h3>";
    $stmtColores = $pdo->prepare("
        SELECT color_nombre, color_hex, stock, activo
        FROM producto_colores
        WHERE producto_id = ?
        ORDER BY color_nombre
    ");
    $stmtColores->execute([$producto_id]);
    $coloresActuales = $stmtColores->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='15' style='border-collapse: collapse; width: 100%; max-width: 900px;'>";
    echo "<tr style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;'><th>Color</th><th>Código Hex</th><th>Vista Previa</th><th>Stock</th><th>Activo</th></tr>";

    foreach ($coloresActuales as $c) {
        $activo = $c['activo'] == 1 ? '✓ Sí' : '✗ No';
        echo "<tr style='background: #f9f9f9;'>";
        echo "<td><strong style='font-size: 16px;'>{$c['color_nombre']}</strong></td>";
        echo "<td><code style='background: #e0e0e0; padding: 5px 10px; border-radius: 3px;'>{$c['color_hex']}</code></td>";
        echo "<td style='text-align: center;'>";
        echo "<div style='width: 70px; height: 70px; background-color: {$c['color_hex']}; border: 4px solid #333; border-radius: 10px; display: inline-block; box-shadow: 0 4px 15px rgba(0,0,0,0.3);'></div>";
        echo "</td>";
        echo "<td style='text-align: center; font-weight: bold;'>{$c['stock']} unidades</td>";
        echo "<td style='text-align: center;'>{$activo}</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<hr>";
    echo "<div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; color: white; margin: 30px 0; box-shadow: 0 5px 20px rgba(0,0,0,0.2);'>";
    echo "<h3 style='margin-top: 0;'>✅ Inserción Exitosa</h3>";
    echo "<p style='font-size: 18px;'>Se han insertado <strong>$insertados colores</strong> para el producto:</p>";
    echo "<p style='font-size: 20px; margin: 0;'><strong>{$producto['nombre']}</strong></p>";
    echo "</div>";

    echo "<div style='margin: 30px 0;'>";
    echo "<a href='tienda.php' style='display: inline-block; padding: 15px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; margin-right: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);'>🛍️ Ver en Tienda</a>";
    echo "<a href='admin/tienda.php' style='display: inline-block; padding: 15px 30px; background: #2196F3; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);'>⚙️ Panel Admin</a>";
    echo "</div>";

    // Mostrar imagen de referencia
    echo "<hr>";
    echo "<div style='background: #f5f5f5; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h3>📸 Referencia de colores:</h3>";
    echo "<div style='display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 15px;'>";

    foreach ($coloresActuales as $c) {
        echo "<div style='text-align: center; padding: 15px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
        echo "<div style='width: 100%; height: 100px; background-color: {$c['color_hex']}; border-radius: 8px; margin-bottom: 10px;'></div>";
        echo "<strong>{$c['color_nombre']}</strong><br>";
        echo "<small><code>{$c['color_hex']}</code></small>";
        echo "</div>";
    }

    echo "</div>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='background: #ffebee; padding: 20px; border-left: 5px solid #f44336; margin: 20px 0; border-radius: 5px;'>";
    echo "<h4 style='margin-top: 0; color: #c62828;'>❌ Error de Base de Datos</h4>";
    echo "<p style='color: #d32f2f; font-family: monospace;'>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p style='color: #999; text-align: center; padding: 20px 0;'><em>Script ejecutado correctamente. Puedes cerrar esta ventana.</em></p>";
?>
