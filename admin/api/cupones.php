<?php
header('Content-Type: application/json');
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/cupones.php';

// Verificar autenticación de admin
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = getDBConnection();

    if ($method === 'GET') {
        // Listar cupones con filtros
        $estado = $_GET['estado'] ?? 'activos';
        $tipo = $_GET['tipo'] ?? 'todos';

        $sql = "
            SELECT
                c.*,
                u.nombre as nombre_usuario,
                u.email as email_usuario
            FROM cupones c
            LEFT JOIN usuarios u ON c.user_id = u.id
            WHERE 1=1
        ";

        $params = [];

        // Filtrar por estado
        if ($estado === 'activos') {
            $sql .= " AND c.activo = 1 AND c.usado = 0 AND c.fecha_expiracion > NOW()";
        } elseif ($estado === 'usados') {
            $sql .= " AND c.usado = 1";
        } elseif ($estado === 'expirados') {
            $sql .= " AND c.fecha_expiracion < NOW() AND c.usado = 0";
        }

        // Filtrar por tipo
        if ($tipo !== 'todos') {
            $sql .= " AND c.tipo = ?";
            $params[] = $tipo;
        }

        $sql .= " ORDER BY c.fecha_creacion DESC LIMIT 500";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $cupones = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'cupones' => $cupones
        ]);

    } elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $accion = $data['accion'] ?? '';

        if ($accion === 'crear') {
            // Crear cupón manual
            $email = $data['email'] ?? '';
            $codigo = strtoupper(trim($data['codigo'] ?? ''));
            $descuento = floatval($data['descuento'] ?? 10);
            $diasVigencia = intval($data['diasVigencia'] ?? 30);
            $tipo = $data['tipo'] ?? 'manual';

            // Validaciones
            if (empty($email) || empty($codigo)) {
                throw new Exception('Email y código son requeridos');
            }

            if ($descuento < 1 || $descuento > 100) {
                throw new Exception('El descuento debe estar entre 1 y 100%');
            }

            // Verificar que el usuario existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND activo = 1");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$usuario) {
                throw new Exception('Usuario no encontrado o inactivo');
            }

            // Verificar que el código no existe
            $stmt = $pdo->prepare("SELECT id FROM cupones WHERE codigo = ?");
            $stmt->execute([$codigo]);
            if ($stmt->fetch()) {
                throw new Exception('El código ya existe');
            }

            // Calcular fecha de expiración
            $fecha_expiracion = date('Y-m-d H:i:s', strtotime("+{$diasVigencia} days"));

            // Crear cupón
            $stmt = $pdo->prepare("
                INSERT INTO cupones (
                    codigo, user_id, tipo, descuento_porcentaje,
                    fecha_expiracion, activo
                ) VALUES (?, ?, ?, ?, ?, 1)
            ");

            $stmt->execute([
                $codigo,
                $usuario['id'],
                $tipo,
                $descuento,
                $fecha_expiracion
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Cupón creado exitosamente',
                'cupon_id' => $pdo->lastInsertId()
            ]);

        } elseif ($accion === 'desactivar') {
            $cupon_id = intval($data['cupon_id'] ?? 0);

            if ($cupon_id <= 0) {
                throw new Exception('ID de cupón inválido');
            }

            $stmt = $pdo->prepare("
                UPDATE cupones
                SET activo = 0
                WHERE id = ? AND usado = 0
            ");

            $stmt->execute([$cupon_id]);

            if ($stmt->rowCount() === 0) {
                throw new Exception('Cupón no encontrado o ya usado');
            }

            echo json_encode([
                'success' => true,
                'message' => 'Cupón desactivado'
            ]);

        } elseif ($accion === 'desactivar_expirados') {
            $cantidad = desactivarCuponesExpirados();

            echo json_encode([
                'success' => true,
                'message' => 'Cupones expirados desactivados',
                'cantidad' => $cantidad
            ]);

        } else {
            throw new Exception('Acción no válida');
        }

    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    }

} catch (PDOException $e) {
    error_log("Error de BD en API cupones: " . $e->getMessage());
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
