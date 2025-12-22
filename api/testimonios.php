<?php
/**
 * API para manejar testimonios
 */

require_once '../config/database.php';
header('Content-Type: application/json; charset=utf-8');

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = getDBConnection();

    if ($metodo === 'GET') {
        // Obtener testimonios aprobados
        $stmt = $pdo->prepare("
            SELECT id, nombre, testimonio, video_url, tipo_testimonio, fecha
            FROM testimonios
            WHERE aprobado = 1
            ORDER BY fecha DESC
            LIMIT 50
        ");

        $stmt->execute();
        $testimonios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'testimonios' => $testimonios
        ]);

    } elseif ($metodo === 'POST') {
        // Crear nuevo testimonio
        $input = json_decode(file_get_contents('php://input'), true);

        // Validar datos
        if (empty($input['nombre']) || empty($input['testimonio'])) {
            throw new Exception('El nombre y el testimonio son obligatorios');
        }

        // Validar longitud
        if (strlen($input['nombre']) < 2 || strlen($input['nombre']) > 100) {
            throw new Exception('El nombre debe tener entre 2 y 100 caracteres');
        }

        if (strlen($input['testimonio']) < 10 || strlen($input['testimonio']) > 1000) {
            throw new Exception('El testimonio debe tener entre 10 y 1000 caracteres');
        }

        // Limpiar datos
        $nombre = trim(strip_tags($input['nombre']));
        $testimonio = trim(strip_tags($input['testimonio']));
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;

        // Verificar si ya hay un testimonio reciente de esta IP (anti-spam)
        // Configurado en 1 minuto para pruebas
        // IMPORTANTE: Cambiar a 30 MINUTE para producción
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count
            FROM testimonios
            WHERE ip_address = ?
            AND fecha > DATE_SUB(NOW(), INTERVAL 1 MINUTE)
        ");

        $stmt->execute([$ipAddress]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultado['count'] > 0) {
            throw new Exception('Ya has enviado un testimonio recientemente. Por favor espera 1 minuto antes de enviar otro.');
        }

        // Insertar testimonio (pendiente de aprobación)
        $stmt = $pdo->prepare("
            INSERT INTO testimonios (nombre, testimonio, ip_address, aprobado)
            VALUES (?, ?, ?, 1)
        ");

        // Nota: aprobado = 1 (auto-aprobar por ahora, puedes cambiarlo a 0 para moderación manual)
        $stmt->execute([$nombre, $testimonio, $ipAddress]);

        echo json_encode([
            'success' => true,
            'message' => 'Testimonio enviado exitosamente. ¡Gracias por compartir tu experiencia!'
        ]);

    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Método no permitido'
        ]);
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
