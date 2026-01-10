<?php
require_once 'config/database.php';

// IMPORTANTE: Cambia este ID por el ID del producto al que quieres agregar colores
$producto_id = 1; // <<<--- CAMBIA ESTE VALOR

$pdo = getDBConnection();

// Verificar que el producto existe
$stmt = $pdo->prepare("SELECT nombre FROM productos WHERE id = ?");
$stmt->execute([$producto_id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    die("ERROR: El producto con ID $producto_id no existe. Cambia el valor de \$producto_id en este archivo.");
}

echo "<h2>Insertando colores para: {$producto['nombre']}</h2>";

// Colores basados en la imagen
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

try {
    $stmt = $pdo->prepare("
        INSERT INTO producto_colores (producto_id, color_nombre, color_hex, stock, activo)
        VALUES (?, ?, ?, ?, 1)
    ");

    $insertados = 0;
    foreach ($colores as $color) {
        // Verificar si el color ya existe para este producto
        $stmtCheck = $pdo->prepare("
            SELECT COUNT(*) FROM producto_colores
            WHERE producto_id = ? AND color_nombre = ?
        ");
        $stmtCheck->execute([$producto_id, $color['nombre']]);
        $existe = $stmtCheck->fetchColumn();

        if ($existe) {
            echo "<p style='color: orange;'>⚠️ Color '{$color['nombre']}' ya existe para este producto (omitido)</p>";
            continue;
        }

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
    echo "<h3 style='color: green;'>✓ Proceso completado: $insertados colores insertados</h3>";

    // Mostrar todos los colores del producto
    echo "<hr>";
    echo "<h3>Colores actuales del producto:</h3>";
    $stmtColores = $pdo->prepare("
        SELECT color_nombre, color_hex, stock, activo
        FROM producto_colores
        WHERE producto_id = ?
        ORDER BY color_nombre
    ");
    $stmtColores->execute([$producto_id]);
    $coloresActuales = $stmtColores->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Color</th><th>Hex</th><th>Preview</th><th>Stock</th><th>Activo</th></tr>";
    foreach ($coloresActuales as $c) {
        $activo = $c['activo'] == 1 ? 'Sí' : 'No';
        echo "<tr>";
        echo "<td>{$c['color_nombre']}</td>";
        echo "<td>{$c['color_hex']}</td>";
        echo "<td><div style='width: 50px; height: 50px; background-color: {$c['color_hex']}; border: 2px solid #333; border-radius: 50%;'></div></td>";
        echo "<td>{$c['stock']}</td>";
        echo "<td>{$activo}</td>";
        echo "</tr>";
    }
    echo "</table>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>ERROR: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>NOTA:</strong> Recuerda cambiar el valor de \$producto_id en la línea 5 de este archivo si quieres insertar colores para otro producto.</p>";
echo "<p><a href='temp_list_products.php'>Ver lista de productos disponibles</a></p>";
?>
