<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}

require_once 'config/database.php';
require_once 'registrar_visita.php';
registrarVisita('terapias.php');

try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM terapias WHERE activo = 1 ORDER BY nombre");
    $terapias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Error al cargar las terapias: " . $e->getMessage();
    $terapias = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Terapias - Terapias Elnath</title>
    <meta name="description" content="Terapias complementarias: Cruz de Ankh, Biomagnetismo, Reiki y Tameana. Sesiones presenciales y a distancia.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

        .service-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .service-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .service-title {
            color: #4a5d23;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .service-description {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .service-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .service-info p {
            margin-bottom: 8px;
            color: #555;
        }

        .service-info strong {
            color: #000;
        }

        .price {
            font-size: 2rem;
            font-weight: 800;
            color: #4a5d23;
            margin-bottom: 15px;
        }

        .btn-reservar {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-reservar:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(74, 93, 35, 0.3);
            color: white;
        }

        .page-title {
            color: #000000 !important;
            font-weight: 800;
            font-size: 3rem;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8), 0 0 10px rgba(255, 255, 255, 0.6);
            margin-bottom: 20px;
            text-align: center;
            background: none !important;
            background-color: transparent !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }

        .page-subtitle {
            color: #1e3a8a;
            font-size: 1.5rem;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8);
            margin-bottom: 50px;
            text-align: center;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main class="container mt-5">
    <div class="text-center">
        <h1 class="page-title">TERAPIAS</h1>
        <p class="page-subtitle">Sesiones de 1 hora - Modalidad presencial o a distancia</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($terapias as $terapia): ?>
            <div class="col-lg-6">
                <div class="service-card">
                    <img src="<?= htmlspecialchars($terapia['imagen']) ?>" alt="<?= htmlspecialchars($terapia['nombre']) ?>" class="service-image">

                    <h2 class="service-title"><?= htmlspecialchars($terapia['nombre']) ?></h2>

                    <p class="service-description">
                        <?= htmlspecialchars($terapia['descripcion']) ?>
                    </p>

                    <div class="service-info">
                        <p><strong><i class="bi bi-clock"></i> Duración:</strong> <?= htmlspecialchars($terapia['duracion']) ?></p>
                        <p><strong><i class="bi bi-geo-alt"></i> Modalidad:</strong> <?= htmlspecialchars($terapia['modalidad']) ?></p>
                    </div>

                    <div class="price">
                        $<?= number_format($terapia['precio'], 0, ',', '.') ?> CLP
                    </div>

                    <div class="text-center">
                        <a href="detalle_terapia.php?id=<?= $terapia['id'] ?>" class="btn btn-reservar">
                            <i class="bi bi-credit-card"></i> Pagar y Reservar
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($terapias)): ?>
        <div class="alert alert-info text-center" role="alert">
            <h4>No hay terapias disponibles en este momento</h4>
            <p>Por favor, vuelve más tarde o contáctanos directamente.</p>
        </div>
    <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>

</body>
</html>
