<?php
require_once 'config/database.php';

$producto_id = 17;

$pdo = getDBConnection();

// Verificar que el producto existe
$stmt = $pdo->prepare("SELECT nombre FROM productos WHERE id = ?");
$stmt->execute([$producto_id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    die("ERROR: El producto con ID $producto_id no existe.");
}

echo "<h2>Insertando colores para: {$producto['nombre']} (ID: $producto_id)</h2>";

// Colores basados en la imagen de porta-inciensos
$colores = [
    ['nombre' => 'Fucsia', 'hex' => '#C71585', 'stock' => 10],
    ['nombre' => 'Verde Esmeralda', 'hex' => '#009B7D', 'stock' => 10],
    ['nombre' => 'Morado', 'hex' => '#6A1B9A', 'stock' => 10],
    ['nombre' => 'Naranja', 'hex' => '#FF6F00', 'stock' => 10]
];

try {
    // Eliminar colores existentes del producto 17 (si hay)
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
    echo "<tr style='background: #f0f0f0;'><th>Color</th><th>Código Hex</th><th>Vista Previa</th><th>Stock</th><th>Activo</th></tr>";
    foreach ($coloresActuales as $c) {
        $activo = $c['activo'] == 1 ? '✓ Sí' : '✗ No';
        echo "<tr>";
        echo "<td><strong>{$c['color_nombre']}</strong></td>";
        echo "<td><code>{$c['color_hex']}</code></td>";
        echo "<td style='text-align: center;'><div style='width: 60px; height: 60px; background-color: {$c['color_hex']}; border: 3px solid #333; border-radius: 8px; display: inline-block; box-shadow: 0 3px 10px rgba(0,0,0,0.3);'></div></td>";
        echo "<td style='text-align: center;'>{$c['stock']} unidades</td>";
        echo "<td style='text-align: center;'>{$activo}</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<hr>";
    echo "<div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px; color: white; margin: 20px 0;'>";
    echo "<h3 style='margin-top: 0;'>✅ Inserción Exitosa</h3>";
    echo "<p style='font-size: 16px;'>Se han insertado <strong>$insertados colores</strong> para el producto <strong>{$producto['nombre']}</strong></p>";
    echo "</div>";

    echo "<div style='margin: 30px 0;'>";
    echo "<a href='tienda.php' style='display: inline-block; padding: 12px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;'>🛍️ Ver en Tienda</a>";
    echo "<a href='admin/tienda.php' style='display: inline-block; padding: 12px 24px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>⚙️ Panel Admin</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='background: #ffebee; padding: 15px; border-left: 4px solid #f44336; margin: 20px 0;'>";
    echo "<h4 style='margin-top: 0; color: #c62828;'>❌ Error</h4>";
    echo "<p style='color: #d32f2f;'>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p style='color: #666;'><em>Puedes cerrar esta ventana.</em></p>";
?>
