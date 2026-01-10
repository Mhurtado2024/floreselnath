<?php
require_once 'config/database.php';

try {
    $pdo = getDBConnection();

    echo "<h2>Creando sistema de colores para productos...</h2>";

    // 1. Crear tabla de colores para productos
    $sql = "CREATE TABLE IF NOT EXISTS producto_colores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        producto_id INT NOT NULL,
        color_nombre VARCHAR(50) NOT NULL,
        color_hex VARCHAR(7) NOT NULL,
        stock INT NOT NULL DEFAULT 0,
        activo TINYINT(1) DEFAULT 1,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
        INDEX idx_producto_id (producto_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";

    $pdo->exec($sql);
    echo "<p style='color: green;'>✓ Tabla 'producto_colores' creada exitosamente</p>";

    // 2. Verificar si existen productos de cremas (que suelen tener colores)
    $stmt = $pdo->query("SELECT id, nombre, stock FROM productos WHERE categoria LIKE '%Crema%' OR nombre LIKE '%Crema%' LIMIT 5");
    $cremas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($cremas) > 0) {
        echo "<h3>Productos encontrados para agregar colores de ejemplo:</h3>";
        echo "<ul>";

        // Colores predefinidos comunes para cremas/productos de belleza
        $coloresPredefinidos = [
            ['nombre' => 'Blanco', 'hex' => '#FFFFFF'],
            ['nombre' => 'Rosa', 'hex' => '#FFB6C1'],
            ['nombre' => 'Azul', 'hex' => '#87CEEB'],
            ['nombre' => 'Verde', 'hex' => '#90EE90'],
            ['nombre' => 'Amarillo', 'hex' => '#FFD700'],
            ['nombre' => 'Lavanda', 'hex' => '#E6E6FA']
        ];

        foreach ($cremas as $crema) {
            echo "<li><strong>{$crema['nombre']}</strong> - Stock actual: {$crema['stock']}</li>";

            // Agregar 3-4 colores aleatorios para cada crema como ejemplo
            $numColores = rand(3, 4);
            $coloresUsados = array_rand($coloresPredefinidos, $numColores);

            foreach ($coloresUsados as $idx) {
                $color = $coloresPredefinidos[$idx];
                $stockColor = rand(0, (int)($crema['stock'] / 3)); // Distribuir stock entre colores

                $stmtInsert = $pdo->prepare("
                    INSERT INTO producto_colores (producto_id, color_nombre, color_hex, stock, activo)
                    VALUES (?, ?, ?, ?, 1)
                ");
                $stmtInsert->execute([$crema['id'], $color['nombre'], $color['hex'], $stockColor]);

                echo "<div style='margin-left: 30px;'>- Color: {$color['nombre']} ({$color['hex']}) - Stock: {$stockColor}</div>";
            }
        }
        echo "</ul>";
        echo "<p style='color: green;'>✓ Colores de ejemplo agregados exitosamente</p>";
    }

    // 3. Mostrar resumen
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM producto_colores");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo "<h3>Resumen:</h3>";
    echo "<p>Total de colores registrados: <strong>$total</strong></p>";

    echo "<hr>";
    echo "<h3>Próximos pasos:</h3>";
    echo "<ol>";
    echo "<li>Los colores se han agregado de ejemplo. Puedes administrarlos desde el panel de admin.</li>";
    echo "<li>La tienda ahora mostrará un selector de colores para productos que tengan colores definidos.</li>";
    echo "<li>Los colores sin stock aparecerán deshabilitados automáticamente.</li>";
    echo "</ol>";

    echo "<p style='color: blue; margin-top: 20px;'><a href='tienda.php'>→ Ver tienda con selector de colores</a></p>";

} catch (Exception $e) {
    echo '<div style="color: red; padding: 20px; background: #fee;">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    echo '<pre>' . $e->getTraceAsString() . '</pre>';
}
?>
