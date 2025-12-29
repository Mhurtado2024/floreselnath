<?php
/**
 * Muestra un carrusel dinámico basado en la sección especificada
 * @param string $seccion Nombre de la sección del carrusel
 */
function mostrarCarruselDinamico($seccion) {
    require_once __DIR__ . '/../config/database.php';

    try {
        $pdo = getDBConnection();

        // Verificar si la sección está habilitada globalmente
        try {
            $stmtConfig = $pdo->prepare("
                SELECT habilitado FROM carrusel_secciones_config
                WHERE seccion = ?
            ");
            $stmtConfig->execute([$seccion]);
            $config = $stmtConfig->fetch(PDO::FETCH_ASSOC);

            // Si la sección está deshabilitada, no mostrar nada
            if (!$config || $config['habilitado'] != 1) {
                return;
            }
        } catch (PDOException $e) {
            // Si la tabla no existe, asumir que está habilitado por defecto
            // Esto permite que el carrusel funcione aunque no se haya ejecutado el script de actualización
            error_log("Tabla carrusel_secciones_config no encontrada o error: " . $e->getMessage());
        }

        // Obtener slides activos de la sección
        $stmt = $pdo->prepare("
            SELECT * FROM carrusel
            WHERE seccion = ? AND activo = 1
            ORDER BY orden ASC, id DESC
        ");
        $stmt->execute([$seccion]);
        $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($slides)) {
            return; // No mostrar nada si no hay slides
        }

        $carouselId = 'carousel_' . $seccion;
        ?>

        <div id="<?php echo $carouselId; ?>" class="carousel slide mt-4 mb-4" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                <?php foreach ($slides as $index => $slide): ?>
                    <button type="button" data-bs-target="#<?php echo $carouselId; ?>" data-bs-slide-to="<?php echo $index; ?>"
                            <?php echo $index === 0 ? 'class="active" aria-current="true"' : ''; ?>
                            aria-label="Slide <?php echo $index + 1; ?>"></button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($slides as $index => $slide): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <?php if (!empty($slide['enlace'])): ?>
                            <a href="<?php echo htmlspecialchars($slide['enlace']); ?>">
                        <?php endif; ?>

                        <img src="<?php echo htmlspecialchars($slide['imagen']); ?>"
                             class="d-block w-100"
                             alt="<?php echo htmlspecialchars($slide['titulo'] ?? 'Slide'); ?>"
                             style="max-height: 500px; object-fit: cover; border-radius: 15px;">

                        <?php if (!empty($slide['titulo']) || !empty($slide['descripcion'])): ?>
                            <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.7); padding: 20px; border-radius: 10px;">
                                <?php if (!empty($slide['titulo'])): ?>
                                    <h3><?php echo htmlspecialchars($slide['titulo']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($slide['descripcion'])): ?>
                                    <p><?php echo htmlspecialchars($slide['descripcion']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($slide['enlace'])): ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo $carouselId; ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#<?php echo $carouselId; ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>

        <?php
    } catch (Exception $e) {
        error_log("Error al cargar carrusel para sección $seccion: " . $e->getMessage());
        // No mostrar nada si hay error
    }
}
?>
