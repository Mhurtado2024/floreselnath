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
    <title>Pedido Confirmado - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <style>
        body {
            background: url('img/flores/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .confirmacion-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 60px 40px;
            margin: 50px auto;
            max-width: 700px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
        }

        .icono-exito {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        .icono-exito i {
            font-size: 4rem;
            color: white;
        }

        .titulo-confirmacion {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            color: #4a148c;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .numero-pedido {
            background: #f0e6ff;
            border: 2px dashed #4a148c;
            border-radius: 15px;
            padding: 20px;
            margin: 30px 0;
        }

        .numero-pedido h3 {
            color: #4a148c;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .numero-pedido .numero {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 2px;
        }

        .info-siguiente {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: left;
        }

        .info-siguiente h4 {
            color: #1976d2;
            margin-bottom: 15px;
        }

        .info-siguiente ul {
            margin-bottom: 0;
        }

        .info-siguiente li {
            margin-bottom: 10px;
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

        .detalle-pedido {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: left;
        }

        .detalle-pedido h4 {
            color: #4a148c;
            margin-bottom: 20px;
            text-align: center;
        }

        .item-detalle {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .item-detalle:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.2rem;
            color: #4a148c;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body class="p-4">
    <?php include "header.php"; ?>

    <div class="confirmacion-container">
        <div class="icono-exito">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <h1 class="titulo-confirmacion">¡Pedido Confirmado!</h1>
        <p class="lead text-muted">Tu pedido ha sido recibido exitosamente</p>

        <div class="numero-pedido">
            <h3><i class="bi bi-receipt"></i> Número de Pedido</h3>
            <div class="numero" id="numero-pedido">Cargando...</div>
        </div>

        <div id="detalle-container">
            <!-- Los detalles se cargarán aquí -->
        </div>

        <div id="info-siguiente-container">
            <!-- Instrucciones se cargarán aquí según método de pago -->
        </div>

        <div class="text-muted">
            <i class="bi bi-envelope"></i> Si tienes alguna pregunta, contáctanos por email o teléfono
        </div>

        <a href="index.php" class="btn-inicio">
            <i class="bi bi-house-door"></i> Volver al Inicio
        </a>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        async function cargarDetallePedido() {
            const urlParams = new URLSearchParams(window.location.search);
            const numeroPedido = urlParams.get('pedido');

            if (!numeroPedido) {
                window.location.href = 'tienda.php';
                return;
            }

            document.getElementById('numero-pedido').textContent = numeroPedido;

            try {
                const response = await fetch('api/obtener_pedido.php?numero=' + numeroPedido);
                const data = await response.json();

                if (data.success && data.pedido) {
                    const pedido = data.pedido;

                    // Mostrar instrucciones según método de pago
                    mostrarInstruccionesPago(pedido.metodo_pago, pedido.total);

                    let detalleHTML = `
                        <div class="detalle-pedido">
                            <h4>Resumen del Pedido</h4>
                    `;

                    // Mostrar items
                    if (data.items && data.items.length > 0) {
                        data.items.forEach(item => {
                            detalleHTML += `
                                <div class="item-detalle">
                                    <span>${item.nombre_producto} × ${item.cantidad}</span>
                                    <span>$${formatearPrecio(item.subtotal)}</span>
                                </div>
                            `;
                        });
                    }

                    // Subtotal
                    detalleHTML += `
                        <div class="item-detalle">
                            <span>Subtotal:</span>
                            <span>$${formatearPrecio(pedido.subtotal)}</span>
                        </div>
                    `;

                    // Costo de envío
                    if (parseFloat(pedido.costo_envio) > 0) {
                        detalleHTML += `
                            <div class="item-detalle">
                                <span>Envío:</span>
                                <span>$${formatearPrecio(pedido.costo_envio)}</span>
                            </div>
                        `;
                    }

                    // Total
                    detalleHTML += `
                        <div class="item-detalle">
                            <span>Total:</span>
                            <span>$${formatearPrecio(pedido.total)}</span>
                        </div>
                    `;

                    detalleHTML += `</div>`;

                    document.getElementById('detalle-container').innerHTML = detalleHTML;
                }

            } catch (error) {
                console.error('Error al cargar detalle:', error);
            }
        }

        function mostrarInstruccionesPago(metodoPago, total) {
            const urlParams = new URLSearchParams(window.location.search);
            const numeroPedido = urlParams.get('pedido');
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
                                <span style="font-size: 1.5rem; color: #4a148c; font-weight: bold;">$${formatearPrecio(total)}</span>
                            </div>
                        </div>
                        <div style="background: #fff; border: 2px solid #ffc107; padding: 15px; border-radius: 8px; margin-top: 20px;">
                            <strong style="color: #856404;"><i class="bi bi-exclamation-triangle"></i> Importante:</strong>
                            <ul style="margin-bottom: 0; margin-top: 10px;">
                                <li>Después de realizar la transferencia, envía el comprobante por WhatsApp al <strong>+56 9 4689 4771</strong></li>
                                <li>Indica tu nombre y número de pedido: <strong>${numeroPedido}</strong></li>
                                <li>Tu pedido será procesado una vez confirmado el pago</li>
                            </ul>
                        </div>
                    </div>
                `;
            } else {
                html = `
                    <div class="info-siguiente">
                        <h4><i class="bi bi-check-circle-fill"></i> Pago Procesado</h4>
                        <ul>
                            <li><strong>Confirmación por Email:</strong> Recibirás un correo con los detalles de tu pedido</li>
                            <li><strong>Pago:</strong> Tu pago fue procesado exitosamente con Mercado Pago</li>
                            <li><strong>Preparación:</strong> Prepararemos tu pedido a la brevedad</li>
                            <li><strong>Entrega:</strong> Te notificaremos cuando esté listo para retiro o envío</li>
                        </ul>
                    </div>
                `;
            }

            document.getElementById('info-siguiente-container').innerHTML = html;
        }

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        document.addEventListener('DOMContentLoaded', cargarDetallePedido);
    </script>
</body>
</html>
