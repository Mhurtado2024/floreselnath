<?php
require_once '../config/session.php';
header('Content-Type: application/json');
require_once '../config/database.php';

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Obtener la acción
$accion = $_GET['accion'] ?? null;
$input = []; // Inicializar el array de input

// Si es POST, leer el JSON del body primero
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true) ?? [];

    // Limpiar la acción de espacios en blanco
    if (isset($input['accion'])) {
        $accion = trim($input['accion']);
    }
}

try {
    $pdo = getDBConnection();

    switch ($accion) {
        case 'agregar':
            // Agregar producto o taller al carrito
            // El $input ya fue decodificado al inicio del archivo
            $tipo = $input['tipo'] ?? 'producto'; // 'producto' o 'taller'

            if ($tipo === 'taller') {
                // Agregar taller al carrito
                $tallerId = $input['id'] ?? null;
                $nombre = $input['nombre'] ?? null;
                $modalidad = $input['modalidad'] ?? null;
                $precio = $input['precio'] ?? null;
                $cantidad = $input['cantidad'] ?? 1;

                if (!$tallerId || !$nombre || !$modalidad || !$precio) {
                    throw new Exception('Datos incompletos del taller');
                }

                // Crear clave única para el carrito (taller + modalidad)
                $claveCarrito = 'taller_' . $tallerId . '_' . $modalidad;

                // Si ya existe en el carrito, incrementar cantidad
                if (isset($_SESSION['carrito'][$claveCarrito])) {
                    $_SESSION['carrito'][$claveCarrito]['cantidad'] += $cantidad;
                } else {
                    // Agregar nuevo taller al carrito
                    $_SESSION['carrito'][$claveCarrito] = [
                        'tipo' => 'taller',
                        'taller_id' => $tallerId,
                        'nombre' => $nombre,
                        'modalidad' => $modalidad,
                        'precio' => $precio,
                        'cantidad' => $cantidad
                    ];
                }

                echo json_encode([
                    'success' => true,
                    'message' => 'Taller agregado al carrito',
                    'carrito' => $_SESSION['carrito']
                ]);
            } else {
                // Agregar producto al carrito (código existente)
                $productoId = $input['producto_id'] ?? null;
                $opcion = $input['opcion'] ?? null;
                $colorId = $input['color_id'] ?? null;

                if (!$productoId || !$opcion) {
                    throw new Exception('Datos incompletos');
                }

                // Obtener información del producto
                $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ? AND activo = 1");
                $stmt->execute([$productoId]);
                $producto = $stmt->fetch();

                if (!$producto) {
                    throw new Exception('Producto no encontrado');
                }

                // Información del color si fue seleccionado
                $colorInfo = null;
                $stockDisponible = (int)$producto['stock'];

                if ($colorId) {
                    // Obtener información del color
                    $stmtColor = $pdo->prepare("SELECT * FROM producto_colores WHERE id = ? AND producto_id = ? AND activo = 1");
                    $stmtColor->execute([$colorId, $productoId]);
                    $colorInfo = $stmtColor->fetch();

                    if (!$colorInfo) {
                        throw new Exception('Color no encontrado o no disponible');
                    }

                    // Usar stock del color en lugar del stock general
                    $stockDisponible = (int)$colorInfo['stock'];

                    if ($stockDisponible <= 0) {
                        throw new Exception('Color sin stock disponible');
                    }
                } else {
                    // Verificar stock general disponible
                    if ($stockDisponible <= 0) {
                        throw new Exception('Producto sin stock disponible');
                    }
                }

                // Determinar precio y cantidad según la opción
                $cantidad = $producto["cantidad_$opcion"];
                $precio = $producto["precio_$opcion"];

                // Verificar que la cantidad solicitada no exceda el stock
                if ($cantidad > $stockDisponible) {
                    throw new Exception("Stock insuficiente. Disponible: {$stockDisponible} unidades");
                }

                // Crear clave única para el carrito (producto + opción + color)
                $claveCarrito = $productoId . '_' . $opcion;
                if ($colorId) {
                    $claveCarrito .= '_color_' . $colorId;
                }

                // Calcular total de unidades de este producto/color ya en el carrito
                $unidadesEnCarrito = 0;
                foreach ($_SESSION['carrito'] as $key => $item) {
                    if (isset($item['producto_id']) && $item['producto_id'] == $productoId) {
                        // Si tiene color, solo contar items del mismo color
                        if ($colorId && isset($item['color_id']) && $item['color_id'] == $colorId) {
                            $unidadesEnCarrito += $item['cantidad_unidades'] * $item['cantidad_items'];
                        } elseif (!$colorId && !isset($item['color_id'])) {
                            // Si no tiene color, solo contar items sin color
                            $unidadesEnCarrito += $item['cantidad_unidades'] * $item['cantidad_items'];
                        }
                    }
                }

                // Verificar que al agregar no exceda el stock total
                $nuevasUnidades = $cantidad; // Unidades que se van a agregar
                if (($unidadesEnCarrito + $nuevasUnidades) > $stockDisponible) {
                    $mensajeColor = $colorId ? " del color {$colorInfo['color_nombre']}" : "";
                    throw new Exception("Stock insuficiente{$mensajeColor}. Ya tienes {$unidadesEnCarrito} unidades en el carrito. Stock disponible: {$stockDisponible}");
                }

                // Si ya existe en el carrito, incrementar cantidad
                if (isset($_SESSION['carrito'][$claveCarrito])) {
                    $_SESSION['carrito'][$claveCarrito]['cantidad_items']++;
                } else {
                    // Agregar nuevo item al carrito
                    $itemCarrito = [
                        'tipo' => 'producto',
                        'producto_id' => $productoId,
                        'nombre' => $producto['nombre'],
                        'imagen' => $producto['imagen'],
                        'opcion' => $opcion,
                        'cantidad_unidades' => $cantidad, // Cuántas unidades vienen en este pack
                        'precio_unitario' => $precio,
                        'cantidad_items' => 1 // Cuántos packs de este tipo
                    ];

                    // Agregar información del color si existe
                    if ($colorId && $colorInfo) {
                        $itemCarrito['color_id'] = $colorId;
                        $itemCarrito['color_nombre'] = $colorInfo['color_nombre'];
                        $itemCarrito['color_hex'] = $colorInfo['color_hex'];
                    }

                    $_SESSION['carrito'][$claveCarrito] = $itemCarrito;
                }

                echo json_encode([
                    'success' => true,
                    'message' => 'Producto agregado al carrito',
                    'carrito' => $_SESSION['carrito']
                ]);
            }
            break;

        case 'obtener':
            // Obtener contenido del carrito
            echo json_encode([
                'success' => true,
                'carrito' => $_SESSION['carrito']
            ]);
            break;

        case 'contar':
            // Contar items en el carrito
            $totalItems = 0;
            foreach ($_SESSION['carrito'] as $item) {
                if (isset($item['tipo']) && $item['tipo'] === 'taller') {
                    $totalItems += $item['cantidad'] ?? 0;
                } else {
                    $totalItems += $item['cantidad_items'] ?? 0;
                }
            }

            echo json_encode([
                'success' => true,
                'cantidad' => $totalItems
            ]);
            break;

        case 'actualizar':
            // Actualizar cantidad de un item
            // El $input ya fue decodificado al inicio del archivo
            $clave = $input['clave'] ?? null;
            $cantidad = $input['cantidad'] ?? null;
            $tipo = $input['tipo'] ?? 'producto';

            if (!$clave || $cantidad === null) {
                throw new Exception('Datos incompletos');
            }

            if ($cantidad <= 0) {
                unset($_SESSION['carrito'][$clave]);
            } else {
                // Validar stock para productos
                if ($tipo !== 'taller' && isset($_SESSION['carrito'][$clave])) {
                    $item = $_SESSION['carrito'][$clave];
                    $productoId = $item['producto_id'];

                    // Obtener stock actual del producto
                    $stmt = $pdo->prepare("SELECT stock FROM productos WHERE id = ?");
                    $stmt->execute([$productoId]);
                    $producto = $stmt->fetch();

                    if (!$producto) {
                        throw new Exception('Producto no encontrado');
                    }

                    $stockDisponible = (int)$producto['stock'];

                    // Calcular total de unidades considerando la actualización
                    $unidadesPorItem = $item['cantidad_unidades'];
                    $totalUnidadesNuevas = $unidadesPorItem * $cantidad;

                    // Calcular unidades de este producto en otras entradas del carrito
                    $unidadesOtrasEntradas = 0;
                    foreach ($_SESSION['carrito'] as $key => $otroItem) {
                        if ($key !== $clave && isset($otroItem['producto_id']) && $otroItem['producto_id'] == $productoId) {
                            $unidadesOtrasEntradas += $otroItem['cantidad_unidades'] * $otroItem['cantidad_items'];
                        }
                    }

                    $totalUnidadesRequeridas = $totalUnidadesNuevas + $unidadesOtrasEntradas;

                    if ($totalUnidadesRequeridas > $stockDisponible) {
                        throw new Exception("Stock insuficiente. Disponible: {$stockDisponible} unidades. Solicitado: {$totalUnidadesRequeridas} unidades");
                    }
                }

                // Actualizar según el tipo
                if ($tipo === 'taller') {
                    $_SESSION['carrito'][$clave]['cantidad'] = $cantidad;
                } else {
                    $_SESSION['carrito'][$clave]['cantidad_items'] = $cantidad;
                }
            }

            echo json_encode([
                'success' => true,
                'message' => 'Carrito actualizado'
            ]);
            break;

        case 'eliminar':
            // Eliminar item del carrito
            // El $input ya fue decodificado al inicio del archivo
            $clave = $input['clave'] ?? null;

            if (!$clave) {
                throw new Exception('Datos incompletos');
            }

            unset($_SESSION['carrito'][$clave]);

            echo json_encode([
                'success' => true,
                'message' => 'Producto eliminado del carrito'
            ]);
            break;

        case 'vaciar':
            // Vaciar todo el carrito
            $_SESSION['carrito'] = [];

            echo json_encode([
                'success' => true,
                'message' => 'Carrito vaciado'
            ]);
            break;

        case 'calcular_total':
            // Calcular totales del carrito
            $subtotal = 0;
            $totalItems = 0;

            foreach ($_SESSION['carrito'] as $item) {
                if (isset($item['tipo']) && $item['tipo'] === 'taller') {
                    $subtotal += $item['precio'] * $item['cantidad'];
                    $totalItems += $item['cantidad'];
                } else {
                    $subtotal += $item['precio_unitario'] * $item['cantidad_items'];
                    $totalItems += $item['cantidad_items'];
                }
            }

            echo json_encode([
                'success' => true,
                'subtotal' => $subtotal,
                'total_items' => $totalItems
            ]);
            break;

        default:
            throw new Exception('Acción no válida');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
