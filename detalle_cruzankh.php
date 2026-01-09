<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cruz de Ankh - Terapias Elnath</title>
    <meta name="description" content="Limpieza energética con Cruz de Ankh, símbolo egipcio de vida y protección para armonizar tu energía.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/global/header.css">
    <link href="css/styles.css" rel="stylesheet">
    <style>
        main h1 {
            background: none !important;
            background-color: transparent !important;
            padding: 0 !important;
        }

        .page-title {
            color: #000000 !important;
            font-weight: 800;
            font-size: 3rem;
            font-style: italic;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8), 0 0 10px rgba(255, 255, 255, 0.6);
            margin-bottom: 20px;
            text-align: center;
            background: none !important;
            background-color: transparent !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }

        .content-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .description-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #555;
            text-align: justify;
            margin-bottom: 30px;
        }

        .section-title {
            color: #4a5d23;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Beneficios */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .benefit-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eaf6 100%);
            border-radius: 15px;
            padding: 25px 15px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .benefit-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
        }

        .benefit-text {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            line-height: 1.4;
        }

        .btn-volver {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-volver:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .content-card {
                padding: 25px;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .benefits-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Carousel controls */
        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-control-prev {
            left: -70px;
        }

        .carousel-control-next {
            right: -70px;
        }

        .carousel-inner {
            padding: 20px 0;
        }

        @media (max-width: 768px) {
            .carousel-control-prev {
                left: -30px;
            }

            .carousel-control-next {
                right: -30px;
            }
        }

        /* Terapia cards */
        .terapia-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .terapia-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .terapia-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .terapia-card:hover::before {
            transform: scaleX(1);
        }

        .terapia-card h5 {
            font-weight: 800;
            color: #000000 !important;
            margin-top: 15px;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9),
                         0 0 8px rgba(255, 255, 255, 0.7),
                         0 0 12px rgba(255, 255, 255, 0.5) !important;
            background: none !important;
            -webkit-background-clip: unset !important;
            -webkit-text-fill-color: #000000 !important;
            background-clip: unset !important;
            filter: none !important;
        }

        .imagen-marco {
            position: relative;
            width: 100%;
            aspect-ratio: 4/3;
            border-radius: 15px;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eaf6 100%);
            padding: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .imagen-marco::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            right: 5px;
            bottom: 5px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 10px;
            pointer-events: none;
        }

        .imagen-marco img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.4s ease;
        }

        .imagen-marco:hover img {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<main class="container mt-5">
    <h1 class="page-title">CRUZ DE ANKH</h1>

    <div class="content-card">
        <div style="background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%); padding: 30px; border-radius: 20px; margin-bottom: 30px; border-left: 5px solid #ffa726;">
            <p style="text-align: center; font-size: 1.3rem; font-weight: 600; color: #333; margin-bottom: 0;">
                <span style="color: #ffa726; font-size: 1.5rem;">☥ CRUZ DE ANKH ☥</span><br>
                La llave de la vida - Símbolo egipcio ancestral
            </p>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #ff9800;">
                    <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">☥</div>
                    <h4 style="color: #ff9800; font-weight: 700; text-align: center; margin-bottom: 15px;">Símbolo Egipcio</h4>
                    <p style="margin-bottom: 0; font-size: 1rem; line-height: 1.6; color: #555;">
                        La Cruz de Ankh o también conocida como <strong>llave de la vida</strong>. Es uno de los símbolos más antiguos usados por los egipcios como amuleto de <strong>fe, fertilidad y protección</strong>.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #ffa726;">
                    <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">✨</div>
                    <h4 style="color: #ffa726; font-weight: 700; text-align: center; margin-bottom: 15px;">Poder de Armonización</h4>
                    <p style="margin-bottom: 0; font-size: 1rem; line-height: 1.6; color: #555;">
                        Nos brinda la posibilidad de <strong>armonizar y neutralizar el campo electromagnético</strong>, beneficiar nuestro cuerpo físico y energético, acelerar nuestra evolución espiritual y aumentar la frecuencia vibratoria personal y del entorno.
                    </p>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); padding: 25px; border-radius: 15px; margin-bottom: 20px;">
            <div style="display: flex; align-items: flex-start; gap: 20px;">
                <div style="font-size: 3rem; flex-shrink: 0;">🔮</div>
                <div>
                    <h5 style="color: #2e7d32; font-weight: 700; margin-bottom: 10px;">Limpieza Energética Profunda</h5>
                    <p style="font-size: 1.1rem; line-height: 1.7; color: #555; margin-bottom: 0;">
                        Actualmente, la Cruz de Ankh es utilizada para realizar <strong>limpiezas energéticas</strong> y eliminar diferentes tipos de contaminaciones que alteran e interfieren en la vida de una persona, y potencia su energía para su máximo bienestar.
                    </p>
                </div>
            </div>
        </div>

        <div style="background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); padding: 25px; border-radius: 15px; margin-bottom: 30px;">
            <div style="display: flex; align-items: flex-start; gap: 20px;">
                <div style="font-size: 3rem; flex-shrink: 0;">🌟</div>
                <div>
                    <h5 style="color: #7b1fa2; font-weight: 700; margin-bottom: 10px;">Reseteo Energético</h5>
                    <p style="font-size: 1.1rem; line-height: 1.7; color: #555; margin-bottom: 0;">
                        Una sesión de limpieza con Cruz de Ankh te permite identificar y eliminar <strong>más de 15 contaminaciones energéticas</strong> que interfieren y obstaculizan tu desarrollo personal, emocional, amoroso, social y profesional. La eliminación de estos interferentes genera un reseteo de tu energía, volviendo a tu pureza y esencia.
                    </p>
                </div>
            </div>
        </div>

        <?php
        // Mostrar carrusel dinámico desde base de datos
        require_once 'includes/carrusel_dinamico.php';
        mostrarCarruselDinamico('detalle_cruzankh');
        ?>
    </div>

    <h2 class="section-title">Beneficios de una sesión</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">✨</div>
            <div class="benefit-text">Limpia cordones energéticos negativos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔮</div>
            <div class="benefit-text">Limpia votos de vidas pasadas</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🧘</div>
            <div class="benefit-text">Armoniza y limpia tus chakras</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🛡️</div>
            <div class="benefit-text">Elimina magia ritual</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">☮️</div>
            <div class="benefit-text">Recupera tu armonía y bienestar</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">👻</div>
            <div class="benefit-text">Te libera de entidades y desencarnados</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🚪</div>
            <div class="benefit-text">Te ayuda a abrir caminos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⚡</div>
            <div class="benefit-text">Te ayuda a aumentar tu energía y vibración</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">💫</div>
            <div class="benefit-text">Sella fugas energéticas</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌀</div>
            <div class="benefit-text">Libera de cargas de vidas pasadas</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🏠</div>
            <div class="benefit-text">Limpieza de espacios</div>
        </div>
    </div>

    <!-- Otras Terapias --
    <h2 class="section-title">OTRAS TERAPIAS</h2>

    <div id="terapiasCarousel" class="carousel slide mt-5 mb-5" data-bs-interval="4000" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Slide 1 --
            <div class="carousel-item active">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="terapia-card">
                            <a href="detalle_flores.php" class="text-decoration-none">
                                <div class="imagen-marco">
                                    <img src="img/carrusel/flores de bach.png" alt="Flores de Bach" />
                                </div>
                                <h5>FLORES DE BACH</h5>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="terapia-card">
                            <a href="detalle_geometria.php" class="text-decoration-none">
                                <div class="imagen-marco">
                                    <img src="img/carrusel/geometria sagrada.png" alt="Geometría Sagrada" />
                                </div>
                                <h5>GEOMETRÍA SAGRADA</h5>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="terapia-card">
                            <a href="detalle_reiki.php" class="text-decoration-none">
                                <div class="imagen-marco">
                                    <img src="img/carrusel/reiki.png" alt="Reiki" />
                                </div>
                                <h5>REIKI</h5>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 --
            <div class="carousel-item">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="terapia-card">
                            <a href="detalle_bio.php" class="text-decoration-none">
                                <div class="imagen-marco">
                                    <img src="img/carrusel/biomagnetismo.png" alt="Biomagnetismo" />
                                </div>
                                <h5>BIOMAGNETISMO</h5>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="terapia-card">
                            <a href="detalle_tameana.php" class="text-decoration-none">
                                <div class="imagen-marco">
                                    <img src="img/carrusel/tameana.png" alt="Tameana" />
                                </div>
                                <h5>TAMEANA</h5>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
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
    -->

    <div class="text-center mb-5">
        <a href="terapias.php" class="btn btn-primary btn-lg mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 15px 50px; font-size: 1.3rem; font-weight: 700; border-radius: 15px; box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4); transition: all 0.3s ease; display: inline-block;">
            <i class="bi bi-calendar-check"></i> Agendar Terapia
        </a>
        <br>
        <br>
        <a href="index.php" class="btn-volver">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>
</main>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
