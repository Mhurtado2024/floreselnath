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
            // Obtener configuración de todas las secciones
            $stmt = $pdo->query("
                SELECT * FROM carrusel_secciones_config
                ORDER BY
                    CASE seccion
                        WHEN 'index' THEN 1
                        WHEN 'tienda' THEN 2
                        WHEN 'terapias' THEN 3
                        WHEN 'talleres' THEN 4
                        ELSE 5
                    END,
                    seccion
            ");
            $secciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                'success' => true,
                'secciones' => $secciones
            ]);
            break;

        case 'PUT':
            // Actualizar estado de una sección
            parse_str(file_get_contents("php://input"), $_PUT);

            $seccion = $_PUT['seccion'] ?? null;
            $habilitado = isset($_PUT['habilitado']) ? (int)$_PUT['habilitado'] : 1;

            if (!$seccion) {
                throw new Exception('Sección no proporcionada');
            }

            $stmt = $pdo->prepare("
                UPDATE carrusel_secciones_config
                SET habilitado = ?
                WHERE seccion = ?
            ");
            $stmt->execute([$habilitado, $seccion]);

            if ($stmt->rowCount() === 0) {
                throw new Exception('Sección no encontrada');
            }

            echo json_encode([
                'success' => true,
                'message' => 'Configuración actualizada exitosamente'
            ]);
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
