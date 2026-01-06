<?php
/**
 * API CRUD para Tipos de Producto
 * Gestiona las operaciones de tipos de producto
 */

require_once '../../config/session.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

// Verificar que el usuario esté logueado y sea administrador
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$pdo = getDBConnection();

// Leer acción de diferentes fuentes (GET, POST, o JSON body)
$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

// Si no hay acción en GET/POST, intentar leer del JSON body
if (empty($accion)) {
    $input = json_decode(file_get_contents('php://input'), true);
    $accion = $input['accion'] ?? '';
}

try {
    switch ($accion) {
        case 'listar':
            listarTiposProducto($pdo);
            break;

        case 'obtener':
            obtenerTipoProducto($pdo);
            break;

        case 'crear':
            crearTipoProducto($pdo);
            break;

        case 'actualizar':
            actualizarTipoProducto($pdo);
            break;

        case 'eliminar':
            eliminarTipoProducto($pdo);
            break;

        case 'cambiar_estado':
            cambiarEstadoTipoProducto($pdo);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Acción no válida']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

/**
 * Listar todos los tipos de producto
 */
function listarTiposProducto($pdo) {
    $stmt = $pdo->query("
        SELECT
            tp.*,
            COUNT(p.id) as total_productos
        FROM tipos_producto tp
        LEFT JOIN productos p ON tp.id = p.tipo_producto_id
        GROUP BY tp.id
        ORDER BY tp.orden ASC, tp.nombre ASC
    ");

    $tipos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'tipos' => $tipos
    ]);
}

/**
 * Obtener un tipo de producto específico
 */
function obtenerTipoProducto($pdo) {
    $id = intval($_GET['id'] ?? 0);

    if ($id <= 0) {
        throw new Exception('ID no válido');
    }

    $stmt = $pdo->prepare("
        SELECT
            tp.*,
            COUNT(p.id) as total_productos
        FROM tipos_producto tp
        LEFT JOIN productos p ON tp.id = p.tipo_producto_id
        WHERE tp.id = ?
        GROUP BY tp.id
    ");
    $stmt->execute([$id]);
    $tipo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tipo) {
        throw new Exception('Tipo de producto no encontrado');
    }

    echo json_encode([
        'success' => true,
        'tipo' => $tipo
    ]);
}

/**
 * Crear nuevo tipo de producto
 */
function crearTipoProducto($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);

    $nombre = trim($input['nombre'] ?? '');
    $descripcion = trim($input['descripcion'] ?? '');
    $orden = intval($input['orden'] ?? 0);
    $activo = isset($input['activo']) ? intval($input['activo']) : 1;

    // Validaciones
    if (empty($nombre)) {
        throw new Exception('El nombre es obligatorio');
    }

    if (strlen($nombre) > 100) {
        throw new Exception('El nombre no puede superar los 100 caracteres');
    }

    // Generar slug único
    $slug = generarSlug($nombre);
    $slugOriginal = $slug;
    $contador = 1;

    // Verificar que el slug sea único
    while (slugExiste($pdo, $slug)) {
        $slug = $slugOriginal . '-' . $contador;
        $contador++;
    }

    // Si el orden es 0, asignar el siguiente orden disponible
    if ($orden == 0) {
        $stmt = $pdo->query("SELECT COALESCE(MAX(orden), 0) + 1 as siguiente_orden FROM tipos_producto");
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $orden = $resultado['siguiente_orden'];
    }

    // Insertar tipo de producto
    $stmt = $pdo->prepare("
        INSERT INTO tipos_producto (nombre, descripcion, slug, orden, activo)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([$nombre, $descripcion, $slug, $orden, $activo]);
    $nuevoId = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Tipo de producto creado exitosamente',
        'id' => $nuevoId,
        'slug' => $slug
    ]);
}

/**
 * Actualizar tipo de producto
 */
function actualizarTipoProducto($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);

    $id = intval($input['id'] ?? 0);
    $nombre = trim($input['nombre'] ?? '');
    $descripcion = trim($input['descripcion'] ?? '');
    $orden = intval($input['orden'] ?? 0);
    $activo = isset($input['activo']) ? intval($input['activo']) : 1;

    // Validaciones
    if ($id <= 0) {
        throw new Exception('ID no válido');
    }

    if (empty($nombre)) {
        throw new Exception('El nombre es obligatorio');
    }

    if (strlen($nombre) > 100) {
        throw new Exception('El nombre no puede superar los 100 caracteres');
    }

    // Verificar que el tipo existe
    $stmt = $pdo->prepare("SELECT slug FROM tipos_producto WHERE id = ?");
    $stmt->execute([$id]);
    $tipoActual = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tipoActual) {
        throw new Exception('Tipo de producto no encontrado');
    }

    // Generar nuevo slug si el nombre cambió
    $slugActual = $tipoActual['slug'];
    $slugNuevo = generarSlug($nombre);

    // Si el slug cambió, verificar que el nuevo slug sea único
    if ($slugNuevo !== $slugActual) {
        $slugOriginal = $slugNuevo;
        $contador = 1;

        while (slugExiste($pdo, $slugNuevo, $id)) {
            $slugNuevo = $slugOriginal . '-' . $contador;
            $contador++;
        }
    }

    // Actualizar tipo de producto
    $stmt = $pdo->prepare("
        UPDATE tipos_producto
        SET nombre = ?, descripcion = ?, slug = ?, orden = ?, activo = ?
        WHERE id = ?
    ");

    $stmt->execute([$nombre, $descripcion, $slugNuevo, $orden, $activo, $id]);

    echo json_encode([
        'success' => true,
        'message' => 'Tipo de producto actualizado exitosamente',
        'slug' => $slugNuevo
    ]);
}

/**
 * Eliminar tipo de producto
 */
function eliminarTipoProducto($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = intval($input['id'] ?? 0);

    if ($id <= 0) {
        throw new Exception('ID no válido');
    }

    // Verificar si hay productos asociados
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM productos WHERE tipo_producto_id = ?");
    $stmt->execute([$id]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado['total'] > 0) {
        throw new Exception('No se puede eliminar este tipo de producto porque tiene ' . $resultado['total'] . ' producto(s) asociado(s)');
    }

    // Eliminar tipo de producto
    $stmt = $pdo->prepare("DELETE FROM tipos_producto WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode([
        'success' => true,
        'message' => 'Tipo de producto eliminado exitosamente'
    ]);
}

/**
 * Cambiar estado activo/inactivo
 */
function cambiarEstadoTipoProducto($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = intval($input['id'] ?? 0);
    $activo = intval($input['activo'] ?? 0);

    if ($id <= 0) {
        throw new Exception('ID no válido');
    }

    $stmt = $pdo->prepare("UPDATE tipos_producto SET activo = ? WHERE id = ?");
    $stmt->execute([$activo, $id]);

    echo json_encode([
        'success' => true,
        'message' => 'Estado actualizado exitosamente',
        'activo' => $activo
    ]);
}

/**
 * Generar slug a partir de un texto
 */
function generarSlug($texto) {
    // Convertir a minúsculas
    $slug = mb_strtolower($texto, 'UTF-8');

    // Reemplazar caracteres especiales
    $caracteresEspeciales = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ñ' => 'n', 'ü' => 'u',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
        'Ñ' => 'n', 'Ü' => 'u'
    ];

    $slug = str_replace(array_keys($caracteresEspeciales), array_values($caracteresEspeciales), $slug);

    // Reemplazar espacios y caracteres no alfanuméricos por guiones
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

    // Eliminar guiones al inicio y al final
    $slug = trim($slug, '-');

    return $slug;
}

/**
 * Verificar si un slug ya existe
 */
function slugExiste($pdo, $slug, $excluirId = null) {
    if ($excluirId) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tipos_producto WHERE slug = ? AND id != ?");
        $stmt->execute([$slug, $excluirId]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tipos_producto WHERE slug = ?");
        $stmt->execute([$slug]);
    }

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultado['total'] > 0;
}
?>
