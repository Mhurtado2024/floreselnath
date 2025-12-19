<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Reserva - Flores Elnath</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <style>
        main h1 {
            background: none !important;
            background-color: transparent !important;
            padding: 0 !important;
        }

        .confirmation-container {
            background: white;
            border-radius: 20px;
            padding: 50px;
            margin: 50px auto;
            max-width: 700px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .success-icon {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 20px;
        }

        .pending-icon {
            font-size: 5rem;
            color: #ffc107;
            margin-bottom: 20px;
        }

        .confirmation-title {
            color: #4a5d23;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .confirmation-message {
            color: #333;
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: left;
        }

        .info-box h5 {
            color: #4a5d23;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .info-box p {
            color: #666;
            margin-bottom: 10px;
        }

        .btn-home {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(74, 93, 35, 0.3);
            color: white;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <div class="confirmation-container">
        <?php
        $numeroReserva = isset($_GET['reserva']) ? htmlspecialchars($_GET['reserva']) : '';
        ?>
        <i class="bi bi-check-circle-fill success-icon"></i>
        <h1 class="confirmation-title">¡Reserva Confirmada!</h1>
        <?php if ($numeroReserva): ?>
            <p class="confirmation-message">
                Tu reserva ha sido registrada exitosamente.
            </p>
            <div style="background: #e8f5e9; padding: 15px; border-radius: 10px; margin: 20px 0;">
                <p style="margin: 0; color: #2e7d32; font-weight: 600;">
                    <i class="bi bi-ticket-detailed"></i> Número de Reserva: <strong><?= $numeroReserva ?></strong>
                </p>
            </div>
        <?php else: ?>
            <p class="confirmation-message">
                Tu reserva ha sido registrada exitosamente.
            </p>
        <?php endif; ?>

        <div class="info-box">
            <h5><i class="bi bi-info-circle-fill"></i> Próximos Pasos</h5>
            <p><strong>1.</strong> Nos pondremos en contacto contigo en las próximas 24 horas para coordinar la fecha y hora de tu sesión.</p>
            <p><strong>2.</strong> Si elegiste la modalidad a distancia, te enviaremos las instrucciones necesarias.</p>
            <p><strong>3.</strong> Hemos enviado un correo de confirmación con todos los detalles a tu email.</p>
            <p><strong>4.</strong> Te recordaremos tu sesión 24 horas antes de la fecha acordada.</p>
        </div>

        <div class="info-box">
            <h5><i class="bi bi-envelope-fill"></i> Contacto</h5>
            <p>Si tienes alguna pregunta, no dudes en contactarnos:</p>
            <p><i class="bi bi-phone"></i> +56 9 4689 4771</p>
            <p><i class="bi bi-envelope"></i> contacto@floreselnath.cl</p>
        </div>

        <a href="index.php" class="btn-home">
            <i class="bi bi-house-fill"></i> Volver al Inicio
        </a>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>

</body>
</html>
