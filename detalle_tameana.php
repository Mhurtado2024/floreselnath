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
    <title>Terapia Tameana - Terapias Elnath</title>
    <meta name="description" content="Terapia Tameana que utiliza cristales y símbolos sagrados para generar alta vibración energética.">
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
    <h1 class="page-title">TERAPIA TAMEANA</h1>

    <div class="content-card">
        <div style="background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); padding: 30px; border-radius: 20px; margin-bottom: 30px; border-left: 5px solid #764ba2;">
            <p class="description-text" style="font-size: 1.3rem; font-weight: 600; color: #333; text-align: center; margin-bottom: 0;">
                <span style="color: #764ba2; font-size: 1.5rem;">✨ TAMEANA ✨</span><br>
                Una técnica pleyadiana de elevada frecuencia energética
            </p>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #667eea;">
                    <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">👤</div>
                    <h4 style="color: #667eea; font-weight: 700; text-align: center; margin-bottom: 15px;">Juan Manuel Giordano</h4>
                    <p class="description-text" style="margin-bottom: 0; font-size: 1rem;">
                        Nace el 1 de noviembre de 1972 en Alta Gracia, Córdoba, Argentina. Es un <strong>canal y médium psíquico</strong> con una capacidad innata de transmitir vibración y energía en una frecuencia muy elevada. Durante el año 2007 desarrolla la experiencia Tameana que hoy se extiende como práctica de sanación en todo el mundo.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #764ba2;">
                    <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">🌟</div>
                    <h4 style="color: #764ba2; font-weight: 700; text-align: center; margin-bottom: 15px;">Origen Pleyadiano</h4>
                    <p class="description-text" style="margin-bottom: 0; font-size: 1rem;">
                        Fueron los pleyadianos quienes se acercaron a Juan Manuel con sus primeras enseñanzas. El resumen de las ideas que traían consigo es que <strong>todo es vibración</strong>. Tameana es una puerta a nosotros mismos, a nuestro reconocimiento profundo.
                    </p>
                </div>
            </div>
        </div>

        <p class="description-text" style="text-align: center; font-style: italic; background: #e8f5e9; padding: 20px; border-radius: 10px; border-left: 4px solid #4caf50; margin-bottom: 25px;">
            Este trabajo con cristales invoca en nosotros la voluntad de alcanzar la plenitud, estimulando en nuestro interior un <strong>proceso de transformación</strong> en varios niveles.
        </p>

        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div style="background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); padding: 20px; border-radius: 15px; height: 100%;">
                    <div style="display: flex; align-items: flex-start; gap: 15px;">
                        <div style="font-size: 2rem; flex-shrink: 0;">⚡</div>
                        <p style="margin: 0; font-size: 1rem; line-height: 1.6;">
                            Es una <strong>tecnología vibracional</strong> que actúa en todos los planos del ser, ayudando al cuerpo a liberar el estrés y los bloqueos originados en planos sutiles, sintonizando su frecuencia con el campo electromagnético de la Tierra.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); padding: 20px; border-radius: 15px; height: 100%;">
                    <div style="display: flex; align-items: flex-start; gap: 15px;">
                        <div style="font-size: 2rem; flex-shrink: 0;">🚪</div>
                        <p style="margin: 0; font-size: 1rem; line-height: 1.6;">
                            Es una <strong>puerta hacia nosotros mismos</strong>, hacia el reconocimiento profundo de lo que somos. Es la comprensión de la relación recíproca que une a todas las cosas en el universo.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div style="background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); padding: 20px; border-radius: 15px; height: 100%;">
                    <div style="display: flex; align-items: flex-start; gap: 15px;">
                        <div style="font-size: 2rem; flex-shrink: 0;">🙏</div>
                        <p style="margin: 0; font-size: 1rem; line-height: 1.6;">
                            Es una <strong>invitación a sentirnos</strong>, a través de una práctica sencilla y ordenada, desde su estructura hasta la metodología que la sustenta.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); padding: 20px; border-radius: 15px; height: 100%;">
                    <div style="display: flex; align-items: flex-start; gap: 15px;">
                        <div style="font-size: 2rem; flex-shrink: 0;">🌱</div>
                        <p style="margin: 0; font-size: 1rem; line-height: 1.6;">
                            Es un <strong>despertar a la semilla del Ser</strong>, conectándonos con nuestro espíritu original mediante la profunda transformación de la vibración en cada célula de nuestro cuerpo.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <?php
        // Mostrar carrusel dinámico desde base de datos
        require_once 'includes/carrusel_dinamico.php';
        mostrarCarruselDinamico('detalle_tameana');
        ?>
    </div>

    <h2 class="section-title">7 Niveles de Tameana</h2>

    <div style="background: linear-gradient(135deg, #e8eaf6 0%, #f5f7fa 100%); padding: 30px; border-radius: 20px; margin-bottom: 30px;">
        <p style="text-align: center; font-size: 1.2rem; color: #333; margin-bottom: 0;">
            Cada nivel de Tameana trabaja diferentes aspectos del ser, elevando progresivamente tu frecuencia vibratoria y conexión espiritual
        </p>
    </div>

    <div class="row mb-4">
        <!-- Nivel 1: SALUSH NAHÍ -->
        <div class="col-lg-6 mb-4">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 5px solid #ff6b6b;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2.5rem;">1️⃣</div>
                    <div>
                        <h4 style="color: #ff6b6b; font-weight: 700; margin: 0;">SALUSH NAHÍ</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #666; font-style: italic;">Nivel 1 - Fundación</p>
                    </div>
                </div>
                <p style="font-size: 1rem; line-height: 1.6; color: #555; margin-bottom: 0;">
                    Se aplican 13 cristales de cuarzo sobre el cuerpo generando una <strong>estructura energética sagrada</strong>. Limpia, alinea y equilibra el campo energético, preparando el cuerpo físico y sutil para elevar su vibración.
                </p>
            </div>
        </div>

        <!-- Nivel 2: MA'AT -->
        <div class="col-lg-6 mb-4">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 5px solid #4ecdc4;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2.5rem;">2️⃣</div>
                    <div>
                        <h4 style="color: #4ecdc4; font-weight: 700; margin: 0;">MA'AT</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #666; font-style: italic;">Nivel 2 - Equilibrio</p>
                    </div>
                </div>
                <p style="font-size: 1rem; line-height: 1.6; color: #555; margin-bottom: 0;">
                    Trabaja con <strong>equilibrio y justicia divina</strong>. Utiliza cristales sobre puntos específicos del cuerpo para balancear las polaridades internas, armonizando el yin y yang, lo masculino y femenino en nuestro ser.
                </p>
            </div>
        </div>

        <!-- Nivel 3: PŪJĀ -->
        <div class="col-lg-6 mb-4">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 5px solid #95e1d3;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2.5rem;">3️⃣</div>
                    <div>
                        <h4 style="color: #95e1d3; font-weight: 700; margin: 0;">PŪJĀ</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #666; font-style: italic;">Nivel 3 - Purificación</p>
                    </div>
                </div>
                <p style="font-size: 1rem; line-height: 1.6; color: #555; margin-bottom: 0;">
                    <strong>Purificación profunda</strong> del ser. Limpia patrones emocionales densos, traumas almacenados en las células y memorias que bloquean nuestro crecimiento espiritual. Es un proceso de liberación transformadora.
                </p>
            </div>
        </div>

        <!-- Nivel 4: H'AMA AMBIENTES -->
        <div class="col-lg-6 mb-4">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 5px solid #f38181;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2.5rem;">4️⃣</div>
                    <div>
                        <h4 style="color: #f38181; font-weight: 700; margin: 0;">H'AMA AMBIENTES</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #666; font-style: italic;">Nivel 4 - Espacios</p>
                    </div>
                </div>
                <p style="font-size: 1rem; line-height: 1.6; color: #555; margin-bottom: 0;">
                    Se aplica en <strong>espacios físicos</strong> (hogares, consultorios, oficinas). Limpia energías densas acumuladas, transmuta cargas emocionales del ambiente y eleva la frecuencia vibratoria del lugar.
                </p>
            </div>
        </div>

        <!-- Nivel 5: TAMEANA NIÑOS -->
        <div class="col-lg-6 mb-4">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 5px solid #ffd93d;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2.5rem;">5️⃣</div>
                    <div>
                        <h4 style="color: #ffd93d; font-weight: 700; margin: 0;">TAMEANA NIÑOS</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #666; font-style: italic;">Nivel 5 - Infancia</p>
                    </div>
                </div>
                <p style="font-size: 1rem; line-height: 1.6; color: #555; margin-bottom: 0;">
                    Adaptación especial para <strong>niños</strong>. Sesiones más breves y dinámicas que respetan su naturaleza. Ayuda a equilibrar su energía, calmar la hiperactividad y potenciar sus capacidades naturales.
                </p>
            </div>
        </div>

        <!-- Nivel 6: CALMA INTERNA -->
        <div class="col-lg-6 mb-4">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 5px solid #a8e6cf;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2.5rem;">6️⃣</div>
                    <div>
                        <h4 style="color: #a8e6cf; font-weight: 700; margin: 0;">CALMA INTERNA</h4>
                        <p style="margin: 0; font-size: 0.9rem; color: #666; font-style: italic;">Nivel 6 - Paz Interior</p>
                    </div>
                </div>
                <p style="font-size: 1rem; line-height: 1.6; color: #555; margin-bottom: 0;">
                    Genera un estado profundo de <strong>paz y serenidad interior</strong>. Trabaja sobre el sistema nervioso, equilibrando la mente y las emociones. Ideal para estrés, ansiedad y agitación mental.
                </p>
            </div>
        </div>

        <!-- Nivel 7: ILUMINACIÓN -->
        <div class="col-lg-12 mb-4">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); color: white;">
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 15px;">
                    <div style="font-size: 3rem;">7️⃣</div>
                    <div>
                        <h4 style="color: white; font-weight: 700; margin: 0; font-size: 1.8rem;">ILUMINACIÓN</h4>
                        <p style="margin: 0; font-size: 1rem; font-style: italic; opacity: 0.9;">Nivel 7 - Despertar Supremo</p>
                    </div>
                </div>
                <p style="font-size: 1.1rem; line-height: 1.7; margin-bottom: 0;">
                    El nivel más elevado de Tameana. Trabaja con <strong>frecuencias de luz pleyadiana de altísima vibración</strong>. Activa códigos de luz del ADN, expande la conciencia y facilita la reconexión con tu esencia divina. Es la puerta hacia estados superiores de consciencia.
                </p>
            </div>
        </div>
    </div>

    <h2 class="section-title">Beneficios de la Terapia Tameana</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">✨</div>
            <div class="benefit-text">Activa códigos de luz del ADN</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌟</div>
            <div class="benefit-text">Eleva la frecuencia vibratoria</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">💎</div>
            <div class="benefit-text">Limpia y activa los chakras</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌈</div>
            <div class="benefit-text">Sana traumas emocionales profundos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🧘</div>
            <div class="benefit-text">Equilibra cuerpo, mente y espíritu</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">💫</div>
            <div class="benefit-text">Reconecta con el ser superior</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔮</div>
            <div class="benefit-text">Libera patrones kármicos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌠</div>
            <div class="benefit-text">Despierta capacidades dormidas</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🦋</div>
            <div class="benefit-text">Facilita la transformación personal</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🕊️</div>
            <div class="benefit-text">Genera paz y armonía interior</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⚡</div>
            <div class="benefit-text">Aumenta la energía vital</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌌</div>
            <div class="benefit-text">Conecta con energías cósmicas</div>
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
                            <a href="detalle_cruzankh.php" class="text-decoration-none">
                                <div class="imagen-marco">
                                    <img src="img/carrusel/cruz de ankh.png" alt="Cruz de Ankh" />
                                </div>
                                <h5>CRUZ DE ANKH</h5>
                            </a>
                        </div>
                    </div>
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
