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
    <title>Cruz de Ankh - Flores Elnath</title>
    <meta name="description" content="Limpieza energética con Cruz de Ankh, símbolo egipcio de vida y protección para armonizar tu energía.">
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
    <h1 class="page-title">CRUZ DE ANKH</h1>

    <div class="content-card">
        <p class="description-text">
            <strong>LIMPIEZA ENERGÉTICA CON CRUZ DE ANKH:</strong> La Cruz de Ankh o también conocida como llave de la vida. Es uno de los símbolos más antiguos usados por los egipcios como amuleto de fe, fertilidad y protección. Nos brinda la posibilidad de armonizar y neutralizar el campo electromagnético, beneficiar nuestro cuerpo físico y energético, acelerar nuestra evolución espiritual y aumentar la frecuencia vibratoria personal y del entorno, sus beneficios son inimaginables. Actualmente, la Cruz de Ankh es utilizada para realizar limpiezas energéticas y eliminar diferentes tipos de contaminaciones que alteran e interfieren en la vida de una persona, y potencia su energía para su máximo bienestar.
        </p>
        <p class="description-text">
            Una sesión de limpieza con Cruz de Ankh te permite identificar y eliminar más de 15 contaminaciones energéticas que interfieren y obstaculizan tu desarrollo personal, emocional, amoroso, social y profesional. La eliminación de estos interferentes genera un reseteo de tu energía, volviendo a tu pureza y esencia.
        </p>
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
