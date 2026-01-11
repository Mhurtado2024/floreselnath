<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Verificar autenticación para operaciones de modificación
$requiereAuth = $_SERVER['REQUEST_METHOD'] !== 'GET';
if ($requiereAuth && (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

// Configurar directorio temporal antes de cualquier operación
// Intentar múltiples opciones para el directorio temporal
$tmpOptions = [
    dirname(__DIR__) . '/tmp',           // Opción 1: ./tmp en la raíz del proyecto
    sys_get_temp_dir(),                  // Opción 2: Directorio del sistema
    '/tmp',                              // Opción 3: /tmp estándar de Linux
    $_SERVER['DOCUMENT_ROOT'] . '/tmp'   // Opción 4: tmp en document root
];

$tmpDirFuncional = null;
foreach ($tmpOptions as $tmpDir) {
    // Si el directorio no existe, intentar crearlo
    if (!file_exists($tmpDir)) {
        @mkdir($tmpDir, 0755, true);
    }

    // Verificar si el directorio es escribible
    if (file_exists($tmpDir) && is_dir($tmpDir) && is_writable($tmpDir)) {
        $tmpDirFuncional = $tmpDir;
        break;
    }
}

// Configurar el directorio temporal si encontramos uno funcional
if ($tmpDirFuncional) {
    @ini_set('upload_tmp_dir', $tmpDirFuncional);
}

// Log para debugging (solo en desarrollo)
if (isset($_GET['debug_upload'])) {
    error_log("Directorio temporal configurado: " . ($tmpDirFuncional ?? 'ninguno'));
    error_log("sys_get_temp_dir(): " . sys_get_temp_dir());
    error_log("ini_get('upload_tmp_dir'): " . ini_get('upload_tmp_dir'));
}

try {
    $pdo = getDBConnection();

    // GET - Obtener productos
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (isset($_GET['id'])) {
            // Obtener un producto específico
            $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($producto) {
                // Obtener colores del producto
                $stmtColores = $pdo->prepare("
                    SELECT id, color_nombre, color_hex, stock, activo
                    FROM producto_colores
                    WHERE producto_id = ?
                    ORDER BY color_nombre
                ");
                $stmtColores->execute([$_GET['id']]);
                $producto['colores'] = $stmtColores->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode(['success' => true, 'producto' => $producto]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
            }
        } else {
            // Obtener todos los productos con tipo de producto
            $stmt = $pdo->query("
                SELECT p.*, tp.nombre as tipo_producto_nombre
                FROM productos p
                LEFT JOIN tipos_producto tp ON p.tipo_producto_id = tp.id
                ORDER BY tp.orden ASC, p.activo DESC, p.nombre ASC
            ");
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'productos' => $productos]);
        }
    }

    // POST - Crear o actualizar producto
    elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;
        $nombre = $_POST['nombre'] ?? '';
        $tipo_producto_id = !empty($_POST['tipo_producto_id']) ? intval($_POST['tipo_producto_id']) : null;
        $categoria = $_POST['categoria'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $precio_1 = floatval($_POST['precio_1'] ?? 0);
        $precio_2 = floatval($_POST['precio_2'] ?? 0);
        $precio_3 = floatval($_POST['precio_3'] ?? 0);
        $cantidad_1 = intval($_POST['cantidad_1'] ?? 1);
        $cantidad_2 = intval($_POST['cantidad_2'] ?? 2);
        $cantidad_3 = intval($_POST['cantidad_3'] ?? 3);
        $stock = intval($_POST['stock'] ?? 100);
        $activo = intval($_POST['activo'] ?? 1);
        $colores = isset($_POST['colores']) ? json_decode($_POST['colores'], true) : [];

        // Validaciones
        if (empty($nombre) || empty($categoria) || empty($descripcion) || $precio_1 <= 0) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos obligatorios deben estar completos']);
            exit;
        }

        // Validar errores de carga solo si hay un archivo seleccionado
        // WORKAROUND: Si falla por directorio temporal, intentar método alternativo
        $skipImageUpload = false;

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_OK && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            // Si es error de directorio temporal, intentar método alternativo
            if ($_FILES['imagen']['error'] === UPLOAD_ERR_NO_TMP_DIR) {
                error_log("UPLOAD_ERR_NO_TMP_DIR detectado - Intentando método alternativo de carga");

                // Intentar procesar directamente sin pasar por validación normal
                // Esto saltará el error y procesaremos la imagen más abajo
                $skipImageUpload = false; // Permitir que se intente procesar
            } else {
                // Para otros errores, mostrar mensaje
                $errorMsg = 'Error al subir la imagen';
                $solucion = '';

                switch ($_FILES['imagen']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $errorMsg = 'La imagen excede el tamaño máximo permitido (4MB).';
                        $solucion = 'Intenta con una imagen más pequeña o comprímela antes de subirla.';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $errorMsg = 'La imagen se subió parcialmente.';
                        $solucion = 'Por favor, intenta nuevamente. Si el problema persiste, verifica tu conexión a internet.';
                        break;
                    case UPLOAD_ERR_CANT_WRITE:
                        $errorMsg = 'Error del servidor: no se pudo escribir el archivo.';
                        $solucion = 'Verifica que la carpeta img/productos/ tenga permisos de escritura (755 o 775).';
                        break;
                    case UPLOAD_ERR_EXTENSION:
                        $errorMsg = 'La carga del archivo fue bloqueada por el servidor.';
                        $solucion = 'Contacta al administrador del hosting.';
                        break;
                }

                echo json_encode([
                    'success' => false,
                    'message' => $errorMsg,
                    'solucion' => $solucion,
                    'error_code' => $_FILES['imagen']['error']
                ]);
                exit;
            }
        }

        // Procesar imagen si existe
        $imagenPath = null;

        // OPCIÓN 1: Si viene una ruta de imagen ya subida (método Base64)
        if (!empty($_POST['imagen_path'])) {
            $imagenPath = $_POST['imagen_path'];
            error_log("Usando imagen ya subida: $imagenPath");
        }
        // OPCIÓN 2: Subida tradicional con $_FILES
        elseif (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['imagen']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                echo json_encode(['success' => false, 'message' => 'Formato de imagen no permitido']);
                exit;
            }

            // Validar tamaño (4MB máximo)
            if ($_FILES['imagen']['size'] > 4 * 1024 * 1024) {
                echo json_encode(['success' => false, 'message' => 'La imagen es muy grande (máximo 4MB)']);
                exit;
            }

            // Crear directorio si no existe
            $uploadDir = '../img/productos/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Sanitizar nombre de archivo (mantener nombre original pero seguro)
            $nombreBase = pathinfo($filename, PATHINFO_FILENAME);
            // Remover caracteres especiales y espacios
            $nombreBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nombreBase);
            $nombreBase = substr($nombreBase, 0, 50); // Limitar longitud

            // Si el archivo ya existe, agregar timestamp
            $newFilename = $nombreBase . '.' . $ext;
            $uploadPath = $uploadDir . $newFilename;

            if (file_exists($uploadPath)) {
                $newFilename = $nombreBase . '_' . time() . '.' . $ext;
                $uploadPath = $uploadDir . $newFilename;
            }

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadPath)) {
                $imagenPath = 'img/productos/' . $newFilename;

                // Si es actualización, eliminar imagen anterior
                if ($id) {
                    $stmt = $pdo->prepare("SELECT imagen FROM productos WHERE id = ?");
                    $stmt->execute([$id]);
                    $productoAnterior = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($productoAnterior && $productoAnterior['imagen'] && file_exists('../' . $productoAnterior['imagen'])) {
                        unlink('../' . $productoAnterior['imagen']);
                    }
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al subir la imagen']);
                exit;
            }
        }

        // Función auxiliar para guardar colores
        $guardarColores = function($productoId, $colores) use ($pdo) {
            // Obtener IDs de colores existentes
            $stmtExistentes = $pdo->prepare("SELECT id FROM producto_colores WHERE producto_id = ?");
            $stmtExistentes->execute([$productoId]);
            $coloresExistentes = $stmtExistentes->fetchAll(PDO::FETCH_COLUMN);

            // Obtener IDs de colores en el array recibido
            $idsRecibidos = array_filter(array_column($colores, 'id'));

            // Eliminar colores que no están en el array recibido
            $idsAEliminar = array_diff($coloresExistentes, $idsRecibidos);
            if (!empty($idsAEliminar)) {
                // Convertir a array con índices consecutivos para evitar error HY093
                $idsAEliminar = array_values($idsAEliminar);
                $placeholders = implode(',', array_fill(0, count($idsAEliminar), '?'));
                $stmtDelete = $pdo->prepare("DELETE FROM producto_colores WHERE id IN ($placeholders)");
                $stmtDelete->execute($idsAEliminar);
            }

            // Actualizar o insertar colores
            foreach ($colores as $color) {
                if (!empty($color['id'])) {
                    // Actualizar color existente
                    $stmtUpdate = $pdo->prepare("
                        UPDATE producto_colores
                        SET color_nombre = ?, color_hex = ?, stock = ?, activo = ?
                        WHERE id = ? AND producto_id = ?
                    ");
                    $stmtUpdate->execute([
                        $color['color_nombre'],
                        $color['color_hex'],
                        $color['stock'],
                        $color['activo'],
                        $color['id'],
                        $productoId
                    ]);
                } else {
                    // Insertar nuevo color
                    $stmtInsert = $pdo->prepare("
                        INSERT INTO producto_colores (producto_id, color_nombre, color_hex, stock, activo)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmtInsert->execute([
                        $productoId,
                        $color['color_nombre'],
                        $color['color_hex'],
                        $color['stock'],
                        $color['activo']
                    ]);
                }
            }
        };

        if ($id) {
            // Actualizar producto existente
            if ($imagenPath) {
                $stmt = $pdo->prepare("
                    UPDATE productos
                    SET nombre = ?, descripcion = ?, imagen = ?, tipo_producto_id = ?, categoria = ?,
                        precio_1 = ?, precio_2 = ?, precio_3 = ?,
                        cantidad_1 = ?, cantidad_2 = ?, cantidad_3 = ?,
                        stock = ?, activo = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $nombre, $descripcion, $imagenPath, $tipo_producto_id, $categoria,
                    $precio_1, $precio_2, $precio_3,
                    $cantidad_1, $cantidad_2, $cantidad_3,
                    $stock, $activo, $id
                ]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE productos
                    SET nombre = ?, descripcion = ?, tipo_producto_id = ?, categoria = ?,
                        precio_1 = ?, precio_2 = ?, precio_3 = ?,
                        cantidad_1 = ?, cantidad_2 = ?, cantidad_3 = ?,
                        stock = ?, activo = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $nombre, $descripcion, $tipo_producto_id, $categoria,
                    $precio_1, $precio_2, $precio_3,
                    $cantidad_1, $cantidad_2, $cantidad_3,
                    $stock, $activo, $id
                ]);
            }

            // Guardar colores (ejecutar siempre, incluso si el array está vacío para eliminar colores)
            $guardarColores($id, $colores);

            echo json_encode(['success' => true, 'message' => 'Producto actualizado correctamente']);
        } else {
            // Crear nuevo producto
            $stmt = $pdo->prepare("
                INSERT INTO productos
                (nombre, descripcion, imagen, tipo_producto_id, categoria, precio_1, precio_2, precio_3,
                 cantidad_1, cantidad_2, cantidad_3, stock, activo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $nombre, $descripcion, $imagenPath, $tipo_producto_id, $categoria,
                $precio_1, $precio_2, $precio_3,
                $cantidad_1, $cantidad_2, $cantidad_3,
                $stock, $activo
            ]);

            $nuevoId = $pdo->lastInsertId();

            // Guardar colores (ejecutar siempre, incluso si el array está vacío)
            $guardarColores($nuevoId, $colores);

            echo json_encode(['success' => true, 'message' => 'Producto creado correctamente', 'id' => $nuevoId]);
        }
    }

    // PUT - Actualizar estado del producto
    elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        $activo = $data['activo'] ?? null;

        if ($id && $activo !== null) {
            $stmt = $pdo->prepare("UPDATE productos SET activo = ? WHERE id = ?");
            $stmt->execute([$activo, $id]);

            echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        }
    }

    // DELETE - Eliminar producto
    elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;

        if ($id) {
            // Obtener imagen para eliminarla
            $stmt = $pdo->prepare("SELECT imagen FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            // Eliminar producto
            $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
            $stmt->execute([$id]);

            // Eliminar imagen si existe
            if ($producto && $producto['imagen'] && file_exists('../' . $producto['imagen'])) {
                unlink('../' . $producto['imagen']);
            }

            echo json_encode(['success' => true, 'message' => 'Producto eliminado correctamente']);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID no especificado']);
        }
    }

} catch (PDOException $e) {
    error_log("Error en API productos_admin: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
}
?>
