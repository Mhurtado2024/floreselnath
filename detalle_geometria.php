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
    <title>Geometría Sagrada - Flores Elnath</title>
    <meta name="description" content="La Geometría Sagrada utiliza figuras y patrones geométricos para conectar con energías universales.">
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
    <h1 class="page-title">GEOMETRÍA SAGRADA</h1>

    <div class="content-card">
        <p class="description-text">
            La Geometría Sagrada es el estudio de las formas y patrones geométricos que se encuentran en la naturaleza y el universo. Estas formas sagradas contienen códigos de información universal que actúan como llaves para acceder a niveles superiores de consciencia. Se utilizan para armonizar espacios, meditar, sanar y elevar la vibración energética personal y del entorno.
        </p>
        <p class="description-text">
            Cada símbolo geométrico sagrado porta una frecuencia específica que resuena con diferentes aspectos de nuestro ser. Al trabajar con estas formas, podemos equilibrar nuestros chakras, activar nuestro ADN espiritual, y conectar con la sabiduría ancestral contenida en estas estructuras perfectas.
        </p>
    </div>

    <h2 class="section-title">Símbolos de Geometría Sagrada</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">⭕</div>
            <div class="benefit-text">Flor de la Vida</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔺</div>
            <div class="benefit-text">Merkaba</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌀</div>
            <div class="benefit-text">Espiral Áurea</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔷</div>
            <div class="benefit-text">Cubo de Metatrón</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🕉️</div>
            <div class="benefit-text">Sri Yantra</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⬡</div>
            <div class="benefit-text">Semilla de la Vida</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔶</div>
            <div class="benefit-text">Vesica Piscis</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⚛️</div>
            <div class="benefit-text">Sólidos Platónicos</div>
        </div>
    </div>

    <h2 class="section-title">Beneficios de la Geometría Sagrada</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">🧘‍♀️</div>
            <div class="benefit-text">Profundiza la meditación</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⚡</div>
            <div class="benefit-text">Eleva la vibración energética</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🏠</div>
            <div class="benefit-text">Armoniza espacios</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌟</div>
            <div class="benefit-text">Activa el potencial espiritual</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">💎</div>
            <div class="benefit-text">Equilibra los chakras</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🧠</div>
            <div class="benefit-text">Expande la consciencia</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🛡️</div>
            <div class="benefit-text">Protección energética</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">💫</div>
            <div class="benefit-text">Conecta con la sabiduría universal</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌈</div>
            <div class="benefit-text">Armoniza cuerpo y mente</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">✨</div>
            <div class="benefit-text">Facilita la manifestación</div>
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
