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
            // Listar todos los testimonios
            $stmt = $pdo->prepare("
                SELECT id, nombre, testimonio, video_url, tipo_testimonio, fecha, aprobado
                FROM testimonios
                ORDER BY fecha DESC
            ");
            $stmt->execute();
            $testimonios = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'testimonios' => $testimonios
            ]);
            break;

        case 'crear':
            // Crear nuevo testimonio
            $data = json_decode(file_get_contents('php://input'), true);

            $stmt = $pdo->prepare("
                INSERT INTO testimonios (nombre, testimonio, video_url, tipo_testimonio, aprobado)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $data['nombre'],
                $data['testimonio'],
                $data['video_url'] ?? null,
                $data['tipo_testimonio'] ?? 'texto',
                isset($data['aprobado']) ? (int)$data['aprobado'] : 1
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Testimonio creado exitosamente',
                'id' => $pdo->lastInsertId()
            ]);
            break;

        case 'actualizar':
            // Actualizar testimonio existente
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;

            if (!$id) {
                throw new Exception('ID de testimonio no proporcionado');
            }

            $stmt = $pdo->prepare("
                UPDATE testimonios
                SET nombre = ?,
                    testimonio = ?,
                    video_url = ?,
                    tipo_testimonio = ?,
                    aprobado = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $data['nombre'],
                $data['testimonio'],
                $data['video_url'] ?? null,
                $data['tipo_testimonio'] ?? 'texto',
                isset($data['aprobado']) ? (int)$data['aprobado'] : 1,
                $id
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Testimonio actualizado exitosamente'
            ]);
            break;

        case 'eliminar':
            // Eliminar testimonio
            $id = $_GET['id'] ?? null;

            if (!$id) {
                throw new Exception('ID de testimonio no proporcionado');
            }

            $stmt = $pdo->prepare("DELETE FROM testimonios WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode([
                'success' => true,
                'message' => 'Testimonio eliminado exitosamente'
            ]);
            break;

        case 'cambiar_estado':
            // Cambiar estado de aprobación
            $id = $_GET['id'] ?? null;
            $aprobado = $_GET['aprobado'] ?? null;

            if (!$id || $aprobado === null) {
                throw new Exception('Datos incompletos');
            }

            $stmt = $pdo->prepare("UPDATE testimonios SET aprobado = ? WHERE id = ?");
            $stmt->execute([(int)$aprobado, $id]);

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
