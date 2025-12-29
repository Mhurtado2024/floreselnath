<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Verificar que es una petición del administrador
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = getDBConnection();

    switch ($metodo) {
        case 'GET':
            // Obtener imágenes del carrusel por sección (opcional)
            $seccion = $_GET['seccion'] ?? null;

            if ($seccion) {
                $stmt = $pdo->prepare("
                    SELECT * FROM carrusel
                    WHERE seccion = ?
                    ORDER BY orden ASC, id DESC
                ");
                $stmt->execute([$seccion]);
            } else {
                // Obtener todas las secciones
                $stmt = $pdo->query("
                    SELECT * FROM carrusel
                    ORDER BY seccion, orden ASC, id DESC
                ");
            }

            $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Obtener lista de secciones únicas
            $stmtSecciones = $pdo->query("SELECT DISTINCT seccion FROM carrusel ORDER BY seccion");
            $secciones = $stmtSecciones->fetchAll(PDO::FETCH_COLUMN);

            echo json_encode([
                'success' => true,
                'slides' => $slides,
                'secciones' => $secciones
            ]);
            break;

        case 'POST':
            // Crear nueva imagen de carrusel
            $seccion = $_POST['seccion'] ?? 'index';
            $titulo = $_POST['titulo'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $enlace = $_POST['enlace'] ?? '';
            $orden = $_POST['orden'] ?? 0;
            $activo = isset($_POST['activo']) ? (int)$_POST['activo'] : 1;

            // Manejo de la imagen
            if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('No se ha subido ninguna imagen o hubo un error');
            }

            $imagen = $_FILES['imagen'];
            $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $extension = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $extensionesPermitidas)) {
                throw new Exception('Formato de imagen no permitido. Use: ' . implode(', ', $extensionesPermitidas));
            }

            // SEGURIDAD: Validar que es realmente una imagen
            $imageInfo = @getimagesize($imagen['tmp_name']);
            if ($imageInfo === false) {
                throw new Exception('El archivo no es una imagen válida');
            }

            // SEGURIDAD: Validar tipo MIME
            $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($imageInfo['mime'], $tiposPermitidos)) {
                throw new Exception('Tipo MIME no permitido: ' . $imageInfo['mime']);
            }

            // SEGURIDAD: Validar tamaño máximo (5MB)
            $maxSize = 5 * 1024 * 1024; // 5MB en bytes
            if ($imagen['size'] > $maxSize) {
                throw new Exception('La imagen excede el tamaño máximo de 5MB');
            }

            // Crear directorio si no existe
            $directorioDestino = '../img/carousel/';
            if (!file_exists($directorioDestino)) {
                mkdir($directorioDestino, 0777, true);
            }

            // Generar nombre único para la imagen
            $nombreArchivo = 'slide_' . time() . '_' . uniqid() . '.' . $extension;
            $rutaDestino = $directorioDestino . $nombreArchivo;

            if (!move_uploaded_file($imagen['tmp_name'], $rutaDestino)) {
                throw new Exception('Error al guardar la imagen');
            }

            // Guardar en la base de datos
            $rutaRelativa = 'img/carousel/' . $nombreArchivo;
            $stmt = $pdo->prepare("
                INSERT INTO carrusel (seccion, titulo, descripcion, imagen, enlace, orden, activo)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$seccion, $titulo, $descripcion, $rutaRelativa, $enlace, $orden, $activo]);

            echo json_encode([
                'success' => true,
                'message' => 'Imagen agregada al carrusel exitosamente',
                'id' => $pdo->lastInsertId()
            ]);
            break;

        case 'PUT':
            // Actualizar imagen del carrusel
            parse_str(file_get_contents("php://input"), $_PUT);

            $id = $_PUT['id'] ?? null;
            if (!$id) {
                throw new Exception('ID no proporcionado');
            }

            $seccion = $_PUT['seccion'] ?? 'index';
            $titulo = $_PUT['titulo'] ?? '';
            $descripcion = $_PUT['descripcion'] ?? '';
            $enlace = $_PUT['enlace'] ?? '';
            $orden = $_PUT['orden'] ?? 0;
            $activo = isset($_PUT['activo']) ? (int)$_PUT['activo'] : 1;

            $stmt = $pdo->prepare("
                UPDATE carrusel
                SET seccion = ?, titulo = ?, descripcion = ?, enlace = ?, orden = ?, activo = ?
                WHERE id = ?
            ");
            $stmt->execute([$seccion, $titulo, $descripcion, $enlace, $orden, $activo, $id]);

            echo json_encode([
                'success' => true,
                'message' => 'Slide actualizado exitosamente'
            ]);
            break;

        case 'DELETE':
            // Eliminar imagen del carrusel
            parse_str(file_get_contents("php://input"), $_DELETE);

            $id = $_DELETE['id'] ?? null;
            if (!$id) {
                throw new Exception('ID no proporcionado');
            }

            // Obtener la ruta de la imagen antes de eliminar
            $stmt = $pdo->prepare("SELECT imagen FROM carrusel WHERE id = ?");
            $stmt->execute([$id]);
            $slide = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($slide) {
                // Eliminar archivo físico
                $rutaImagen = '../' . $slide['imagen'];
                if (file_exists($rutaImagen)) {
                    unlink($rutaImagen);
                }

                // Eliminar de la base de datos
                $stmt = $pdo->prepare("DELETE FROM carrusel WHERE id = ?");
                $stmt->execute([$id]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Slide eliminado exitosamente'
                ]);
            } else {
                throw new Exception('Slide no encontrado');
            }
            break;

        default:
            throw new Exception('Método no permitido');
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
