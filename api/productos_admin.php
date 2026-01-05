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

        // Validaciones
        if (empty($nombre) || empty($categoria) || empty($descripcion) || $precio_1 <= 0) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos obligatorios deben estar completos']);
            exit;
        }

        // Procesar imagen si existe
        $imagenPath = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['imagen']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                echo json_encode(['success' => false, 'message' => 'Formato de imagen no permitido']);
                exit;
            }

            // Validar tamaño (2MB máximo)
            if ($_FILES['imagen']['size'] > 2 * 1024 * 1024) {
                echo json_encode(['success' => false, 'message' => 'La imagen es muy grande (máximo 2MB)']);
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

            echo json_encode(['success' => true, 'message' => 'Producto creado correctamente', 'id' => $pdo->lastInsertId()]);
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
