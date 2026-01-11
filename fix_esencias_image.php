<?php
require_once 'config/database.php';

$pdo = getDBConnection();

echo "<h2>Diagnóstico y Corrección - Imagen de Esencias</h2>";

// Buscar producto de esencias
$stmt = $pdo->query("SELECT id, nombre, imagen FROM productos WHERE nombre LIKE '%esencia%' OR nombre LIKE '%Esencia%'");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($productos)) {
    echo "<p style='color: red;'>No se encontró ningún producto con 'esencia' en el nombre</p>";
    exit;
}

echo "<h3>Producto encontrado:</h3>";
foreach ($productos as $p) {
    echo "<div style='background: #f5f5f5; padding: 15px; margin: 10px 0; border-left: 4px solid #2196F3;'>";
    echo "<p><strong>ID:</strong> {$p['id']}</p>";
    echo "<p><strong>Nombre:</strong> {$p['nombre']}</p>";
    echo "<p><strong>Ruta actual:</strong> <code>{$p['imagen']}</code></p>";

    $rutaCompleta = __DIR__ . '/' . $p['imagen'];
    $existe = file_exists($rutaCompleta);

    if ($existe) {
        echo "<p style='color: green;'><strong>✓ El archivo existe</strong></p>";
        echo "<img src='{$p['imagen']}' style='max-width: 300px; border: 2px solid #ccc;'>";
    } else {
        echo "<p style='color: red;'><strong>✗ El archivo NO existe en la ruta especificada</strong></p>";

        // Buscar archivos similares
        echo "<h4>Buscando archivos similares en img/productos/:</h4>";
        $archivos = glob(__DIR__ . '/img/productos/esencia*');

        if (!empty($archivos)) {
            echo "<ul>";
            foreach ($archivos as $archivo) {
                $nombreArchivo = basename($archivo);
                $rutaRelativa = 'img/productos/' . $nombreArchivo;
                $tamano = round(filesize($archivo) / 1024, 2);

                echo "<li>";
                echo "<code>$nombreArchivo</code> ({$tamano} KB) ";
                echo "<button onclick=\"actualizarRuta({$p['id']}, '$rutaRelativa')\">Usar este archivo</button>";
                echo "</li>";
            }
            echo "</ul>";

            // Actualizar automáticamente a esencias.png si existe
            if (file_exists(__DIR__ . '/img/productos/esencias.png')) {
                echo "<hr>";
                echo "<h4>Actualizando automáticamente...</h4>";
                $stmtUpdate = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = ?");
                $stmtUpdate->execute(['img/productos/esencias.png', $p['id']]);
                echo "<p style='color: green;'><strong>✓ Imagen actualizada a: img/productos/esencias.png</strong></p>";
                echo "<p><a href='tienda.php' style='padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;'>Ver en Tienda</a></p>";
            }
        } else {
            echo "<p style='color: orange;'>No se encontraron archivos similares</p>";
        }
    }

    echo "</div>";
}

echo "<hr>";
echo "<script>
function actualizarRuta(id, ruta) {
    if (confirm('¿Actualizar la imagen a: ' + ruta + '?')) {
        fetch('', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'update_id=' + id + '&new_path=' + encodeURIComponent(ruta)
        }).then(() => location.reload());
    }
}
</script>";

// Manejar actualización manual
if (isset($_POST['update_id']) && isset($_POST['new_path'])) {
    $stmtUpdate = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = ?");
    $stmtUpdate->execute([$_POST['new_path'], $_POST['update_id']]);
    echo "<p style='color: green;'>✓ Actualizado</p>";
}
?>
