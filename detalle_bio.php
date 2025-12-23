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
    <title>Biomagnetismo - Flores Elnath</title>
    <meta name="description" content="Terapia de Biomagnetismo que busca restablecer el equilibrio corporal mediante el uso de imanes.">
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
    <h1 class="page-title">BIOMAGNETISMO</h1>

    <div class="content-card">
        <p class="description-text">
            El Biomagnetismo Médico es una terapia desarrollada por el Dr. Isaac Goiz Durán que utiliza pares de imanes de mediana intensidad para detectar y corregir desequilibrios en el pH del organismo. Esta técnica se basa en el principio de que muchas patologías están relacionadas con alteraciones en el nivel de acidez y alcalinidad de diferentes áreas del cuerpo, creando un entorno favorable para microorganismos patógenos.
        </p>
        <p class="description-text">
            Al colocar los imanes en puntos específicos del cuerpo, se neutralizan las cargas electromagnéticas anormales, restableciendo el equilibrio natural del organismo. Esto permite que el cuerpo active sus propios mecanismos de autocuración, eliminando virus, bacterias, hongos y parásitos de forma natural, sin efectos secundarios.
        </p>
    </div>

    <h2 class="section-title">Principios del Biomagnetismo</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">🧲</div>
            <div class="benefit-text">Pares Biomagnéticos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⚖️</div>
            <div class="benefit-text">Equilibrio del pH</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔬</div>
            <div class="benefit-text">Rastreo de patógenos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🎯</div>
            <div class="benefit-text">Tratamiento específico</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌊</div>
            <div class="benefit-text">Drenaje de toxinas</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔋</div>
            <div class="benefit-text">Restauración energética</div>
        </div>
    </div>

    <h2 class="section-title">Beneficios del Biomagnetismo</h2>

    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="benefit-icon">💪</div>
            <div class="benefit-text">Fortalece el sistema inmunológico</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🦠</div>
            <div class="benefit-text">Elimina virus, bacterias y hongos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">⚡</div>
            <div class="benefit-text">Aumenta la energía vital</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">😌</div>
            <div class="benefit-text">Reduce inflamaciones</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🩺</div>
            <div class="benefit-text">Alivia dolores crónicos</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌿</div>
            <div class="benefit-text">Tratamiento sin efectos secundarios</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔄</div>
            <div class="benefit-text">Mejora la circulación</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🧘</div>
            <div class="benefit-text">Equilibra el sistema nervioso</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">💆</div>
            <div class="benefit-text">Reduce el estrés</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌟</div>
            <div class="benefit-text">Previene enfermedades</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🔧</div>
            <div class="benefit-text">Regula funciones orgánicas</div>
        </div>
        <div class="benefit-card">
            <div class="benefit-icon">🌈</div>
            <div class="benefit-text">Mejora la calidad de vida</div>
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
