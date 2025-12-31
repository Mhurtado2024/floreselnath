<?php
/**
 * Página de retorno cuando el pago falló
 */
require_once 'config/session.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago Rechazado - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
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

        .icono-error {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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

        .icono-error i {
            font-size: 4rem;
            color: white;
        }

        .titulo-error {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            color: #dc3545;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .mensaje-info {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: left;
        }

        .btn-volver {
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

        .btn-volver:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1rem;
            margin-top: 30px;
            margin-left: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
            color: white;
            background: #5a6268;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body class="p-4">
    <?php include "header.php"; ?>

    <div class="mensaje-container">
        <div class="icono-error">
            <i class="bi bi-x-circle-fill"></i>
        </div>

        <h1 class="titulo-error">Pago Rechazado</h1>
        <p class="lead text-muted">El pago no pudo ser procesado</p>

        <div class="mensaje-info">
            <h4><i class="bi bi-info-circle"></i> ¿Qué pasó?</h4>
            <p>Tu pago no fue aprobado. Esto puede deberse a:</p>
            <ul>
                <li>Fondos insuficientes en la tarjeta</li>
                <li>Datos de la tarjeta incorrectos</li>
                <li>La tarjeta no tiene habilitadas compras online</li>
                <li>El pago fue cancelado</li>
            </ul>
        </div>

        <div class="mensaje-info" style="background: #d1ecf1; border-left-color: #0dcaf0;">
            <h4 style="color: #0c5460;"><i class="bi bi-lightbulb"></i> ¿Qué puedo hacer?</h4>
            <p><strong>Puedes intentar nuevamente con:</strong></p>
            <ul>
                <li>Otra tarjeta</li>
                <li>Verificar los datos de tu tarjeta</li>
                <li>Pagar con transferencia bancaria (opción disponible en el checkout)</li>
            </ul>
        </div>

        <div>
            <a href="checkout.php" class="btn-volver">
                <i class="bi bi-arrow-left-circle"></i> Intentar Nuevamente
            </a>
            <a href="tienda.php" class="btn-secondary">
                <i class="bi bi-shop"></i> Volver a la Tienda
            </a>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
