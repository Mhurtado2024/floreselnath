<?php
// Obtener datos de la reserva desde la base de datos
require_once 'config/database.php';

$numeroReserva = isset($_GET['reserva']) ? htmlspecialchars($_GET['reserva']) : '';
$metodoPago = 'mercadopago'; // Valor por defecto
$total = 0;

if ($numeroReserva) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT metodo_pago, total FROM pedidos WHERE numero_pedido = ?");
        $stmt->execute([$numeroReserva]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($reserva) {
            $metodoPago = $reserva['metodo_pago'];
            $total = $reserva['total'];
        }
    } catch (Exception $e) {
        error_log("Error al obtener datos de reserva: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Reserva - Terapias Elnath</title>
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

        <!-- Contenedor para información de pago dinámico -->
        <div id="info-pago-container"></div>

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
            <p><i class="bi bi-envelope"></i> ventas@floreselnath.cl</p>
        </div>

        <a href="index.php" class="btn-home">
            <i class="bi bi-house-fill"></i> Volver al Inicio
        </a>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Función para formatear precios
function formatearPrecio(precio) {
    return '$' + Number(precio).toLocaleString('es-CL', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// Función para mostrar instrucciones de pago según método
function mostrarInstruccionesPago(metodoPago, total) {
    const urlParams = new URLSearchParams(window.location.search);
    const numeroReserva = urlParams.get('reserva');
    let html = '';

    if (metodoPago === 'transferencia') {
        html = `
            <div style="background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 10px; padding: 25px; margin: 30px 0; text-align: left;">
                <h4 style="color: #856404; margin-bottom: 20px;">
                    <i class="bi bi-bank"></i> Instrucciones de Pago por Transferencia
                </h4>
                <p><strong>Por favor, realiza la transferencia a la siguiente cuenta:</strong></p>

                <div style="background: white; padding: 20px; border-radius: 8px; margin: 15px 0;">
                    <div style="margin-bottom: 10px;"><strong>Titular:</strong> Carla Mabel Westermayer Rojas</div>
                    <div style="margin-bottom: 10px;"><strong>RUT:</strong> 16.710.890-3</div>
                    <div style="margin-bottom: 10px;"><strong>Banco:</strong> Banco Santander</div>
                    <div style="margin-bottom: 10px;"><strong>Tipo:</strong> Cuenta Corriente</div>
                    <div style="margin-bottom: 10px;"><strong>Número:</strong> 0-000-83-37231-1</div>
                    <div style="margin-bottom: 10px;"><strong>Email:</strong> carlawestermayer87@hotmail.com</div>

                    <div style="margin-top: 15px; padding-top: 15px; border-top: 2px solid #ffc107;">
                        <strong style="font-size: 1.2rem;">Monto a transferir:</strong>
                        <span style="font-size: 1.5rem; color: #4a148c; font-weight: bold;">${formatearPrecio(total)}</span>
                    </div>
                </div>

                <div style="background: #fff; border: 2px solid #ffc107; padding: 15px; border-radius: 8px; margin-top: 20px;">
                    <h5 style="color: #856404; margin-bottom: 15px;">
                        <i class="bi bi-exclamation-triangle-fill"></i> Importante:
                    </h5>
                    <ul style="margin: 0; padding-left: 20px; color: #856404;">
                        <li style="margin-bottom: 10px;">
                            Después de realizar la transferencia, <strong>envía el comprobante por WhatsApp</strong>
                            al <strong>+56 9 4689 4771</strong>
                        </li>
                        <li style="margin-bottom: 10px;">
                            Indica tu <strong>nombre completo</strong> y <strong>número de reserva: ${numeroReserva}</strong>
                        </li>
                        <li style="margin-bottom: 0;">
                            Tu reserva será procesada una vez confirmado el pago
                        </li>
                    </ul>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="https://wa.me/56946894771?text=Hola,%20realicé%20una%20transferencia%20para%20la%20reserva%20${numeroReserva}"
                       target="_blank"
                       class="btn btn-success"
                       style="background: #25d366; border: none; padding: 12px 30px; font-weight: 600; text-decoration: none; display: inline-block; border-radius: 8px;">
                        <i class="bi bi-whatsapp"></i> Enviar Comprobante por WhatsApp
                    </a>
                </div>
            </div>
        `;
    } else if (metodoPago === 'mercadopago') {
        html = `
            <div style="background: #e8f5e9; border-left: 4px solid #4caf50; border-radius: 10px; padding: 20px; margin: 30px 0; text-align: left;">
                <h5 style="color: #2e7d32; margin-bottom: 10px;">
                    <i class="bi bi-check-circle-fill"></i> Pago procesado con Mercado Pago
                </h5>
                <p style="color: #2e7d32; margin: 0;">
                    Tu pago ha sido procesado de forma segura a través de Mercado Pago.
                </p>
            </div>
        `;
    }

    document.getElementById('info-pago-container').innerHTML = html;
}

// Ejecutar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    const metodoPago = '<?php echo $metodoPago; ?>';
    const total = <?php echo $total; ?>;

    if (metodoPago) {
        mostrarInstruccionesPago(metodoPago, total);
    }
});
</script>

<?php include 'footer.php'; ?>

</body>
</html>
