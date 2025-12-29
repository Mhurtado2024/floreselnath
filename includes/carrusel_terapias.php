<?php
/**
 * Muestra un carrusel de terapias dinámico desde la base de datos
 * Estilo específico para el index con cards de terapias
 */
function mostrarCarruselTerapias() {
    require_once __DIR__ . '/../config/database.php';

    try {
        $pdo = getDBConnection();

        // Verificar si la sección está habilitada globalmente
        try {
            $stmtConfig = $pdo->prepare("
                SELECT habilitado FROM carrusel_secciones_config
                WHERE seccion = 'index'
            ");
            $stmtConfig->execute();
            $config = $stmtConfig->fetch(PDO::FETCH_ASSOC);

            // Si la sección está deshabilitada, no mostrar nada
            if (!$config || $config['habilitado'] != 1) {
                return;
            }
        } catch (PDOException $e) {
            // Si la tabla no existe, continuar (compatibilidad hacia atrás)
            error_log("Tabla carrusel_secciones_config no encontrada: " . $e->getMessage());
        }

        // Obtener terapias activas de la sección index
        $stmt = $pdo->prepare("
            SELECT * FROM carrusel
            WHERE seccion = 'index' AND activo = 1
            ORDER BY orden ASC, id ASC
        ");
        $stmt->execute();
        $terapias = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($terapias)) {
            return; // No mostrar nada si no hay terapias
        }

        // Dividir terapias en grupos de 3 para los slides
        $slides = array_chunk($terapias, 3);
        ?>

        <div id="terapiasCarousel" class="carousel slide mt-5" data-bs-interval="4000" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($slides as $slideIndex => $terapiasSlide): ?>
                    <div class="carousel-item <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
                        <div class="row justify-content-center">
                            <?php foreach ($terapiasSlide as $terapia): ?>
                                <div class="col-lg-4 col-md-6">
                                    <div class="terapia-card">
                                        <?php if (!empty($terapia['enlace'])): ?>
                                            <a href="<?php echo htmlspecialchars($terapia['enlace']); ?>" class="text-decoration-none">
                                        <?php endif; ?>
                                            <div class="imagen-marco">
                                                <img src="<?php echo htmlspecialchars($terapia['imagen']); ?>"
                                                     alt="<?php echo htmlspecialchars($terapia['titulo'] ?? 'Terapia'); ?>" />
                                            </div>
                                            <h5><?php echo htmlspecialchars($terapia['titulo']); ?></h5>
                                        <?php if (!empty($terapia['enlace'])): ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#terapiasCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#terapiasCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>

        <?php
    } catch (Exception $e) {
        error_log("Error al cargar carrusel de terapias: " . $e->getMessage());
        // No mostrar nada si hay error
    }
}
?>
