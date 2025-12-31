<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}

require_once 'config/database.php';
require_once 'registrar_visita.php';
registrarVisita('talleres.php');

// Obtener talleres activos desde la base de datos
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM talleres WHERE activo = 1 ORDER BY fecha_creacion DESC");
    $talleres = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Error al cargar los talleres: " . $e->getMessage();
    $talleres = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talleres - Terapias Elnath</title>
    <meta name="description" content="Talleres de Reiki Karuna y más terapias complementarias. Modalidad presencial y online.">
    <link rel="icon" type="image/png" href="img/logo3.png"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/pages/talleres.css" rel="stylesheet">
</head>
<body>
    <?php include "header.php"; ?>

    <main class="container mt-5">
        <!-- Título Principal -->
        <div class="text-center mb-5">
            <h1 class="page-title">TALLERES</h1>
            <p class="page-subtitle">Aprende y crece con nuestros talleres especializados</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($talleres)): ?>
            <div class="alert alert-info text-center">
                <h4>Próximamente nuevos talleres</h4>
                <p>Estamos preparando nuevos talleres para ti. ¡Vuelve pronto!</p>
            </div>
        <?php else: ?>
            <?php foreach ($talleres as $taller):
                $imagenes = json_decode($taller['imagenes'], true) ?: [];
                $beneficios = json_decode($taller['beneficios'], true) ?: [];
                $significados = json_decode($taller['significados'], true) ?: [];
                $niveles = json_decode($taller['niveles'], true) ?: [];
                $incluye = json_decode($taller['incluye'], true) ?: [];
                $carouselId = 'carousel-' . $taller['id'];
            ?>
            <!-- Taller: <?= htmlspecialchars($taller['nombre']) ?> -->
            <div class="taller-card">
                <div class="row g-4">
                    <!-- Columna de Imágenes -->
                    <?php if (!empty($imagenes)): ?>
                    <div class="col-lg-5">
                        <div class="taller-images">
                            <!-- Carrusel de imágenes -->
                            <div id="<?= $carouselId ?>" class="carousel slide" data-bs-ride="carousel">
                                <?php if (count($imagenes) > 1): ?>
                                <div class="carousel-indicators">
                                    <?php foreach ($imagenes as $idx => $img): ?>
                                    <button type="button" data-bs-target="#<?= $carouselId ?>"
                                            data-bs-slide-to="<?= $idx ?>"
                                            class="<?= $idx === 0 ? 'active' : '' ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                                <div class="carousel-inner">
                                    <?php foreach ($imagenes as $idx => $img): ?>
                                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                        <img src="<?= htmlspecialchars($img) ?>"
                                             alt="<?= htmlspecialchars($taller['nombre']) ?>"
                                             class="d-block w-100 rounded shadow">
                                    </div>
                                    <?php endforeach; ?>
                                </div>

                                <?php if (count($imagenes) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Anterior</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Siguiente</span>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Columna de Información -->
                    <div class="col-lg-<?= !empty($imagenes) ? '7' : '12' ?>">
                        <div class="taller-header">
                            <h2 class="taller-titulo">
                                <?= htmlspecialchars($taller['emoji']) ?>
                                <?= htmlspecialchars($taller['nombre']) ?>
                            </h2>
                            <?php if ($taller['subtitulo']): ?>
                            <p class="taller-subtitulo"><?= htmlspecialchars($taller['subtitulo']) ?></p>
                            <?php endif; ?>
                            <?php if ($taller['modalidad']): ?>
                            <span class="badge-modalidad"><?= htmlspecialchars($taller['modalidad']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="taller-content">
                            <!-- ¿Qué es? -->
                            <?php if ($taller['descripcion_que_es']): ?>
                            <div class="info-section">
                                <h4>➡️ ¿Qué es <?= htmlspecialchars($taller['nombre']) ?>?</h4>
                                <p><?= nl2br(htmlspecialchars($taller['descripcion_que_es'])) ?></p>
                            </div>
                            <?php endif; ?>

                            <!-- Significado (si aplica) -->
                            <?php if (!empty($significados)): ?>
                            <div class="info-section">
                                <h4>➡️ Significado</h4>
                                <ul class="significado-list">
                                    <?php foreach ($significados as $significado): ?>
                                    <li><strong><?= htmlspecialchars($significado['titulo']) ?>:</strong> <?= htmlspecialchars($significado['descripcion']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>

                            <!-- Beneficios -->
                            <?php if (!empty($beneficios)): ?>
                            <div class="info-section">
                                <h4>➡️ Beneficios</h4>
                                <ul class="beneficios-list">
                                    <?php foreach ($beneficios as $beneficio): ?>
                                    <li>✅ <?= htmlspecialchars($beneficio) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>

                            <!-- ¿Qué aprenderemos? / Niveles -->
                            <?php if (!empty($niveles)): ?>
                            <div class="info-section">
                                <h4>➡️ ¿Qué aprenderemos?</h4>
                                <div class="niveles-container">
                                    <?php foreach ($niveles as $nivel): ?>
                                    <div class="nivel-item">
                                        <h5><?= htmlspecialchars($nivel['titulo']) ?></h5>
                                        <p><?= htmlspecialchars($nivel['descripcion']) ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Información Práctica -->
                            <?php if ($taller['precio_presencial'] || $taller['precio_online']): ?>
                            <div class="info-practica">
                                <div class="row g-3">
                                    <?php if ($taller['precio_presencial']): ?>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <h5><i class="bi bi-calendar-event"></i> Modalidad Presencial</h5>
                                            <p>
                                                <?= nl2br(htmlspecialchars($taller['horario_presencial'])) ?><br>
                                                💲 $<?= number_format($taller['precio_presencial'], 0, ',', '.') ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($taller['precio_online']): ?>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <h5><i class="bi bi-laptop"></i> Modalidad Online</h5>
                                            <p>
                                                <?= nl2br(htmlspecialchars($taller['horario_online'])) ?><br>
                                                💲 $<?= number_format($taller['precio_online'], 0, ',', '.') ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($incluye)): ?>
                                <div class="incluye-section mt-3">
                                    <h5><i class="bi bi-check-circle"></i> Incluye:</h5>
                                    <ul>
                                        <?php foreach ($incluye as $item): ?>
                                        <li><?= htmlspecialchars($item) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <!-- Botones de Acción -->
                            <div class="acciones-taller mt-4">
                                <a href="detalle_taller.php?id=<?= htmlspecialchars($taller['slug']) ?>" class="btn btn-reservar">
                                    <i class="bi bi-cart-plus"></i> Inscribirme al Taller
                                </a>
                                <a href="https://wa.me/56946894771?text=Hola%2C%20quiero%20información%20sobre%20el%20Taller%20de%20<?= urlencode($taller['nombre']) ?>"
                                   target="_blank"
                                   class="btn btn-whatsapp">
                                    <i class="bi bi-whatsapp"></i> Consultar por WhatsApp
                                </a>
                                <a href="contacto.php" class="btn btn-contacto">
                                    <i class="bi bi-envelope"></i> Enviar Consulta
                                </a>
                            </div>

                            <!-- Ubicación -->
                            <?php if ($taller['ubicacion'] || $taller['web']): ?>
                            <div class="ubicacion-taller mt-4">
                                <?php if ($taller['ubicacion']): ?>
                                <p class="mb-2">
                                    <i class="bi bi-geo-alt-fill text-primary"></i>
                                    <strong>Ubicación (Presencial):</strong> <?= htmlspecialchars($taller['ubicacion']) ?>
                                </p>
                                <?php endif; ?>
                                <?php if ($taller['web']): ?>
                                <p>
                                    <i class="bi bi-globe text-primary"></i>
                                    <strong>Web:</strong> <a href="<?= htmlspecialchars($taller['web']) ?>" target="_blank"><?= htmlspecialchars($taller['web']) ?></a>
                                </p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Mensaje Final -->
            <div class="text-center mt-5 mb-5">
                <div class="mensaje-final">
                    <h3>🙌 ¡Te esperamos!</h3>
                    <p>Descubre el poder sanador de nuestros talleres y transforma tu vida</p>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
