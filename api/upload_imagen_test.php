<?php
/**
 * API para subir imágenes usando Base64 - VERSION DE TEST (sin autenticación)
 * SOLO PARA PRUEBAS - NO USAR EN PRODUCCIÓN
 */

header('Content-Type: application/json');

try {
    // Leer JSON del body
    $input = file_get_contents('php://input');
    $inputLength = strlen($input);

    error_log("upload_imagen_test.php: Input length: $inputLength bytes");

    $data = json_decode($input, true);

    if (!$data) {
        $jsonError = json_last_error_msg();
        error_log("upload_imagen_test.php: JSON decode failed: $jsonError");
        echo json_encode([
            'success' => false,
            'message' => 'Datos JSON inválidos: ' . $jsonError,
            'input_length' => $inputLength,
            'post_max_size' => ini_get('post_max_size'),
            'memory_limit' => ini_get('memory_limit')
        ]);
        exit;
    }

    // Validar que tenemos los datos necesarios
    if (empty($data['imagen']) || empty($data['nombre']) || empty($data['tipo'])) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos: imagen, nombre o tipo']);
        exit;
    }

    $imagenBase64 = $data['imagen'];
    $nombreOriginal = $data['nombre'];
    $tipoMime = $data['tipo'];

    // Validar que sea una imagen
    $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    if (!in_array($tipoMime, $tiposPermitidos)) {
        echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido: ' . $tipoMime]);
        exit;
    }

    // Remover el prefijo data:image/...;base64, si existe
    if (strpos($imagenBase64, 'base64,') !== false) {
        $imagenBase64 = explode('base64,', $imagenBase64)[1];
    }

    // Decodificar Base64
    $imageData = base64_decode($imagenBase64);

    if ($imageData === false) {
        echo json_encode(['success' => false, 'message' => 'Error al decodificar imagen Base64']);
        exit;
    }

    // Validar tamaño (4MB máximo)
    $tamano = strlen($imageData);
    if ($tamano > 4 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'La imagen es muy grande (máximo 4MB)']);
        exit;
    }

    // Obtener extensión del tipo MIME
    $extensiones = [
        'image/jpeg' => 'jpg',
        'image/jpg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];
    $ext = $extensiones[$tipoMime] ?? 'jpg';

    // Crear directorio si no existe
    $uploadDir = '../img/test/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generar nombre único
    $newFilename = 'test_' . time() . '_' . uniqid() . '.' . $ext;
    $uploadPath = $uploadDir . $newFilename;
    $rutaRelativa = 'img/test/' . $newFilename;

    // Guardar imagen
    if (file_put_contents($uploadPath, $imageData) === false) {
        echo json_encode(['success' => false, 'message' => 'Error al guardar imagen en el servidor']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Imagen subida correctamente',
        'ruta' => $rutaRelativa,
        'nombre' => $newFilename,
        'tamano' => $tamano
    ]);

} catch (Exception $e) {
    error_log("upload_imagen_test.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error del servidor: ' . $e->getMessage()
    ]);
}
