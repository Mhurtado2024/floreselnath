<?php
require_once 'config/database.php';

$pdo = getDBConnection();

echo "<h2>Corrección de Colores: Mover del Producto 1 al Producto 13</h2>";

// Verificar que ambos productos existen
$stmt = $pdo->prepare("SELECT id, nombre FROM productos WHERE id IN (1, 13)");
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($productos) < 2) {
    die("<p style='color: red;'>ERROR: No se encontraron ambos productos (1 y 13)</p>");
}

foreach ($productos as $p) {
    echo "<p><strong>Producto ID {$p['id']}:</strong> {$p['nombre']}</p>";
}

echo "<hr>";

try {
    // Paso 1: Eliminar colores del producto 1
    echo "<h3>Paso 1: Eliminando colores del producto ID 1...</h3>";

    $stmtDelete = $pdo->prepare("DELETE FROM producto_colores WHERE producto_id = 1");
    $stmtDelete->execute();
    $eliminados = $stmtDelete->rowCount();

    echo "<p style='color: orange;'>✓ Se eliminaron {$eliminados} colores del producto 1</p>";

    // Paso 2: Insertar colores en el producto 13
    echo "<h3>Paso 2: Insertando colores en el producto ID 13...</h3>";

    $colores = [
        ['nombre' => 'Amarillo', 'hex' => '#FFD700', 'stock' => 10],
        ['nombre' => 'Lavanda', 'hex' => '#E6E6FA', 'stock' => 10],
        ['nombre' => 'Naranja', 'hex' => '#FF8C00', 'stock' => 10],
        ['nombre' => 'Púrpura', 'hex' => '#9370DB', 'stock' => 10],
        ['nombre' => 'Verde', 'hex' => '#32CD32', 'stock' => 10],
        ['nombre' => 'Celeste', 'hex' => '#87CEEB', 'stock' => 10],
        ['nombre' => 'Rosa', 'hex' => '#FFB6C1', 'stock' => 10],
        ['nombre' => 'Azul Royal', 'hex' => '#4169E1', 'stock' => 10],
        ['nombre' => 'Blanco', 'hex' => '#FFFFFF', 'stock' => 10],
        ['nombre' => 'Negro', 'hex' => '#000000', 'stock' => 10]
    ];

    $stmt = $pdo->prepare("
        INSERT INTO producto_colores (producto_id, color_nombre, color_hex, stock, activo)
        VALUES (?, ?, ?, ?, 1)
    ");

    $insertados = 0;
    foreach ($colores as $color) {
        $stmt->execute([
            13, // producto_id correcto
            $color['nombre'],
            $color['hex'],
            $color['stock']
        ]);
        $insertados++;
        echo "<p style='color: green;'>✓ Color '{$color['nombre']}' insertado en producto 13</p>";
    }

    echo "<hr>";
    echo "<h3 style='color: green;'>✅ Corrección completada exitosamente</h3>";
    echo "<p><strong>Resumen:</strong></p>";
    echo "<ul>";
    echo "<li>Colores eliminados del producto 1: <strong>{$eliminados}</strong></li>";
    echo "<li>Colores insertados en el producto 13: <strong>{$insertados}</strong></li>";
    echo "</ul>";

    // Mostrar colores actuales del producto 13
    echo "<hr>";
    echo "<h3>Colores actuales del Producto 13:</h3>";

    $stmtColores = $pdo->prepare("
        SELECT color_nombre, color_hex, stock, activo
        FROM producto_colores
        WHERE producto_id = 13
        ORDER BY color_nombre
    ");
    $stmtColores->execute();
    $coloresActuales = $stmtColores->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Color</th><th>Hex</th><th>Vista Previa</th><th>Stock</th><th>Activo</th></tr>";
    foreach ($coloresActuales as $c) {
        $activo = $c['activo'] == 1 ? '✓ Sí' : '✗ No';
        echo "<tr>";
        echo "<td><strong>{$c['color_nombre']}</strong></td>";
        echo "<td>{$c['color_hex']}</td>";
        echo "<td><div style='width: 50px; height: 50px; background-color: {$c['color_hex']}; border: 2px solid #333; border-radius: 50%; display: inline-block;'></div></td>";
        echo "<td>{$c['stock']} unidades</td>";
        echo "<td>{$activo}</td>";
        echo "</tr>";
    }
    echo "</table>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ ERROR: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p style='color: #666;'><em>Puedes cerrar esta ventana. Los colores han sido corregidos.</em></p>";
?>
