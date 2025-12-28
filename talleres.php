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

        <!-- Taller de Reiki Karuna -->
        <div class="taller-card">
            <div class="row g-4">
                <!-- Columna de Imágenes -->
                <div class="col-lg-5">
                    <div class="taller-images">
                        <!-- Carrusel de imágenes -->
                        <div id="reikiCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#reikiCarousel" data-bs-slide-to="0" class="active"></button>
                                <button type="button" data-bs-target="#reikiCarousel" data-bs-slide-to="1"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="img/talleres/reiki/1000103034.png" alt="Taller Reiki Karuna - Información" class="d-block w-100 rounded shadow">
                                </div>
                                <div class="carousel-item">
                                    <img src="img/talleres/reiki/1000103056.png" alt="Taller Reiki Karuna - Detalles" class="d-block w-100 rounded shadow">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#reikiCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Anterior</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#reikiCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Siguiente</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Columna de Información -->
                <div class="col-lg-7">
                    <div class="taller-header">
                        <h2 class="taller-titulo">🕉️ Reiki Karuna</h2>
                        <p class="taller-subtitulo">Reiki compasivo o del amor</p>
                        <span class="badge-modalidad">Presencial / Online - Personalizado</span>
                    </div>

                    <div class="taller-content">
                        <!-- ¿Qué es Reiki? -->
                        <div class="info-section">
                            <h4>➡️ ¿Qué es Reiki?</h4>
                            <p>Es un sistema de sanación, auto sanación y reequilibrado bioenergético, mediante la transmisión de energía universal curativa a través de la imposición de manos.</p>
                        </div>

                        <!-- Significado -->
                        <div class="info-section">
                            <h4>➡️ Significado</h4>
                            <ul class="significado-list">
                                <li><strong>Rei:</strong> es la energía universal, divina omnipresente en todo el universo.</li>
                                <li><strong>Ki:</strong> fuerza vital, es la fuerza de naturaleza divina que posibilita la vida.</li>
                                <li><strong>Reiki:</strong> energía universal vital, dirigida o guiada espiritualmente.</li>
                            </ul>
                        </div>

                        <!-- Beneficios -->
                        <div class="info-section">
                            <h4>➡️ Beneficios</h4>
                            <ul class="beneficios-list">
                                <li>✅ Sanación a nivel físico, emocional, mental y espiritual</li>
                                <li>✅ Nos ayuda a avanzar en nuestro camino de evolución</li>
                                <li>✅ Nos conecta con nuestra esencia luminosa de amor divino</li>
                                <li>✅ Sanación de heridas y traumas</li>
                                <li>✅ Sanación a nivel celular, logrando un buen equilibrio vital</li>
                                <li>✅ Elevación de nuestra vibración</li>
                            </ul>
                        </div>

                        <!-- ¿Qué aprenderemos? -->
                        <div class="info-section">
                            <h4>➡️ ¿Qué aprenderemos?</h4>
                            <div class="niveles-container">
                                <div class="nivel-item">
                                    <h5>📘 Primer Nivel</h5>
                                    <p>Se brindan conocimientos teóricos y propios de la vivencia de la compasión como acción. Se enseñan los primeros cuatro símbolos.</p>
                                </div>
                                <div class="nivel-item">
                                    <h5>📗 Segundo Nivel</h5>
                                    <p>Se brindan conocimientos teóricos hacia el amor universal. Se enseñan los siguientes 4 símbolos.</p>
                                </div>
                                <div class="nivel-item">
                                    <h5>📕 Maestría</h5>
                                    <p>Se enseñan las técnicas y métodos de sanación, se ven los símbolos correspondientes al nivel y como transferir esta enseñanza.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Información Práctica -->
                        <div class="info-practica">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <h5><i class="bi bi-calendar-event"></i> Modalidad Presencial</h5>
                                        <p>🗓️ Sábados por la tarde previa coordinación<br>
                                        🕐 14:00 horas en adelante<br>
                                        💲 $65.000</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <h5><i class="bi bi-laptop"></i> Modalidad Online</h5>
                                        <p>💻 Días y horarios a coordinar<br>
                                        💲 $60.000</p>
                                    </div>
                                </div>
                            </div>

                            <div class="incluye-section mt-3">
                                <h5><i class="bi bi-check-circle"></i> Incluye:</h5>
                                <ul>
                                    <li>📒 Manual impreso anillado (presencial) / Digital (online)</li>
                                    <li>📜 Diploma de participación impreso (presencial) / Digital (online)</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="acciones-taller mt-4">
                            <a href="detalle_taller.php?id=reiki-karuna" class="btn btn-reservar">
                                <i class="bi bi-cart-plus"></i> Inscribirme al Taller
                            </a>
                            <a href="https://wa.me/56946894771?text=Hola%2C%20quiero%20información%20sobre%20el%20Taller%20de%20Reiki%20Karuna"
                               target="_blank"
                               class="btn btn-whatsapp">
                                <i class="bi bi-whatsapp"></i> Consultar por WhatsApp
                            </a>
                            <a href="contacto.php" class="btn btn-contacto">
                                <i class="bi bi-envelope"></i> Enviar Consulta
                            </a>
                        </div>

                        <!-- Ubicación -->
                        <div class="ubicacion-taller mt-4">
                            <p class="mb-2">
                                <i class="bi bi-geo-alt-fill text-primary"></i>
                                <strong>Ubicación (Presencial):</strong> Calle Buenos Aires #1056, entre calle Thompson y Errázuriz, Quilpué, V región
                            </p>
                            <p>
                                <i class="bi bi-globe text-primary"></i>
                                <strong>Web:</strong> <a href="https://www.terapiascomplementariaselnath.cl" target="_blank">www.terapiascomplementariaselnath.cl</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mensaje Final -->
        <div class="text-center mt-5 mb-5">
            <div class="mensaje-final">
                <h3>🙌 ¡Te esperamos!</h3>
                <p>Descubre el poder sanador del Reiki Karuna y transforma tu vida</p>
            </div>
        </div>

        <!-- Sección para futuros talleres -->
        <div class="proximos-talleres mt-5 mb-5" style="display: none;">
            <h2 class="text-center mb-4">Próximos Talleres</h2>
            <div class="row" id="proximos-talleres-container">
                <!-- Aquí se agregarán futuros talleres -->
            </div>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
