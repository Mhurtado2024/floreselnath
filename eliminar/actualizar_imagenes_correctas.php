<?php
require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    // Actualizar las rutas de imágenes correctas
    $updates = [
        1 => 'img/productos/flores-bach-general.png',
        2 => 'img/productos/flores-bach-astrologico.jpg',
        3 => 'img/productos/crema-corporal.png',
        4 => 'img/productos/crema-facial.png'
    ];

    foreach ($updates as $id => $ruta) {
        $stmt = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = ?");
        $stmt->execute([$ruta, $id]);
        echo "✓ Producto ID $id actualizado a: $ruta<br>";
    }

    echo "<br><strong>¡Actualización completada!</strong><br><br>";

    // Mostrar resultados
    echo "<h3>Productos actualizados:</h3>";
    $stmt = $pdo->query("SELECT id, nombre, imagen FROM productos ORDER BY id");
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Imagen</th></tr>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['nombre']}</td>";
        echo "<td>{$row['imagen']}</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<br><a href='tienda.php'>Ver Tienda</a> | <a href='ver_productos.php'>Verificar Productos</a>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
