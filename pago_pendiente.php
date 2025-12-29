<?php
/**
 * Página de retorno cuando el pago está pendiente
 */
require_once 'config/session.php';

// Obtener datos de la URL
$external_reference = $_GET['external_reference'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago Pendiente - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: url('img/flores/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .mensaje-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 60px 40px;
            margin: 50px auto;
            max-width: 700px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
        }

        .icono-pendiente {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        .icono-pendiente i {
            font-size: 4rem;
            color: white;
        }

        .titulo-pendiente {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            color: #ff9800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .numero-pedido {
            background: #fff3cd;
            border: 2px dashed #ffc107;
            border-radius: 15px;
            padding: 20px;
            margin: 30px 0;
        }

        .numero-pedido h3 {
            color: #856404;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .numero-pedido .numero {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ff9800;
            letter-spacing: 2px;
        }

        .mensaje-info {
            background: #d1ecf1;
            border-left: 4px solid #0dcaf0;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: left;
        }

        .mensaje-info h4 {
            color: #0c5460;
            margin-bottom: 15px;
        }

        .btn-inicio {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1rem;
            margin-top: 30px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-inicio:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body class="p-4">
    <?php include "header.php"; ?>

    <div class="mensaje-container">
        <div class="icono-pendiente">
            <i class="bi bi-clock-history"></i>
        </div>

        <h1 class="titulo-pendiente">Pago Pendiente</h1>
        <p class="lead text-muted">Tu pago está siendo procesado</p>

        <?php if ($external_reference): ?>
        <div class="numero-pedido">
            <h3><i class="bi bi-receipt"></i> Número de Pedido</h3>
            <div class="numero"><?php echo htmlspecialchars($external_reference); ?></div>
        </div>
        <?php endif; ?>

        <div class="mensaje-info">
            <h4><i class="bi bi-info-circle"></i> ¿Qué significa esto?</h4>
            <p>Tu pago está siendo verificado. Esto puede deberse a:</p>
            <ul>
                <li><strong>Transferencia bancaria:</strong> Puede tardar hasta 48 horas en acreditarse</li>
                <li><strong>Pago en efectivo:</strong> Esperando confirmación del pago</li>
                <li><strong>Verificación adicional:</strong> El banco está validando la transacción</li>
            </ul>
        </div>

        <div class="mensaje-info" style="background: #e7f3ff; border-left-color: #2196f3;">
            <h4 style="color: #0d47a1;"><i class="bi bi-envelope"></i> Te mantendremos informado</h4>
            <p><strong>Recibirás un email</strong> cuando tu pago sea confirmado.</p>
            <p>Puedes revisar el estado de tu pedido en tu correo electrónico.</p>
        </div>

        <a href="index.php" class="btn-inicio">
            <i class="bi bi-house-door"></i> Volver al Inicio
        </a>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
