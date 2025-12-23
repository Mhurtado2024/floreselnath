<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terapia Tameana - Flores Elnath</title>
    <meta name="description" content="Terapia Tameana que utiliza cristales y símbolos sagrados para generar alta vibración energética.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
    </style>
</head>
<body>

<?php include "header.php"; ?>

<main class="container mt-5">
    <h1 class="page-title">TERAPIA TAMEANA</h1>

    <div class="content-card">
        <p class="description-text">
            La Terapia Tameana es una técnica energética ancestral de origen pleyadiano que trabaja con energías cósmicas de alta vibración. Esta terapia utiliza símbolos sagrados trazados en el aire sobre el cuerpo del receptor, junto con cristales de cuarzo, para canalizar energía universal y activar los códigos de luz dormidos en nuestro ADN espiritual.
        </p>
        <p class="description-text">
            Durante una sesión de Tameana, se activan los 13 puntos energéticos principales del cuerpo, liberando bloqueos profundos, sanando traumas de vidas pasadas y presente, y elevando la frecuencia vibratoria. Esta terapia trabaja en los planos físico, emocional, mental y espiritual, generando una profunda transformación y reconexión con nuestro ser superior.
        </p>
    </div>

    <h2 class="section-title">Niveles de Tameana</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">1️⃣</div>
            <div class="benefit-text">Tameana Nivel 1</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">2️⃣</div>
            <div class="benefit-text">Tameana Nivel 2</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">3️⃣</div>
            <div class="benefit-text">Tameana Nivel 3</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">4️⃣</div>
            <div class="benefit-text">Tameana Nivel 4</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">5️⃣</div>
            <div class="benefit-text">Tameana Nivel 5</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">6️⃣</div>
            <div class="benefit-text">Tameana Nivel 6</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">7️⃣</div>
            <div class="benefit-text">Tameana Nivel 7</div>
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

    <div class="text-center mb-5">
        <a href="index.php" class="btn-volver">
            <i class="bi bi-arrow-left"></i> Volver al inicio
        </a>
    </div>
</main>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
