<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado - Flores Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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

        <div class="info-siguiente">
            <h4><i class="bi bi-info-circle-fill"></i> ¿Qué sigue?</h4>
            <ul>
                <li><strong>Confirmación por Email:</strong> Recibirás un correo con los detalles de tu pedido</li>
                <li><strong>Contacto:</strong> Nos pondremos en contacto contigo pronto para coordinar el pago</li>
                <li><strong>Pago:</strong> Una vez confirmado el pago, prepararemos tu pedido</li>
                <li><strong>Entrega:</strong> Te notificaremos cuando esté listo para retiro o envío</li>
            </ul>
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

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        document.addEventListener('DOMContentLoaded', cargarDetallePedido);
    </script>
</body>
</html>
