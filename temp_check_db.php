<?php
require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    // Obtener estructura de la tabla productos
    $stmt = $pdo->query('DESCRIBE productos');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Estructura de la tabla 'productos':</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($col['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<h2>Ejemplo de productos (primeros 3):</h2>";
    $stmt = $pdo->query('SELECT * FROM productos LIMIT 3');
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($productos);
    echo "</pre>";

} catch (Exception $e) {
    echo '<div style="color: red; padding: 20px; background: #fee;">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
