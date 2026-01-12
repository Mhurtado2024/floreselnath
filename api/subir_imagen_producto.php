<?php
/**
 * API para subir imágenes de productos usando Base64
 * Esto evita el problema del directorio temporal de PHP
 */

header('Content-Type: application/json');
require_once '../config/session.php';

// Verificar autenticación de admin
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    // Obtener datos JSON
    $input = file_get_contents('php://input');
    error_log("API subir_imagen: Received input length: " . strlen($input));
    error_log("API subir_imagen: First 200 chars: " . substr($input, 0, 200));
    error_log("API subir_imagen: Last 200 chars: " . substr($input, -200));
    error_log("API subir_imagen: Content-Type: " . ($_SERVER['CONTENT_TYPE'] ?? 'not set'));

    // Verificar si el input está vacío
    if (empty($input)) {
        throw new Exception('No se recibieron datos');
    }

    // Intentar decodificar JSON
    $data = json_decode($input, true);
    error_log("API subir_imagen: JSON decode result: " . ($data ? 'SUCCESS' : 'FAILED'));
    error_log("API subir_imagen: JSON error: " . json_last_error_msg());
    error_log("API subir_imagen: JSON error code: " . json_last_error());

    if ($data) {
        error_log("API subir_imagen: Has 'image' key: " . (isset($data['image']) ? 'YES' : 'NO'));
        error_log("API subir_imagen: Has 'filename' key: " . (isset($data['filename']) ? 'YES' : 'NO'));
        if (isset($data['image'])) {
            error_log("API subir_imagen: Image data length: " . strlen($data['image']));
        }
    }

    if (!$data) {
        // Intentar encontrar el problema específico
        $jsonError = json_last_error();
        $errorDetails = '';

        switch ($jsonError) {
            case JSON_ERROR_DEPTH:
                $errorDetails = 'Profundidad máxima excedida';
                break;
            case JSON_ERROR_STATE_MISMATCH:
                $errorDetails = 'JSON inválido o malformado';
                break;
            case JSON_ERROR_CTRL_CHAR:
                $errorDetails = 'Error de carácter de control';
                break;
            case JSON_ERROR_SYNTAX:
                $errorDetails = 'Error de sintaxis - JSON malformado';
                break;
            case JSON_ERROR_UTF8:
                $errorDetails = 'Caracteres UTF-8 malformados';
                break;
            default:
                $errorDetails = json_last_error_msg();
        }

        throw new Exception('Datos inválidos - ' . $errorDetails . ' (Input length: ' . strlen($input) . ')');
    }

    $imageData = $data['image'] ?? '';
    $filename = $data['filename'] ?? 'producto_' . time() . '.jpg';

    if (empty($imageData)) {
        throw new Exception('No se proporcionó imagen');
    }

    // Verificar que es una imagen base64 válida
    if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
        // Quitar el prefijo data:image/xxx;base64,
        $imageData = substr($imageData, strpos($imageData, ',') + 1);
        $type = strtolower($type[1]); // jpg, png, gif, webp

        // Validar tipo de imagen
        if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            throw new Exception('Tipo de imagen no permitido: ' . $type);
        }
    } else {
        throw new Exception('Formato de imagen inválido. Debe ser base64.');
    }

    // Decodificar base64
    $imageData = base64_decode($imageData);

    if ($imageData === false) {
        throw new Exception('Error al decodificar imagen base64');
    }

    // Validar tamaño (máximo 4MB)
    $imageSize = strlen($imageData);
    if ($imageSize > 4 * 1024 * 1024) {
        throw new Exception('La imagen es muy grande (máximo 4MB)');
    }

    // Crear directorio si no existe
    $uploadDir = dirname(__DIR__) . '/img/productos/';
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception('No se pudo crear el directorio de productos');
        }
    }

    // Generar nombre de archivo único y seguro
    $pathinfo = pathinfo($filename);
    $basename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $pathinfo['filename']);
    $basename = substr($basename, 0, 50); // Limitar longitud
    $extension = $type === 'jpeg' ? 'jpg' : $type;
    $newFilename = $basename . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $newFilename;

    // Guardar imagen
    if (file_put_contents($filepath, $imageData) === false) {
        throw new Exception('Error al guardar la imagen en el servidor');
    }

    // Verificar que el archivo se guardó correctamente
    if (!file_exists($filepath)) {
        throw new Exception('El archivo no se guardó correctamente');
    }

    // Devolver ruta relativa
    $relativePath = 'img/productos/' . $newFilename;

    echo json_encode([
        'success' => true,
        'message' => 'Imagen subida exitosamente',
        'path' => $relativePath,
        'filename' => $newFilename,
        'size' => $imageSize
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
