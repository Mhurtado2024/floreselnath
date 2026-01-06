<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}

// Registrar visita
require_once 'registrar_visita.php';
registrarVisita('checkout.php');

// Cargar configuración de Google Maps
require_once 'config/maps_config.php';
$googleMapsApiKey = getGoogleMapsApiKey();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link href="css/pages/checkout.css" rel="stylesheet">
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
                            <strong>Envío a Domicilio - Todo Chile</strong>
                            <div class="text-muted mt-2">
                                <small><i class="bi bi-geo-alt"></i> Realizamos envíos a todas las regiones de Chile</small>
                            </div>
                        </label>
                    </div>

                    <!-- Campos de envío a domicilio -->
                    <div id="campos-envio" class="campos-envio">
                        <!-- Información de Envíos -->
                        <div class="alert alert-info mb-3" style="border-left: 4px solid #0d6efd;">
                            <h6 class="alert-heading"><i class="bi bi-truck"></i> Información de Envíos</h6>
                            <p class="mb-2"><strong>Cobertura:</strong> Realizamos envíos a todo Chile</p>
                            <p class="mb-2"><strong>Tiempo de entrega:</strong></p>
                            <ul class="mb-2" style="padding-left: 20px;">
                                <li>Región Metropolitana: 2-3 días hábiles</li>
                                <li>Regiones cercanas (V, VI, VIII): 3-5 días hábiles</li>
                                <li>Regiones extremas (I, II, XI, XII): 5-7 días hábiles</li>
                            </ul>
                            <p class="mb-0"><strong>Costo de envío:</strong> Se calcula según destino y se mostrará antes de finalizar tu compra</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Región *</label>
                            <select class="form-select" id="region" onchange="cargarComunas()">
                                <option value="">Selecciona tu región</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Comuna *</label>
                            <select class="form-select" id="comuna" disabled>
                                <option value="">Primero selecciona una región</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Dirección Completa *
                                <i class="bi bi-info-circle text-muted" title="Comienza a escribir y selecciona de las sugerencias"></i>
                            </label>
                            <div class="direccion-input-container">
                                <input type="text" class="form-control" id="direccion" placeholder="Comienza a escribir tu dirección...">
                                <i class="bi bi-check-circle-fill direccion-validada-icon" id="direccion-validada-icon" style="display: none;"></i>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-lightbulb"></i> Escribe tu dirección y selecciona de las sugerencias automáticas. Puedo agregar depto, casa, etc. después.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Código Postal</label>
                            <input type="text" class="form-control" id="codigo_postal" placeholder="Opcional">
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

                    <!-- Sección de cupón de descuento -->
                    <div class="cupon-section" style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <i class="bi bi-gift" style="font-size: 1.2rem; color: #667eea;"></i>
                            <strong style="color: #667eea;">¿Tienes un cupón de descuento?</strong>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <input type="text"
                                   id="codigo-cupon"
                                   class="form-control"
                                   placeholder="Ingresa tu código"
                                   style="text-transform: uppercase;"
                                   maxlength="30">
                            <button class="btn btn-primary"
                                    onclick="aplicarCupon()"
                                    id="btn-aplicar-cupon"
                                    style="white-space: nowrap;">
                                Aplicar
                            </button>
                        </div>
                        <div id="cupon-mensaje" style="margin-top: 10px; font-size: 0.9rem;"></div>
                    </div>

                    <div class="resumen-item" id="descuento-item" style="display: none; color: #28a745;">
                        <span><i class="bi bi-gift-fill"></i> Descuento (<span id="descuento-porcentaje">0</span>%):</span>
                        <strong id="resumen-descuento">-$0</strong>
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
        let cuponAplicado = null;
        let descuentoPorcentaje = 0;
        let montoDescuento = 0;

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
                    let totalItem, detalles;

                    // Determinar si es producto o taller
                    if (item.tipo === 'taller') {
                        totalItem = item.precio * item.cantidad;
                        subtotal += totalItem;
                        detalles = `${item.modalidad.charAt(0).toUpperCase() + item.modalidad.slice(1)} × ${item.cantidad}`;
                    } else {
                        totalItem = item.precio_unitario * item.cantidad_items;
                        subtotal += totalItem;
                        detalles = `${item.cantidad_unidades} × ${item.cantidad_items}`;
                    }

                    itemsHTML += `
                        <div class="resumen-item">
                            <div>
                                <div style="font-weight: 500;">${item.nombre}</div>
                                <small style="opacity: 0.8;">${detalles}</small>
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

        async function aplicarCupon() {
            const codigoCupon = document.getElementById('codigo-cupon').value.trim().toUpperCase();
            const btnAplicar = document.getElementById('btn-aplicar-cupon');
            const mensajeDiv = document.getElementById('cupon-mensaje');

            if (!codigoCupon) {
                mensajeDiv.innerHTML = '<span style="color: #dc3545;"><i class="bi bi-exclamation-circle"></i> Ingresa un código de cupón</span>';
                return;
            }

            // Deshabilitar botón mientras se valida
            btnAplicar.disabled = true;
            btnAplicar.textContent = 'Validando...';
            mensajeDiv.innerHTML = '<span style="color: #666;"><i class="bi bi-hourglass-split"></i> Validando cupón...</span>';

            try {
                const response = await fetch('api/validar_cupon.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ codigo: codigoCupon })
                });

                const data = await response.json();

                if (data.success) {
                    // Cupón válido
                    cuponAplicado = {
                        codigo: data.codigo,
                        cupon_id: data.cupon_id,
                        descuento: data.descuento
                    };
                    descuentoPorcentaje = data.descuento;

                    mensajeDiv.innerHTML = `<span style="color: #28a745;"><i class="bi bi-check-circle-fill"></i> Cupón aplicado: <strong>${data.descuento}% de descuento</strong></span>`;

                    // Deshabilitar campo y cambiar botón a "Quitar"
                    document.getElementById('codigo-cupon').disabled = true;
                    btnAplicar.textContent = 'Quitar';
                    btnAplicar.onclick = quitarCupon;
                    btnAplicar.classList.remove('btn-primary');
                    btnAplicar.classList.add('btn-danger');

                    actualizarTotales();
                } else {
                    // Cupón inválido
                    mensajeDiv.innerHTML = `<span style="color: #dc3545;"><i class="bi bi-exclamation-triangle"></i> ${data.error}</span>`;
                    btnAplicar.disabled = false;
                    btnAplicar.textContent = 'Aplicar';
                }

            } catch (error) {
                console.error('Error al validar cupón:', error);
                mensajeDiv.innerHTML = '<span style="color: #dc3545;"><i class="bi bi-exclamation-triangle"></i> Error al validar el cupón</span>';
                btnAplicar.disabled = false;
                btnAplicar.textContent = 'Aplicar';
            }
        }

        function quitarCupon() {
            cuponAplicado = null;
            descuentoPorcentaje = 0;
            montoDescuento = 0;

            document.getElementById('codigo-cupon').value = '';
            document.getElementById('codigo-cupon').disabled = false;
            document.getElementById('cupon-mensaje').innerHTML = '';

            const btnAplicar = document.getElementById('btn-aplicar-cupon');
            btnAplicar.textContent = 'Aplicar';
            btnAplicar.onclick = aplicarCupon;
            btnAplicar.classList.remove('btn-danger');
            btnAplicar.classList.add('btn-primary');
            btnAplicar.disabled = false;

            actualizarTotales();
        }

        function actualizarTotales() {
            document.getElementById('resumen-subtotal').textContent = '$' + formatearPrecio(subtotal);

            // Mostrar descuento si hay cupón aplicado
            const descuentoItem = document.getElementById('descuento-item');
            if (cuponAplicado && descuentoPorcentaje > 0) {
                montoDescuento = Math.round(subtotal * (descuentoPorcentaje / 100));
                descuentoItem.style.display = 'flex';
                document.getElementById('descuento-porcentaje').textContent = descuentoPorcentaje;
                document.getElementById('resumen-descuento').textContent = '-$' + formatearPrecio(montoDescuento);
            } else {
                descuentoItem.style.display = 'none';
                montoDescuento = 0;
            }

            const costoEnvioItem = document.getElementById('costo-envio-item');
            if (tipoEntrega === 'domicilio' && costoEnvio > 0) {
                costoEnvioItem.style.display = 'flex';
                document.getElementById('resumen-envio').textContent = '$' + formatearPrecio(costoEnvio);
            } else {
                costoEnvioItem.style.display = 'none';
            }

            const total = subtotal - montoDescuento + costoEnvio;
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
                const region = document.getElementById('region').value;
                const comuna = document.getElementById('comuna').value;
                const direccion = document.getElementById('direccion').value.trim();

                if (!region || !comuna || !direccion) {
                    alert('Por favor, completa todos los datos de envío (región, comuna y dirección)');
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
                    region_id: tipoEntrega === 'domicilio' ? document.getElementById('region').value : null,
                    comuna_id: tipoEntrega === 'domicilio' ? document.getElementById('comuna').value : null,
                    direccion: tipoEntrega === 'domicilio' ? document.getElementById('direccion').value : null,
                    codigo_postal: tipoEntrega === 'domicilio' ? document.getElementById('codigo_postal').value : null,
                    notas: document.getElementById('notas').value,
                    costo_envio: costoEnvio,
                    subtotal: subtotal,
                    metodo_pago: metodoPago,
                    cupon: cuponAplicado ? {
                        cupon_id: cuponAplicado.cupon_id,
                        codigo: cuponAplicado.codigo,
                        descuento: descuentoPorcentaje,
                        monto_descuento: montoDescuento
                    } : null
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

        // Cargar regiones desde la base de datos
        async function cargarRegiones() {
            try {
                const response = await fetch('api/regiones.php');
                const data = await response.json();

                if (data.success) {
                    // Guardar las regiones para búsqueda
                    regionesData = data.regiones;

                    const selectRegion = document.getElementById('region');
                    selectRegion.innerHTML = '<option value="">Selecciona tu región</option>';

                    data.regiones.forEach(region => {
                        const option = document.createElement('option');
                        option.value = region.id;
                        option.textContent = region.nombre;
                        selectRegion.appendChild(option);
                    });
                }
            } catch (error) {
                console.error('Error al cargar regiones:', error);
            }
        }

        // Cargar comunas según región seleccionada
        async function cargarComunas() {
            const regionId = document.getElementById('region').value;
            const selectComuna = document.getElementById('comuna');

            if (!regionId) {
                selectComuna.innerHTML = '<option value="">Primero selecciona una región</option>';
                selectComuna.disabled = true;
                return;
            }

            try {
                const response = await fetch(`api/comunas.php?region_id=${regionId}`);
                const data = await response.json();

                if (data.success) {
                    // Guardar las comunas para búsqueda
                    comunasData[regionId] = data.comunas;

                    selectComuna.innerHTML = '<option value="">Selecciona tu comuna</option>';

                    data.comunas.forEach(comuna => {
                        const option = document.createElement('option');
                        option.value = comuna.id;
                        option.textContent = comuna.nombre;
                        selectComuna.appendChild(option);
                    });

                    selectComuna.disabled = false;
                }
            } catch (error) {
                console.error('Error al cargar comunas:', error);
                selectComuna.innerHTML = '<option value="">Error al cargar comunas</option>';
            }
        }

        // Variables globales para Google Maps
        let autocomplete;
        let direccionValidada = false;
        let regionesData = []; // Almacenar todas las regiones
        let comunasData = {}; // Almacenar todas las comunas por región

        // Normalizar nombre para comparación
        function normalizarNombre(nombre) {
            return nombre
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "") // Quitar acentos
                .replace(/región\s+de\s+/g, '') // Quitar "Región de"
                .replace(/región\s+del?\s+/g, '') // Quitar "Región del/de la"
                .replace(/región\s+/g, '') // Quitar "Región"
                .trim();
        }

        // Buscar región por nombre (con coincidencia flexible)
        function buscarRegionPorNombre(nombreRegion) {
            const nombreNormalizado = normalizarNombre(nombreRegion);

            // Primero buscar coincidencia exacta
            let region = regionesData.find(r =>
                normalizarNombre(r.nombre) === nombreNormalizado
            );

            // Si no encuentra, buscar por inclusión
            if (!region) {
                region = regionesData.find(r =>
                    normalizarNombre(r.nombre).includes(nombreNormalizado) ||
                    nombreNormalizado.includes(normalizarNombre(r.nombre))
                );
            }

            return region;
        }

        // Buscar comuna por nombre dentro de una región
        function buscarComunaPorNombre(nombreComuna, regionId) {
            if (!comunasData[regionId]) return null;

            const nombreNormalizado = normalizarNombre(nombreComuna);

            return comunasData[regionId].find(c =>
                normalizarNombre(c.nombre) === nombreNormalizado
            );
        }

        // Auto-seleccionar región y comuna basado en la dirección de Google
        async function autoSeleccionarRegionComuna(nombreRegion, nombreComuna) {
            const selectRegion = document.getElementById('region');
            const selectComuna = document.getElementById('comuna');

            if (!nombreRegion || !nombreComuna) {
                console.log('Falta información de región o comuna');
                return;
            }

            // Buscar la región
            const region = buscarRegionPorNombre(nombreRegion);

            if (region) {
                // Seleccionar la región
                selectRegion.value = region.id;
                console.log('✓ Región auto-seleccionada:', region.nombre);

                // Cargar las comunas de esa región
                await cargarComunas();

                // Esperar un momento para que se carguen las comunas
                setTimeout(() => {
                    // Buscar la comuna
                    const comuna = buscarComunaPorNombre(nombreComuna, region.id);

                    if (comuna) {
                        selectComuna.value = comuna.id;
                        console.log('✓ Comuna auto-seleccionada:', comuna.nombre);

                        // Mostrar mensaje de éxito al usuario
                        mostrarNotificacion('✓ Región y comuna detectadas automáticamente', 'success');
                    } else {
                        console.log('⚠ No se encontró la comuna:', nombreComuna);
                        mostrarNotificacion('⚠ Por favor selecciona tu comuna manualmente', 'warning');
                    }
                }, 500);
            } else {
                console.log('⚠ No se encontró la región:', nombreRegion);
                mostrarNotificacion('⚠ Por favor selecciona tu región manualmente', 'warning');
            }
        }

        // Mostrar notificación temporal
        function mostrarNotificacion(mensaje, tipo = 'info') {
            const colores = {
                'success': '#4caf50',
                'warning': '#ff9800',
                'info': '#2196f3'
            };

            const notif = document.createElement('div');
            notif.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${colores[tipo]};
                color: white;
                padding: 15px 20px;
                border-radius: 10px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.3);
                z-index: 10001;
                animation: slideIn 0.3s ease;
                max-width: 300px;
            `;
            notif.textContent = mensaje;
            document.body.appendChild(notif);

            setTimeout(() => {
                notif.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notif.remove(), 300);
            }, 3000);
        }

        // Inicializar autocompletado de Google Maps
        function inicializarAutocompletado() {
            const input = document.getElementById('direccion');

            // Crear el autocompletado de Google Maps
            autocomplete = new google.maps.places.Autocomplete(input, {
                componentRestrictions: { country: 'cl' }, // Restringir a Chile
                fields: ['address_components', 'formatted_address', 'geometry', 'name'],
                types: ['address'] // Solo direcciones, no negocios
            });

            // Cuando el usuario selecciona una dirección
            autocomplete.addListener('place_changed', async function() {
                const place = autocomplete.getPlace();

                if (!place.geometry) {
                    console.log('No se encontró geometría para esta dirección');
                    direccionValidada = false;
                    document.getElementById('direccion-validada-icon').style.display = 'none';
                    input.classList.remove('direccion-validada');
                    return;
                }

                // Marcar como validada
                direccionValidada = true;
                document.getElementById('direccion-validada-icon').style.display = 'block';
                input.classList.add('direccion-validada');

                // Extraer información de la dirección
                let comuna = '';
                let region = '';

                place.address_components.forEach(component => {
                    if (component.types.includes('locality') || component.types.includes('administrative_area_level_3')) {
                        comuna = component.long_name;
                    }
                    if (component.types.includes('administrative_area_level_1')) {
                        region = component.long_name;
                    }
                });

                console.log('Dirección seleccionada:', {
                    direccion: place.formatted_address,
                    comuna: comuna,
                    region: region
                });

                // Auto-seleccionar región y comuna
                if (region && comuna) {
                    await autoSeleccionarRegionComuna(region, comuna);
                }
            });

            // Limpiar validación si el usuario modifica manualmente
            input.addEventListener('input', function() {
                if (direccionValidada) {
                    direccionValidada = false;
                    document.getElementById('direccion-validada-icon').style.display = 'none';
                    input.classList.remove('direccion-validada');
                }
            });
        }

        // Inicializar al cargar
        document.addEventListener('DOMContentLoaded', () => {
            cargarResumen();
            cargarConfiguracion();
            cargarRegiones(); // Cargar regiones al inicio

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

    <!-- Google Maps Places API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo htmlspecialchars($googleMapsApiKey); ?>&libraries=places&callback=inicializarAutocompletado" async defer></script>
</body>
</html>
