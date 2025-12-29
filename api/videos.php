<?php
require_once '../config/database.php';
header('Content-Type: application/json');

try {
    $pdo = getDBConnection();

    // Obtener solo videos activos, ordenados por el campo 'orden'
    $stmt = $pdo->prepare("
        SELECT id, titulo, descripcion, video_url, categoria, orden
        FROM videos
        WHERE activo = 1
        ORDER BY orden ASC, fecha_creacion DESC
    ");

    $stmt->execute();
    $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'videos' => $videos
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al cargar videos',
        'error' => $e->getMessage()
    ]);
}
?>
