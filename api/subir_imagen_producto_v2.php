<?php
/**
 * API alternativa para subir imágenes sin usar Base64
 * Usa FormData directamente para evitar problemas con JSON grandes
 */

header('Content-Type: application/json');
require_once '../config/session.php';
require_once '../config/database.php';

// Verificar autenticación de admin
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    // Verificar que hay un archivo
    if (!isset($_FILES['imagen'])) {
        throw new Exception('No se seleccionó archivo');
    }

    $errorCode = $_FILES['imagen']['error'];
    error_log("API v2: Error code: $errorCode");

    $file = $_FILES['imagen'];
    $filename = $file['name'];
    $tmpPath = $file['tmp_name'];

    error_log("API v2: Archivo recibido: $filename, tmp: $tmpPath, error: $errorCode");

    // Validar tipo
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        throw new Exception('Tipo de archivo no permitido: ' . $ext);
    }

    // SOLUCIÓN: Leer datos independientemente del error
    $imageData = null;

    // Método 1: Si tmp_name existe y es legible
    if (!empty($tmpPath) && is_readable($tmpPath)) {
        error_log("API v2: Leyendo desde tmp_name: $tmpPath");
        $imageData = file_get_contents($tmpPath);
    }

    // Método 2: Si el error es NO_TMP_DIR pero el tamaño indica que hay datos
    if (($imageData === null || $imageData === false) && $file['size'] > 0) {
        error_log("API v2: tmp_name no legible pero size > 0, intentando parsear multipart");

        // Parsear manualmente el multipart/form-data
        $input = file_get_contents('php://input');
        if (empty($input)) {
            throw new Exception('No se recibieron datos en el request');
        }

        error_log("API v2: Input length: " . strlen($input));

        // Extraer boundary
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (preg_match('/boundary=(.*)$/', $contentType, $matches)) {
            $boundary = '--' . $matches[1];
            $parts = explode($boundary, $input);

            foreach ($parts as $part) {
                if (strpos($part, 'name="imagen"') !== false) {
                    // Encontrar inicio de datos (después de headers)
                    $headerEnd = strpos($part, "\r\n\r\n");
                    if ($headerEnd !== false) {
                        $imageData = substr($part, $headerEnd + 4);
                        // Quitar el \r\n final
                        $imageData = rtrim($imageData, "\r\n");
                        error_log("API v2: Datos extraídos del multipart, tamaño: " . strlen($imageData));
                        break;
                    }
                }
            }
        }
    }

    if ($imageData === null || $imageData === false || empty($imageData)) {
        throw new Exception('No se pudo leer el archivo - tamaño: ' . ($file['size'] ?? 0) . ', tmp: ' . ($tmpPath ?? 'empty'));
    }

    error_log("API v2: Archivo leído correctamente, tamaño: " . strlen($imageData) . " bytes");

    // Validar tamaño
    $imageSize = strlen($imageData);
    if ($imageSize > 8 * 1024 * 1024) {
        throw new Exception('La imagen es muy grande (máximo 8MB)');
    }

    // Crear directorio si no existe
    $uploadDir = dirname(__DIR__) . '/img/productos/';
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception('No se pudo crear el directorio de productos');
        }
    }

    // Generar nombre de archivo único
    $basename = pathinfo($filename, PATHINFO_FILENAME);
    $basename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $basename);
    $basename = substr($basename, 0, 50);
    $extension = $ext === 'jpeg' ? 'jpg' : $ext;
    $newFilename = $basename . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $newFilename;

    error_log("API v2: Guardando en: $filepath");

    // Guardar imagen directamente
    if (file_put_contents($filepath, $imageData) === false) {
        throw new Exception('Error al guardar la imagen');
    }

    // Verificar
    if (!file_exists($filepath)) {
        throw new Exception('El archivo no se guardó correctamente');
    }

    error_log("API v2: Imagen guardada exitosamente");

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
    error_log("API v2 ERROR: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
