<?php
require_once 'config/session.php';
require_once 'config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin/login.php');
    exit;
}

$pdo = getDBConnection();

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Subir Imagen a Producto</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .producto-preview { border: 2px solid #ddd; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .producto-preview img { max-width: 200px; border-radius: 5px; }
    </style>
</head>
<body>
<div class='container'>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $productoId = intval($_POST['producto_id']);

    // NO usar upload_tmp_dir - mover directamente
    if ($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['imagen']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            // Sanitizar nombre
            $nombreBase = pathinfo($filename, PATHINFO_FILENAME);
            $nombreBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nombreBase);
            $nombreBase = substr($nombreBase, 0, 50);

            $newFilename = $nombreBase . '.' . $ext;
            $uploadPath = 'img/productos/' . $newFilename;

            if (file_exists($uploadPath)) {
                $newFilename = $nombreBase . '_' . time() . '.' . $ext;
                $uploadPath = 'img/productos/' . $newFilename;
            }

            // Mover archivo directamente sin usar tmp
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadPath)) {
                // Actualizar base de datos
                $stmt = $pdo->prepare("UPDATE productos SET imagen = ? WHERE id = ?");
                $stmt->execute([$uploadPath, $productoId]);

                echo "<div class='alert alert-success'>
                    <h4>✅ Imagen subida correctamente</h4>
                    <p>Archivo: <code>$uploadPath</code></p>
                    <img src='$uploadPath' class='img-fluid mt-3' style='max-width: 300px;'>
                </div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Error al mover el archivo</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>❌ Formato no permitido</div>";
        }
    } else {
        $errores = [
            UPLOAD_ERR_INI_SIZE => 'Archivo muy grande (límite del servidor)',
            UPLOAD_ERR_FORM_SIZE => 'Archivo muy grande (límite del formulario)',
            UPLOAD_ERR_PARTIAL => 'Archivo subido parcialmente',
            UPLOAD_ERR_NO_FILE => 'No se seleccionó archivo',
            UPLOAD_ERR_NO_TMP_DIR => 'Falta directorio temporal',
            UPLOAD_ERR_CANT_WRITE => 'Error al escribir en disco',
        ];
        $errorMsg = $errores[$_FILES['imagen']['error']] ?? 'Error desconocido';
        echo "<div class='alert alert-danger'>❌ Error: $errorMsg</div>";
    }
}

// Obtener productos sin imagen
$stmt = $pdo->query("SELECT id, nombre, imagen FROM productos WHERE imagen IS NULL OR imagen = '' ORDER BY id DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($productos)) {
    echo "<div class='alert alert-info'>✓ Todos los productos tienen imagen</div>";
    echo "<p><a href='admin/tienda.php' class='btn btn-primary'>← Volver al Panel Admin</a></p>";
} else {
    echo "<h2>Productos sin Imagen</h2>";
    echo "<p class='text-muted'>Selecciona un producto y sube su imagen:</p>";

    foreach ($productos as $p) {
        echo "<div class='producto-preview'>
            <h5>#{$p['id']} - {$p['nombre']}</h5>
            <form method='POST' enctype='multipart/form-data' class='mt-3'>
                <input type='hidden' name='producto_id' value='{$p['id']}'>
                <div class='row'>
                    <div class='col-md-8'>
                        <input type='file' name='imagen' class='form-control' accept='image/*' required>
                    </div>
                    <div class='col-md-4'>
                        <button type='submit' class='btn btn-success w-100'>Subir Imagen</button>
                    </div>
                </div>
            </form>
        </div>";
    }
}

echo "<hr><p><a href='admin/tienda.php' class='btn btn-secondary'>← Volver al Panel Admin</a></p>";
echo "</div></body></html>";
?>
