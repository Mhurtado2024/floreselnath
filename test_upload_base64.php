<?php
/**
 * Test de subida usando SOLO Base64 (evita upload_tmp_dir completamente)
 */

require_once 'config/database.php';

// Crear tabla si no existe
try {
    $pdo = getDBConnection();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS test_imagenes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            ruta_imagen VARCHAR(500) NOT NULL,
            fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            tamano INT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
} catch (Exception $e) {
    die("Error de base de datos: " . $e->getMessage());
}

$mensaje = '';
$error = '';
$debug = '';

// Guardar en BD si viene la ruta de imagen ya subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ruta_imagen'])) {
    try {
        $rutaImagen = $_POST['ruta_imagen'];
        $nombreOriginal = $_POST['nombre_original'];
        $tamano = intval($_POST['tamano']);

        $stmt = $pdo->prepare("
            INSERT INTO test_imagenes (nombre, ruta_imagen, tamano)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$nombreOriginal, $rutaImagen, $tamano]);

        $mensaje = "✓ Imagen guardada correctamente en la base de datos";
    } catch (Exception $e) {
        $error = "Error al guardar en BD: " . $e->getMessage();
    }
}

// Debug: Mostrar datos POST recibidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $debug = '<div class="alert alert-info">';
    $debug .= '<strong>Debug - Datos recibidos:</strong><br>';
    $debug .= 'Método: ' . $_SERVER['REQUEST_METHOD'] . '<br>';
    $debug .= 'POST keys: ' . implode(', ', array_keys($_POST)) . '<br>';
    $debug .= 'imagen_base64 existe: ' . (isset($_POST['imagen_base64']) ? 'SÍ' : 'NO') . '<br>';
    if (isset($_POST['imagen_base64'])) {
        $debug .= 'imagen_base64 length: ' . strlen($_POST['imagen_base64']) . '<br>';
    }
    $debug .= '</div>';
}

// Procesar subida Base64
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['imagen_base64'])) {
    try {
        error_log("test_upload_base64.php: Iniciando procesamiento");
        error_log("test_upload_base64.php: POST data: " . print_r(array_keys($_POST), true));

        $imagenBase64 = $_POST['imagen_base64'];
        $nombreOriginal = $_POST['nombre_original'];
        $tipoMime = $_POST['tipo_mime'];

        error_log("test_upload_base64.php: Nombre: $nombreOriginal, Tipo: $tipoMime");
        error_log("test_upload_base64.php: Base64 length: " . strlen($imagenBase64));

        // Remover prefijo data:image/...;base64,
        if (strpos($imagenBase64, 'base64,') !== false) {
            $imagenBase64 = explode('base64,', $imagenBase64)[1];
        }

        // Decodificar
        $imageData = base64_decode($imagenBase64);

        if ($imageData === false) {
            throw new Exception('Error al decodificar Base64');
        }

        $tamano = strlen($imageData);

        // Validar tamaño
        if ($tamano > 4 * 1024 * 1024) {
            throw new Exception('Imagen muy grande (máximo 4MB)');
        }

        // Obtener extensión
        $ext = 'jpg';
        if (strpos($tipoMime, 'png') !== false) $ext = 'png';
        elseif (strpos($tipoMime, 'webp') !== false) $ext = 'webp';

        // Crear directorio
        $imgDir = __DIR__ . '/img/test';
        if (!file_exists($imgDir)) {
            mkdir($imgDir, 0755, true);
        }

        // Generar nombre
        $newName = 'test_' . time() . '.' . $ext;
        $destino = $imgDir . '/' . $newName;
        $rutaRelativa = 'img/test/' . $newName;

        // Guardar
        if (file_put_contents($destino, $imageData) === false) {
            throw new Exception('Error al guardar archivo');
        }

        // Guardar en BD
        $stmt = $pdo->prepare("
            INSERT INTO test_imagenes (nombre, ruta_imagen, tamano)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$nombreOriginal, $rutaRelativa, $tamano]);

        $mensaje = "✓ Imagen subida correctamente usando Base64 (" . number_format($tamano / 1024, 2) . " KB)";

    } catch (Exception $e) {
        $error = "✗ Error: " . $e->getMessage();
    }
}

// Obtener imágenes
$imagenes = [];
try {
    $stmt = $pdo->query("SELECT * FROM test_imagenes ORDER BY fecha_subida DESC");
    $imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Error al obtener imágenes: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Upload Base64</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 10px; }
        .imagen-galeria { width: 150px; height: 150px; object-fit: cover; margin: 10px; border-radius: 8px; }
        .preview { max-width: 300px; margin: 20px 0; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">🎨 Test de Upload con Base64</h1>
        <p class="text-muted">Este método NO usa upload_tmp_dir y debería funcionar siempre</p>

        <?php if ($debug): ?>
            <?php echo $debug; ?>
        <?php endif; ?>

        <?php if ($mensaje): ?>
            <div class="alert alert-success"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form id="form-upload" method="POST">
            <input type="hidden" name="imagen_base64" id="imagen_base64">
            <input type="hidden" name="nombre_original" id="nombre_original">
            <input type="hidden" name="tipo_mime" id="tipo_mime">

            <div class="mb-3">
                <label for="imagen" class="form-label">Selecciona una imagen:</label>
                <input type="file" class="form-control" id="imagen" accept="image/*" required>
            </div>

            <div id="preview-container"></div>

            <button type="submit" class="btn btn-primary">📤 Subir Imagen (Base64)</button>
        </form>

        <hr class="my-5">

        <h2>🖼️ Galería de Imágenes</h2>
        <?php if (empty($imagenes)): ?>
            <p class="text-muted">No hay imágenes subidas todavía. ¡Sube la primera!</p>
        <?php else: ?>
            <div class="d-flex flex-wrap">
                <?php foreach ($imagenes as $img): ?>
                    <div>
                        <img src="<?php echo htmlspecialchars($img['ruta_imagen']); ?>"
                             alt="<?php echo htmlspecialchars($img['nombre']); ?>"
                             class="imagen-galeria">
                        <p class="text-center small"><?php echo htmlspecialchars($img['nombre']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const imagenInput = document.getElementById('imagen');
        const previewContainer = document.getElementById('preview-container');
        const form = document.getElementById('form-upload');

        // Preview
        imagenInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validar tamaño
                if (file.size > 4 * 1024 * 1024) {
                    alert('La imagen es muy grande (máximo 4MB)');
                    imagenInput.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                // Mostrar preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                        <p class="text-success">✓ Imagen lista para subir:</p>
                        <img src="${e.target.result}" class="preview" alt="Preview">
                        <p class="small text-muted">Tamaño: ${(file.size / 1024).toFixed(2)} KB</p>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });

        // Submit - Usar fetch con JSON en lugar de form submit
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const file = imagenInput.files[0];
            if (!file) {
                alert('Selecciona una imagen');
                return;
            }

            // Mostrar mensaje de espera
            previewContainer.innerHTML += '<p class="text-info">⏳ Convirtiendo a Base64 y enviando...</p>';

            try {
                // Convertir a Base64
                const base64 = await new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onload = e => resolve(e.target.result);
                    reader.onerror = reject;
                    reader.readAsDataURL(file);
                });

                const base64Size = base64.length;
                const fileSizeKB = (file.size / 1024).toFixed(2);
                const base64SizeKB = (base64Size / 1024).toFixed(2);

                console.log('Archivo original:', fileSizeKB, 'KB');
                console.log('Base64:', base64SizeKB, 'KB');

                // Verificar tamaño del POST (10MB por defecto en el servidor)
                if (base64Size > 10 * 1024 * 1024) {
                    alert('La imagen es muy grande incluso en Base64 (' + base64SizeKB + ' KB). Intenta con una imagen más pequeña (menos de 3MB).');
                    previewContainer.innerHTML = previewContainer.innerHTML.replace('⏳ Convirtiendo', '❌ Imagen muy grande');
                    return;
                }

                console.log('Enviando con fetch...');
                previewContainer.innerHTML += '<p class="text-info">📤 Enviando al servidor...</p>';

                // Enviar con fetch (JSON) - usando API de test sin autenticación
                const response = await fetch('api/upload_imagen_test.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        imagen: base64,
                        nombre: file.name,
                        tipo: file.type
                    })
                });

                const data = await response.json();
                console.log('Respuesta del servidor:', data);

                if (data.success) {
                    // Guardar en base de datos usando PHP
                    const formData = new FormData();
                    formData.append('ruta_imagen', data.ruta);
                    formData.append('nombre_original', file.name);
                    formData.append('tamano', data.tamano);

                    const saveResponse = await fetch('', {
                        method: 'POST',
                        body: formData
                    });

                    // Recargar página para ver el resultado
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                    previewContainer.innerHTML = previewContainer.innerHTML.replace('📤 Enviando', '❌ Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error al procesar la imagen: ' + error.message);
                previewContainer.innerHTML = previewContainer.innerHTML.replace('⏳ Convirtiendo', '❌ Error');
            }
        });
    </script>
</body>
</html>
