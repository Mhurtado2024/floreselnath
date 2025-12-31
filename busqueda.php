<?php
require_once 'config/session.php';
require_once 'config/database.php';

$page_title = 'Resultados de Búsqueda - Terapias Elnath';
$query = trim($_GET['q'] ?? '');
$resultados = [];
$total_resultados = 0;

if (!empty($query)) {
    try {
        $pdo = getDBConnection();
        $search_term = "%{$query}%";

        // Buscar en productos
        $productos = [];
        try {
            $stmt_productos = $pdo->prepare("
                SELECT
                    id,
                    nombre,
                    descripcion,
                    precio_1 as precio,
                    imagen,
                    'producto' as tipo
                FROM productos
                WHERE (nombre LIKE ? OR descripcion LIKE ?)
                AND activo = 1
                LIMIT 20
            ");
            $stmt_productos->execute([$search_term, $search_term]);
            $productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // Tabla no existe o error en la consulta
        }

        // Buscar en terapias
        $terapias = [];
        try {
            $stmt_terapias = $pdo->prepare("
                SELECT
                    id,
                    nombre,
                    descripcion,
                    precio,
                    imagen,
                    'terapia' as tipo
                FROM terapias
                WHERE (nombre LIKE ? OR descripcion LIKE ?)
                AND activo = 1
                LIMIT 20
            ");
            $stmt_terapias->execute([$search_term, $search_term]);
            $terapias = $stmt_terapias->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // Tabla no existe o error en la consulta
        }

        // Buscar en talleres (estructura diferente)
        $talleres = [];
        try {
            $stmt_talleres = $pdo->prepare("
                SELECT
                    id,
                    nombre,
                    COALESCE(subtitulo, descripcion_que_es) as descripcion,
                    COALESCE(precio_presencial, precio_online) as precio,
                    JSON_UNQUOTE(JSON_EXTRACT(imagenes, '$[0]')) as imagen,
                    'taller' as tipo
                FROM talleres
                WHERE (nombre LIKE ? OR subtitulo LIKE ? OR descripcion_que_es LIKE ?)
                AND activo = 1
                LIMIT 20
            ");
            $stmt_talleres->execute([$search_term, $search_term, $search_term]);
            $talleres = $stmt_talleres->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // Tabla no existe o error en la consulta
        }

        // Combinar resultados
        $resultados = array_merge($productos, $terapias, $talleres);
        $total_resultados = count($resultados);

    } catch (Exception $e) {
        $error = 'Error al realizar la búsqueda.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link rel="stylesheet" href="css/global/styles.css">
    <style>
        .search-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0 2rem;
        }
        .result-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .result-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        .tipo-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }
        .no-results {
            padding: 4rem 0;
            text-align: center;
        }
        .search-form-page {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-top: -2rem;
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- Header de búsqueda -->
<div class="search-header">
    <div class="container">
        <h1 class="mb-3">
            <i class="bi bi-search"></i> Resultados de Búsqueda
        </h1>
        <?php if (!empty($query)): ?>
            <p class="lead mb-0">
                Buscaste: <strong>"<?= htmlspecialchars($query) ?>"</strong>
                <?php if ($total_resultados > 0): ?>
                    - <?= $total_resultados ?> resultado<?= $total_resultados != 1 ? 's' : '' ?> encontrado<?= $total_resultados != 1 ? 's' : '' ?>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </div>
</div>

<div class="container my-5">
    <!-- Formulario de búsqueda en la página -->
    <div class="search-form-page mb-5">
        <form action="busqueda.php" method="GET">
            <div class="input-group input-group-lg">
                <input type="text" name="q" class="form-control"
                       placeholder="Buscar productos, terapias, talleres..."
                       value="<?= htmlspecialchars($query) ?>" required>
                <button class="btn btn-primary" type="submit" style="padding: 0 2rem;">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
        </form>
    </div>

    <?php if (empty($query)): ?>
        <!-- Sin búsqueda -->
        <div class="no-results">
            <i class="bi bi-search" style="font-size: 5rem; color: #dee2e6;"></i>
            <h3 class="mt-3 text-muted">¿Qué estás buscando?</h3>
            <p class="text-muted">Ingresa un término de búsqueda para encontrar productos, terapias o talleres</p>
        </div>

    <?php elseif ($total_resultados === 0): ?>
        <!-- Sin resultados -->
        <div class="no-results">
            <i class="bi bi-inbox" style="font-size: 5rem; color: #dee2e6;"></i>
            <h3 class="mt-3 text-muted">No se encontraron resultados</h3>
            <p class="text-muted">
                No encontramos resultados para "<strong><?= htmlspecialchars($query) ?></strong>"
            </p>
            <div class="mt-4">
                <h5>Sugerencias:</h5>
                <ul class="list-unstyled text-muted">
                    <li><i class="bi bi-check-circle"></i> Verifica que las palabras estén escritas correctamente</li>
                    <li><i class="bi bi-check-circle"></i> Intenta con términos más generales</li>
                    <li><i class="bi bi-check-circle"></i> Prueba con sinónimos o palabras diferentes</li>
                </ul>
            </div>
            <div class="mt-4">
                <a href="tienda.php" class="btn btn-primary me-2">
                    <i class="bi bi-shop"></i> Ver Tienda
                </a>
                <a href="terapias.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-heart-pulse"></i> Ver Terapias
                </a>
                <a href="talleres.php" class="btn btn-outline-primary">
                    <i class="bi bi-book"></i> Ver Talleres
                </a>
            </div>
        </div>

    <?php else: ?>
        <!-- Resultados encontrados -->
        <div class="row g-4">
            <?php foreach ($resultados as $item): ?>
                <?php
                $tipo_color = [
                    'producto' => 'primary',
                    'terapia' => 'success',
                    'taller' => 'warning'
                ];
                $tipo_icon = [
                    'producto' => 'box',
                    'terapia' => 'heart-pulse',
                    'taller' => 'book'
                ];

                // Determinar URL según tipo
                if ($item['tipo'] === 'producto') {
                    $detalle_url = "tienda.php#producto-{$item['id']}";
                } elseif ($item['tipo'] === 'terapia') {
                    $detalle_url = "detalle_terapia.php?id={$item['id']}";
                } else {
                    $detalle_url = "detalle_taller.php?id={$item['id']}";
                }
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card result-card h-100">
                        <div class="position-relative">
                            <span class="badge bg-<?= $tipo_color[$item['tipo']] ?> tipo-badge">
                                <i class="bi bi-<?= $tipo_icon[$item['tipo']] ?>"></i>
                                <?= ucfirst($item['tipo']) ?>
                            </span>
                            <?php if (!empty($item['imagen'])): ?>
                                <img src="<?= htmlspecialchars($item['imagen']) ?>"
                                     class="result-image"
                                     alt="<?= htmlspecialchars($item['nombre']) ?>">
                            <?php else: ?>
                                <div class="result-image bg-light d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <?= htmlspecialchars($item['nombre']) ?>
                            </h5>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= htmlspecialchars(substr($item['descripcion'] ?? '', 0, 100)) ?>
                                <?= strlen($item['descripcion'] ?? '') > 100 ? '...' : '' ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="h5 mb-0 text-primary">
                                    $<?= number_format($item['precio'], 0, ',', '.') ?>
                                </span>
                                <a href="<?= $detalle_url ?>"
                                   class="btn btn-sm btn-<?= $tipo_color[$item['tipo']] ?>">
                                    Ver detalles <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Separador por tipo -->
        <?php if (count($productos) > 0 || count($terapias) > 0 || count($talleres) > 0): ?>
            <div class="mt-5">
                <h4 class="mb-4">Resultados por categoría:</h4>
                <div class="row">
                    <?php if (count($productos) > 0): ?>
                        <div class="col-md-4 mb-3">
                            <div class="alert alert-primary">
                                <i class="bi bi-box"></i>
                                <strong><?= count($productos) ?></strong>
                                Producto<?= count($productos) != 1 ? 's' : '' ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (count($terapias) > 0): ?>
                        <div class="col-md-4 mb-3">
                            <div class="alert alert-success">
                                <i class="bi bi-heart-pulse"></i>
                                <strong><?= count($terapias) ?></strong>
                                Terapia<?= count($terapias) != 1 ? 's' : '' ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (count($talleres) > 0): ?>
                        <div class="col-md-4 mb-3">
                            <div class="alert alert-warning">
                                <i class="bi bi-book"></i>
                                <strong><?= count($talleres) ?></strong>
                                Taller<?= count($talleres) != 1 ? 'es' : '' ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
