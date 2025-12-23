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
    <title>Checkout - Flores Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: url('img/flores/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .checkout-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin: 30px auto;
            max-width: 1200px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .titulo-checkout {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            color: #4a148c;
            text-align: center;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .seccion-checkout {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .titulo-seccion {
            color: #4a148c;
            font-weight: bold;
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .opcion-entrega {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .opcion-entrega:hover {
            border-color: #4a148c;
            background: #f8f9fa;
        }

        .opcion-entrega.selected {
            border-color: #4a148c;
            background: #f0e6ff;
        }

        .opcion-entrega input[type="radio"] {
            margin-right: 10px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4a148c;
            box-shadow: 0 0 0 0.2rem rgba(74, 20, 140, 0.25);
        }

        .resumen-pedido {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }

        .resumen-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .resumen-item:last-child {
            border-bottom: none;
        }

        .resumen-total {
            border-top: 2px solid rgba(255,255,255,0.3);
            padding-top: 15px;
            margin-top: 15px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .btn-realizar-pedido {
            background: white;
            color: #4a148c;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .btn-realizar-pedido:hover:not(:disabled) {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }

        .btn-realizar-pedido:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .info-entrega {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }

        .campos-envio {
            display: none;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #e0e0e0;
        }

        .campos-envio.show {
            display: block;
        }

        @media (max-width: 768px) {
            .resumen-pedido {
                position: relative;
                top: 0;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body class="p-4">
    <?php include "header.php"; ?>

    <div class="checkout-container">
        <h1 class="titulo-checkout">Finalizar Compra</h1>

        <div class="row">
            <div class="col-lg-7">
                <!-- Datos del cliente -->
                <div class="seccion-checkout">
                    <h2 class="titulo-seccion">
                        <i class="bi bi-person-circle"></i>
                        Datos de Contacto
                    </h2>
                    <form id="form-checkout">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="telefono" required>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Método de entrega -->
                <div class="seccion-checkout">
                    <h2 class="titulo-seccion">
                        <i class="bi bi-truck"></i>
                        Método de Entrega
                    </h2>

                    <div class="opcion-entrega" onclick="seleccionarEntrega('retiro')">
                        <label style="cursor: pointer; width: 100%;">
                            <input type="radio" name="tipo_entrega" value="retiro" checked>
                            <strong>Retiro en Punto</strong>
                            <div class="text-muted mt-2">
                                <small>Retira tu pedido en nuestro punto de atención</small>
                            </div>
                        </label>
                    </div>

                    <div class="opcion-entrega" onclick="seleccionarEntrega('domicilio')">
                        <label style="cursor: pointer; width: 100%;">
                            <input type="radio" name="tipo_entrega" value="domicilio">
                            <strong>Envío a Domicilio</strong>
                            <div class="text-muted mt-2">
                                <small>Recibe tu pedido en la dirección que indiques</small>
                            </div>
                        </label>
                    </div>

                    <!-- Campos de envío a domicilio -->
                    <div id="campos-envio" class="campos-envio">
                        <div class="mb-3">
                            <label class="form-label">Dirección *</label>
                            <input type="text" class="form-control" id="direccion">
                        </div>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Ciudad *</label>
                                <input type="text" class="form-control" id="ciudad">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Código Postal</label>
                                <input type="text" class="form-control" id="codigo_postal">
                            </div>
                        </div>
                    </div>

                    <div id="info-retiro" class="info-entrega">
                        <strong><i class="bi bi-info-circle"></i> Punto de Retiro:</strong>
                        <p class="mb-0 mt-2" id="direccion-retiro">Cargando información...</p>
                        <p class="mb-0 mt-1"><strong>Horario:</strong> <span id="horario-retiro">Cargando...</span></p>
                    </div>
                </div>

                <!-- Método de pago -->
                <div class="seccion-checkout">
                    <h2 class="titulo-seccion">
                        <i class="bi bi-credit-card"></i>
                        Método de Pago
                    </h2>

                    <div class="opcion-entrega" onclick="seleccionarMetodoPago('mercadopago')">
                        <label style="cursor: pointer; width: 100%;">
                            <input type="radio" name="metodo_pago" value="mercadopago" checked>
                            <strong>Pago con Tarjeta (Mercado Pago)</strong>
                            <div class="text-muted mt-2">
                                <small><i class="bi bi-credit-card-2-front"></i> Débito, Crédito o Transferencia Online</small>
                            </div>
                            <div class="mt-2">
                                <img src="https://http2.mlstatic.com/storage/logos-api-admin/51b446b0-571c-11e8-9a2d-4b2bd7b1bf77-m.svg"
                                     alt="Mercado Pago" style="height: 24px; opacity: 0.8;">
                            </div>
                        </label>
                    </div>

                    <div class="opcion-entrega" onclick="seleccionarMetodoPago('transferencia')">
                        <label style="cursor: pointer; width: 100%;">
                            <input type="radio" name="metodo_pago" value="transferencia">
                            <strong>Transferencia Bancaria</strong>
                            <div class="text-muted mt-2">
                                <small><i class="bi bi-bank"></i> Transferencia manual a cuenta bancaria</small>
                            </div>
                        </label>
                    </div>

                    <!-- Información de transferencia bancaria -->
                    <div id="info-transferencia" class="info-entrega" style="display: none; background: #e7f3ff; border-left-color: #0d6efd;">
                        <strong><i class="bi bi-envelope-check"></i> Instrucciones de Pago:</strong>
                        <div class="mt-3" style="background: white; padding: 15px; border-radius: 8px;">
                            <p class="mb-2">
                                <i class="bi bi-1-circle-fill text-primary"></i>
                                <strong>Confirma tu pedido</strong> completando el formulario
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-2-circle-fill text-primary"></i>
                                <strong>Recibirás un correo electrónico</strong> con los datos bancarios para realizar la transferencia
                            </p>
                            <p class="mb-0">
                                <i class="bi bi-3-circle-fill text-primary"></i>
                                <strong>Envía el comprobante</strong> por WhatsApp al +56 9 4689 4771 indicando tu número de pedido
                            </p>
                        </div>
                        <div class="alert alert-info mt-3 mb-0">
                            <small><i class="bi bi-shield-check"></i> <strong>Seguridad:</strong>
                            Los datos bancarios se enviarán únicamente a tu correo electrónico registrado para mayor seguridad.</small>
                        </div>
                    </div>
                </div>

                <!-- Notas adicionales -->
                <div class="seccion-checkout">
                    <h2 class="titulo-seccion">
                        <i class="bi bi-chat-left-text"></i>
                        Notas Adicionales (Opcional)
                    </h2>
                    <textarea class="form-control" id="notas" rows="4"
                              placeholder="¿Alguna indicación especial para tu pedido?"></textarea>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Resumen del pedido -->
                <div class="resumen-pedido">
                    <h3 style="margin-bottom: 25px;">
                        <i class="bi bi-clipboard-check"></i> Resumen del Pedido
                    </h3>

                    <div id="items-resumen">
                        <!-- Los items se cargarán aquí -->
                    </div>

                    <div class="resumen-item">
                        <span>Subtotal:</span>
                        <strong id="resumen-subtotal">$0</strong>
                    </div>

                    <div class="resumen-item" id="costo-envio-item" style="display: none;">
                        <span>Costo de Envío:</span>
                        <strong id="resumen-envio">$0</strong>
                    </div>

                    <div class="resumen-total">
                        <div style="display: flex; justify-content: space-between;">
                            <span>Total a Pagar:</span>
                            <span id="resumen-total">$0</span>
                        </div>
                    </div>

                    <button class="btn-realizar-pedido" id="btn-realizar-pedido" onclick="realizarPedido()">
                        <i class="bi bi-check-circle"></i> Realizar Pedido
                    </button>

                    <div class="text-center mt-3" style="font-size: 0.9rem; opacity: 0.9;">
                        <i class="bi bi-shield-check"></i> Pago seguro con Mercado Pago
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let subtotal = 0;
        let costoEnvio = 0;
        let tipoEntrega = 'retiro';
        let metodoPago = 'mercadopago';

        async function cargarResumen() {
            try {
                const response = await fetch('api/carrito.php?accion=obtener');
                const data = await response.json();

                if (!data.carrito || Object.keys(data.carrito).length === 0) {
                    alert('Tu carrito está vacío');
                    window.location.href = 'tienda.php';
                    return;
                }

                let itemsHTML = '';
                subtotal = 0;

                for (const [clave, item] of Object.entries(data.carrito)) {
                    const totalItem = item.precio_unitario * item.cantidad_items;
                    subtotal += totalItem;

                    itemsHTML += `
                        <div class="resumen-item">
                            <div>
                                <div style="font-weight: 500;">${item.nombre}</div>
                                <small style="opacity: 0.8;">${item.cantidad_unidades} × ${item.cantidad_items}</small>
                            </div>
                            <strong>$${formatearPrecio(totalItem)}</strong>
                        </div>
                    `;
                }

                document.getElementById('items-resumen').innerHTML = itemsHTML;
                actualizarTotales();

            } catch (error) {
                console.error('Error al cargar resumen:', error);
                alert('Error al cargar el resumen del pedido');
            }
        }

        async function cargarConfiguracion() {
            try {
                const response = await fetch('api/configuracion.php');
                const config = await response.json();

                document.getElementById('direccion-retiro').textContent = config.punto_retiro_direccion || 'Dirección no configurada';
                document.getElementById('horario-retiro').textContent = config.punto_retiro_horario || 'Horario no configurado';

            } catch (error) {
                console.error('Error al cargar configuración:', error);
            }
        }

        function seleccionarEntrega(tipo) {
            // Actualizar radio buttons
            const radios = document.querySelectorAll('input[name="tipo_entrega"]');
            radios.forEach(radio => {
                radio.checked = (radio.value === tipo);
                radio.closest('.opcion-entrega').classList.toggle('selected', radio.checked);
            });

            tipoEntrega = tipo;

            // Mostrar/ocultar campos de envío
            const camposEnvio = document.getElementById('campos-envio');
            const infoRetiro = document.getElementById('info-retiro');

            if (tipo === 'domicilio') {
                camposEnvio.classList.add('show');
                infoRetiro.style.display = 'none';
                // Calcular costo de envío (simplificado - usar costo base)
                calcularCostoEnvio();
            } else {
                camposEnvio.classList.remove('show');
                infoRetiro.style.display = 'block';
                costoEnvio = 0;
                actualizarTotales();
            }
        }

        function seleccionarMetodoPago(metodo) {
            // Actualizar radio buttons
            const radios = document.querySelectorAll('input[name="metodo_pago"]');
            radios.forEach(radio => {
                radio.checked = (radio.value === metodo);
                radio.closest('.opcion-entrega').classList.toggle('selected', radio.checked);
            });

            metodoPago = metodo;

            // Mostrar/ocultar información de transferencia
            const infoTransferencia = document.getElementById('info-transferencia');
            infoTransferencia.style.display = (metodo === 'transferencia') ? 'block' : 'none';

            // Actualizar texto del botón
            const btnTexto = metodo === 'transferencia'
                ? '<i class="bi bi-check-circle"></i> Confirmar Pedido'
                : '<i class="bi bi-credit-card"></i> Proceder al Pago';
            document.getElementById('btn-realizar-pedido').innerHTML = btnTexto;
        }

        async function calcularCostoEnvio() {
            try {
                const response = await fetch('api/calcular_envio.php?subtotal=' + subtotal);
                const data = await response.json();

                costoEnvio = data.costo_envio || 0;
                actualizarTotales();

            } catch (error) {
                console.error('Error al calcular envío:', error);
                costoEnvio = 5000; // Costo por defecto
                actualizarTotales();
            }
        }

        function actualizarTotales() {
            document.getElementById('resumen-subtotal').textContent = '$' + formatearPrecio(subtotal);

            const costoEnvioItem = document.getElementById('costo-envio-item');
            if (tipoEntrega === 'domicilio' && costoEnvio > 0) {
                costoEnvioItem.style.display = 'flex';
                document.getElementById('resumen-envio').textContent = '$' + formatearPrecio(costoEnvio);
            } else {
                costoEnvioItem.style.display = 'none';
            }

            const total = subtotal + costoEnvio;
            document.getElementById('resumen-total').textContent = '$' + formatearPrecio(total);
        }

        async function realizarPedido() {
            // Validar formulario
            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const telefono = document.getElementById('telefono').value.trim();

            if (!nombre || !email || !telefono) {
                alert('Por favor, completa todos los campos obligatorios de contacto');
                return;
            }

            // Validar dirección si es envío a domicilio
            if (tipoEntrega === 'domicilio') {
                const direccion = document.getElementById('direccion').value.trim();
                const ciudad = document.getElementById('ciudad').value.trim();

                if (!direccion || !ciudad) {
                    alert('Por favor, completa los datos de envío');
                    return;
                }
            }

            // Deshabilitar botón
            const btnRealizarPedido = document.getElementById('btn-realizar-pedido');
            btnRealizarPedido.disabled = true;
            btnRealizarPedido.innerHTML = '<i class="bi bi-hourglass-split"></i> Procesando...';

            try {
                const datosFormulario = {
                    nombre: nombre,
                    email: email,
                    telefono: telefono,
                    tipo_entrega: tipoEntrega,
                    direccion: tipoEntrega === 'domicilio' ? document.getElementById('direccion').value : '',
                    ciudad: tipoEntrega === 'domicilio' ? document.getElementById('ciudad').value : '',
                    codigo_postal: tipoEntrega === 'domicilio' ? document.getElementById('codigo_postal').value : '',
                    notas: document.getElementById('notas').value,
                    costo_envio: costoEnvio,
                    subtotal: subtotal,
                    metodo_pago: metodoPago
                };

                const response = await fetch('api/procesar_pedido.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(datosFormulario)
                });

                const data = await response.json();

                if (data.success) {
                    // Si es Mercado Pago, redirigir a la página de pago
                    if (metodoPago === 'mercadopago' && data.payment_url) {
                        window.location.href = data.payment_url;
                    } else {
                        // Si es transferencia, ir a confirmación
                        window.location.href = 'confirmacion.php?pedido=' + data.numero_pedido;
                    }
                } else {
                    alert('Error al procesar el pedido: ' + (data.message || 'Error desconocido'));
                    btnRealizarPedido.disabled = false;
                    const btnTexto = metodoPago === 'transferencia'
                        ? '<i class="bi bi-check-circle"></i> Confirmar Pedido'
                        : '<i class="bi bi-credit-card"></i> Proceder al Pago';
                    btnRealizarPedido.innerHTML = btnTexto;
                }

            } catch (error) {
                console.error('Error al realizar pedido:', error);
                alert('Error al procesar el pedido. Por favor, intenta nuevamente.');
                btnRealizarPedido.disabled = false;
                const btnTexto = metodoPago === 'transferencia'
                    ? '<i class="bi bi-check-circle"></i> Confirmar Pedido'
                    : '<i class="bi bi-credit-card"></i> Proceder al Pago';
                btnRealizarPedido.innerHTML = btnTexto;
            }
        }

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        // Inicializar al cargar
        document.addEventListener('DOMContentLoaded', () => {
            cargarResumen();
            cargarConfiguracion();

            // Marcar primera opción de entrega como seleccionada
            const primeraOpcionEntrega = document.querySelector('input[name="tipo_entrega"]:checked');
            if (primeraOpcionEntrega) {
                primeraOpcionEntrega.closest('.opcion-entrega').classList.add('selected');
            }

            // Marcar primera opción de pago como seleccionada
            const primeraOpcionPago = document.querySelector('input[name="metodo_pago"]:checked');
            if (primeraOpcionPago) {
                primeraOpcionPago.closest('.opcion-entrega').classList.add('selected');
            }
        });
    </script>
</body>
</html>
