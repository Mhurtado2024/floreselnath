<?php
require_once '../config/session.php';
require_once '../config/database.php';

// SOLUCIÓN: Configurar directorio temporal antes de cualquier upload
// Intentar múltiples opciones para el directorio temporal
$tmpDirs = [
    dirname(__DIR__) . '/tmp',              // tmp del proyecto
    sys_get_temp_dir(),                      // tmp del sistema (/tmp)
    '/tmp',                                  // tmp estándar de Linux
    ini_get('upload_tmp_dir'),              // configuración de PHP
];

$tmpDir = null;
foreach ($tmpDirs as $dir) {
    if (!empty($dir) && is_dir($dir) && is_writable($dir)) {
        $tmpDir = $dir;
        break;
    }
}

// Si encontramos un directorio temporal válido, intentar configurarlo
if ($tmpDir) {
    @ini_set('upload_tmp_dir', $tmpDir);
    @ini_set('sys_temp_dir', $tmpDir);
    if (function_exists('putenv')) {
        putenv('TMPDIR=' . $tmpDir);
        putenv('TEMP=' . $tmpDir);
        putenv('TMP=' . $tmpDir);
    }
    error_log("productos_admin.php: Configurado tmp_dir a: $tmpDir");
}

// Crear directorio tmp del proyecto si no existe (para futuros intentos)
$projectTmpDir = dirname(__DIR__) . '/tmp';
if (!file_exists($projectTmpDir)) {
    @mkdir($projectTmpDir, 0755, true);
}

// Verificar autenticación para operaciones de modificación
$requiereAuth = $_SERVER['REQUEST_METHOD'] !== 'GET';
if ($requiereAuth && (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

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

        // Validar que los productos nuevos tengan imagen
        // Aceptar UPLOAD_ERR_NO_TMP_DIR porque podemos procesarla de todos modos
        $erroresAceptables = [UPLOAD_ERR_OK, UPLOAD_ERR_NO_TMP_DIR];
        if (!$id && (!isset($_FILES['imagen']) || !in_array($_FILES['imagen']['error'], $erroresAceptables))) {
            $errorMsg = 'La imagen es obligatoria para productos nuevos';
            if (isset($_FILES['imagen']['error'])) {
                $errores = [
                    UPLOAD_ERR_INI_SIZE => 'El archivo excede upload_max_filesize en php.ini',
                    UPLOAD_ERR_FORM_SIZE => 'El archivo excede MAX_FILE_SIZE del formulario',
                    UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
                    UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo',
                    UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo al disco',
                    UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida'
                ];
                $errorCode = $_FILES['imagen']['error'];
                $errorMsg .= ' - Error: ' . ($errores[$errorCode] ?? 'Error desconocido: ' . $errorCode);
                error_log("productos_admin.php: Error al subir imagen: " . $errorMsg);
            }
            echo json_encode(['success' => false, 'message' => $errorMsg]);
            exit;
        }

        // Procesar imagen si existe
        $imagenPath = null;
        if (isset($_FILES['imagen']) && in_array($_FILES['imagen']['error'], $erroresAceptables)) {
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

            // Generar nombre único
            $newFilename = 'producto_' . time() . '_' . uniqid() . '.' . $ext;
            $uploadPath = $uploadDir . $newFilename;

            // SOLUCIÓN: Si hay error NO_TMP_DIR, leer datos directamente del input
            $guardado = false;
            if ($_FILES['imagen']['error'] === UPLOAD_ERR_NO_TMP_DIR) {
                // Leer datos binarios directamente desde php://input
                // Nota: Esto funciona porque el navegador envió los datos en el request
                error_log("productos_admin.php: Usando método alternativo sin tmp_name");

                // Obtener el nombre del campo desde Content-Disposition
                $input = file_get_contents('php://input');

                // Buscar el boundary
                $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
                preg_match('/boundary=(.*)$/', $contentType, $matches);
                if (isset($matches[1])) {
                    $boundary = $matches[1];

                    // Dividir por boundary
                    $parts = array_slice(explode($boundary, $input), 1);

                    // Buscar la parte de la imagen
                    foreach ($parts as $part) {
                        if (strpos($part, 'name="imagen"') !== false) {
                            // Encontrar donde empiezan los datos binarios (después de doble \r\n)
                            $start = strpos($part, "\r\n\r\n");
                            if ($start !== false) {
                                $imageData = substr($part, $start + 4);
                                // Quitar el último \r\n--
                                $imageData = substr($imageData, 0, strlen($imageData) - 4);

                                // Guardar
                                if (file_put_contents($uploadPath, $imageData) !== false) {
                                    $guardado = true;
                                    error_log("productos_admin.php: Imagen guardada con método alternativo");
                                }
                                break;
                            }
                        }
                    }
                }
            } else {
                // Método tradicional con move_uploaded_file
                $guardado = move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadPath);
            }

            if ($guardado) {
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
                echo json_encode(['success' => false, 'message' => 'Error al guardar la imagen en el servidor']);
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
