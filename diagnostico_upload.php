<?php
// Script de diagnóstico para problemas de carga de imágenes

echo "<h1>Diagnóstico de Carga de Archivos</h1>";
echo "<hr>";

// Configuración actual de PHP
echo "<h2>Configuración PHP Actual:</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th>Directiva</th><th>Valor</th><th>Estado</th></tr>";

$configs = [
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'max_execution_time' => ini_get('max_execution_time'),
    'max_input_time' => ini_get('max_input_time'),
    'memory_limit' => ini_get('memory_limit'),
    'file_uploads' => ini_get('file_uploads') ? 'Habilitado' : 'Deshabilitado'
];

foreach ($configs as $key => $value) {
    $status = '✓';
    $statusColor = 'green';

    if ($key === 'file_uploads' && $value === 'Deshabilitado') {
        $status = '✗ PROBLEMA';
        $statusColor = 'red';
    }

    if ($key === 'upload_max_filesize') {
        $bytes = ini_get('upload_max_filesize');
        if (preg_match('/^(\d+)([KMG])$/i', $bytes, $matches)) {
            $num = (int)$matches[1];
            $unit = strtoupper($matches[2]);
            if ($unit === 'K' && $num < 4096) { // menos de 4MB
                $status = '⚠️ Bajo';
                $statusColor = 'orange';
            }
        }
    }

    echo "<tr>";
    echo "<td><strong>$key</strong></td>";
    echo "<td><code>$value</code></td>";
    echo "<td style='color: $statusColor;'><strong>$status</strong></td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";

// Permisos del directorio de productos
echo "<h2>Permisos de Directorios:</h2>";
$directorios = [
    'img/productos',
    'img/flores'
];

echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th>Directorio</th><th>Existe</th><th>Escribible</th><th>Permisos</th></tr>";

foreach ($directorios as $dir) {
    $existe = is_dir($dir) ? '✓ Sí' : '✗ No';
    $escribible = is_writable($dir) ? '✓ Sí' : '✗ No';
    $permisos = is_dir($dir) ? substr(sprintf('%o', fileperms($dir)), -4) : 'N/A';

    $existeColor = is_dir($dir) ? 'green' : 'red';
    $escribibleColor = is_writable($dir) ? 'green' : 'red';

    echo "<tr>";
    echo "<td><code>$dir</code></td>";
    echo "<td style='color: $existeColor;'><strong>$existe</strong></td>";
    echo "<td style='color: $escribibleColor;'><strong>$escribible</strong></td>";
    echo "<td><code>$permisos</code></td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";

// Información del servidor
echo "<h2>Información del Servidor:</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th>Información</th><th>Valor</th></tr>";

$serverInfo = [
    'PHP Version' => PHP_VERSION,
    'Sistema Operativo' => PHP_OS,
    'Servidor Web' => $_SERVER['SERVER_SOFTWARE'] ?? 'Desconocido',
    'Document Root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Desconocido',
    'Ruta actual' => __DIR__
];

foreach ($serverInfo as $key => $value) {
    echo "<tr>";
    echo "<td><strong>$key</strong></td>";
    echo "<td><code>$value</code></td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";

// Test de carga
echo "<h2>Test de Carga de Archivo:</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_file'])) {
    echo "<div style='background: #e3f2fd; padding: 15px; border-left: 4px solid #2196F3; margin: 20px 0;'>";
    echo "<h3>Resultado del Test:</h3>";

    if ($_FILES['test_file']['error'] === UPLOAD_ERR_OK) {
        $fileSize = round($_FILES['test_file']['size'] / 1024, 2);
        echo "<p style='color: green;'><strong>✓ Archivo cargado correctamente</strong></p>";
        echo "<p><strong>Nombre:</strong> {$_FILES['test_file']['name']}</p>";
        echo "<p><strong>Tamaño:</strong> {$fileSize} KB</p>";
        echo "<p><strong>Tipo:</strong> {$_FILES['test_file']['type']}</p>";
        echo "<p><strong>Ubicación temporal:</strong> {$_FILES['test_file']['tmp_name']}</p>";

        // Intentar mover el archivo
        $destino = 'img/productos/test_upload_' . time() . '.jpg';
        if (move_uploaded_file($_FILES['test_file']['tmp_name'], $destino)) {
            echo "<p style='color: green;'><strong>✓ Archivo movido exitosamente a: $destino</strong></p>";
            echo "<p><img src='$destino' style='max-width: 300px; border: 2px solid #ddd;'></p>";
            echo "<p><button onclick=\"if(confirm('¿Eliminar archivo de prueba?')) { window.location.href='?delete=$destino'; }\">Eliminar archivo de prueba</button></p>";
        } else {
            echo "<p style='color: red;'><strong>✗ Error al mover el archivo</strong></p>";
        }
    } else {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'El archivo excede upload_max_filesize en php.ini',
            UPLOAD_ERR_FORM_SIZE => 'El archivo excede MAX_FILE_SIZE en el formulario HTML',
            UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
            UPLOAD_ERR_NO_FILE => 'No se subió ningún archivo',
            UPLOAD_ERR_NO_TMP_DIR => 'Falta el directorio temporal',
            UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en el disco',
            UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la carga'
        ];

        $errorCode = $_FILES['test_file']['error'];
        $errorMsg = $errorMessages[$errorCode] ?? "Error desconocido: $errorCode";

        echo "<p style='color: red;'><strong>✗ Error en la carga: $errorMsg</strong></p>";
    }

    echo "</div>";
}

// Eliminar archivo de prueba
if (isset($_GET['delete']) && file_exists($_GET['delete']) && strpos($_GET['delete'], 'test_upload_') !== false) {
    unlink($_GET['delete']);
    echo "<p style='color: green;'>✓ Archivo de prueba eliminado</p>";
    echo "<script>setTimeout(() => { window.location.href='diagnostico_upload.php'; }, 2000);</script>";
}

?>

<div style='background: #fff3e0; padding: 20px; border-left: 4px solid #ff9800; margin: 20px 0;'>
    <h3>Probar Carga de Archivo:</h3>
    <form method="POST" enctype="multipart/form-data">
        <p>Selecciona una imagen de prueba (máx. 4MB):</p>
        <input type="file" name="test_file" accept="image/*" required>
        <br><br>
        <button type="submit" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Probar Carga
        </button>
    </form>
</div>

<hr>
<div style='background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 20px 0;'>
    <h3>Recomendaciones:</h3>
    <ul>
        <li>Si ves errores de permisos, asegúrate que el directorio <code>img/productos</code> tenga permisos de escritura (755 o 775)</li>
        <li>Si el límite de carga es bajo, edita el archivo <code>.htaccess</code> o contacta con tu proveedor de hosting</li>
        <li>En producción, algunos servidores tienen límites adicionales (como mod_security o LiteSpeed)</li>
        <li>Verifica que no haya reglas de firewall bloqueando las cargas de archivos</li>
    </ul>
</div>

<hr>
<p style='text-align: center; color: #666;'>
    <a href="admin/tienda.php" style="display: inline-block; padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px;">← Volver al Panel Admin</a>
</p>
