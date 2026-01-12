<?php
/**
 * API para subir imágenes usando Base64
 * Este método evita completamente el problema de upload_tmp_dir
 */

require_once '../config/session.php';
require_once '../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

try {
    // Leer JSON del body
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Datos JSON inválidos']);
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
    $producto_id = $data['producto_id'] ?? null;

    // Validar que sea una imagen
    $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    if (!in_array($tipoMime, $tiposPermitidos)) {
        echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido']);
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
    $uploadDir = '../img/productos/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generar nombre único
    $newFilename = 'producto_' . time() . '_' . uniqid() . '.' . $ext;
    $uploadPath = $uploadDir . $newFilename;
    $rutaRelativa = 'img/productos/' . $newFilename;

    // Guardar imagen
    if (file_put_contents($uploadPath, $imageData) === false) {
        echo json_encode(['success' => false, 'message' => 'Error al guardar imagen en el servidor']);
        exit;
    }

    // Si es para un producto específico y hay imagen anterior, eliminarla
    if ($producto_id) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT imagen FROM productos WHERE id = ?");
        $stmt->execute([$producto_id]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($producto && $producto['imagen'] && file_exists('../' . $producto['imagen'])) {
            @unlink('../' . $producto['imagen']);
        }
    }

    echo json_encode([
        'success' => true,
        'message' => 'Imagen subida correctamente',
        'ruta' => $rutaRelativa,
        'nombre' => $newFilename,
        'tamano' => $tamano
    ]);

} catch (Exception $e) {
    error_log("upload_imagen_base64.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error del servidor: ' . $e->getMessage()
    ]);
}
