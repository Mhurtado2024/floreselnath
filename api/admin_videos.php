<?php
require_once '../config/session.php';
require_once '../config/database.php';
header('Content-Type: application/json');

// Verificar que el usuario esté autenticado como admin
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    $pdo = getDBConnection();
    $accion = $_GET['accion'] ?? null;

    switch ($accion) {
        case 'listar':
            // Listar todos los videos
            $stmt = $pdo->prepare("
                SELECT id, titulo, descripcion, video_url, categoria, orden, fecha_creacion, activo
                FROM videos
                ORDER BY orden ASC, fecha_creacion DESC
            ");
            $stmt->execute();
            $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'videos' => $videos
            ]);
            break;

        case 'crear':
            // Crear nuevo video
            $data = json_decode(file_get_contents('php://input'), true);

            $stmt = $pdo->prepare("
                INSERT INTO videos (titulo, descripcion, video_url, categoria, orden, activo)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $data['titulo'],
                $data['descripcion'] ?? '',
                $data['video_url'],
                $data['categoria'] ?? 'General',
                $data['orden'] ?? 0,
                isset($data['activo']) ? (int)$data['activo'] : 1
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Video creado exitosamente',
                'id' => $pdo->lastInsertId()
            ]);
            break;

        case 'actualizar':
            // Actualizar video existente
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;

            if (!$id) {
                throw new Exception('ID de video no proporcionado');
            }

            $stmt = $pdo->prepare("
                UPDATE videos
                SET titulo = ?,
                    descripcion = ?,
                    video_url = ?,
                    categoria = ?,
                    orden = ?,
                    activo = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $data['titulo'],
                $data['descripcion'] ?? '',
                $data['video_url'],
                $data['categoria'] ?? 'General',
                $data['orden'] ?? 0,
                isset($data['activo']) ? (int)$data['activo'] : 1,
                $id
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Video actualizado exitosamente'
            ]);
            break;

        case 'eliminar':
            // Eliminar video
            $id = $_GET['id'] ?? null;

            if (!$id) {
                throw new Exception('ID de video no proporcionado');
            }

            $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode([
                'success' => true,
                'message' => 'Video eliminado exitosamente'
            ]);
            break;

        case 'cambiar_estado':
            // Cambiar estado de activación
            $id = $_GET['id'] ?? null;
            $activo = $_GET['activo'] ?? null;

            if (!$id || $activo === null) {
                throw new Exception('Datos incompletos');
            }

            $stmt = $pdo->prepare("UPDATE videos SET activo = ? WHERE id = ?");
            $stmt->execute([(int)$activo, $id]);

            echo json_encode([
                'success' => true,
                'message' => 'Estado actualizado exitosamente'
            ]);
            break;

        default:
            throw new Exception('Acción no válida');
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de base de datos: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
