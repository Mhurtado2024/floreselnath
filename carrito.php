<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}
require_once 'registrar_visita.php';
registrarVisita('carrito.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link href="css/pages/carrito.css" rel="stylesheet">
</head>
<body class="p-4">
    <?php include "header.php"; ?>

    <div class="carrito-container">
        <h1 class="titulo-carrito">Mi Carrito</h1>

        <div id="carrito-contenido">
            <!-- El contenido del carrito se cargará aquí -->
        </div>

        <div id="resumen-container" style="display: none;">
            <div class="resumen-compra">
                <div class="resumen-linea">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0</span>
                </div>
                <div class="resumen-linea resumen-total">
                    <span>Total:</span>
                    <span id="total">$0</span>
                </div>
                <button class="btn-finalizar" onclick="window.location.href='checkout.php'">
                    <i class="bi bi-credit-card"></i> Finalizar Compra
                </button>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="tienda.php" class="btn btn-seguir-comprando me-2">
                <i class="bi bi-arrow-left"></i> Seguir Comprando
            </a>
            <button class="btn btn-vaciar-carrito" id="btn-vaciar-carrito" onclick="vaciarCarrito()" style="display: none;">
                <i class="bi bi-trash"></i> Vaciar Carrito
            </button>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        async function cargarCarrito() {
            try {
                const response = await fetch('api/carrito.php?accion=obtener');
                const data = await response.json();

                const carritoContenido = document.getElementById('carrito-contenido');
                const resumenContainer = document.getElementById('resumen-container');

                if (!data.carrito || Object.keys(data.carrito).length === 0) {
                    // Carrito vacío
                    carritoContenido.innerHTML = `
                        <div class="carrito-vacio">
                            <i class="bi bi-cart-x"></i>
                            <h3>Tu carrito está vacío</h3>
                            <p class="text-muted">¡Agrega productos para comenzar tu compra!</p>
                        </div>
                    `;
                    resumenContainer.style.display = 'none';
                    document.getElementById('btn-vaciar-carrito').style.display = 'none';
                    return;
                }

                // Mostrar items del carrito
                let html = '';
                let subtotal = 0;

                for (const [clave, item] of Object.entries(data.carrito)) {
                    // Escapar comillas en el nombre para evitar problemas en el onclick
                    const nombreEscapado = item.nombre.replace(/'/g, "\\'");

                    let totalItem, detalles, cantidad, imagen;

                    // Determinar si es producto o taller
                    if (item.tipo === 'taller') {
                        totalItem = item.precio * item.cantidad;
                        subtotal += totalItem;
                        cantidad = item.cantidad;
                        detalles = `Modalidad: ${item.modalidad.charAt(0).toUpperCase() + item.modalidad.slice(1)} × $${formatearPrecio(item.precio)}`;
                        imagen = 'img/talleres/reiki/1000103034.png'; // Imagen por defecto para talleres
                    } else {
                        totalItem = item.precio_unitario * item.cantidad_items;
                        subtotal += totalItem;
                        cantidad = item.cantidad_items;
                        detalles = `${item.cantidad_unidades} unidad${item.cantidad_unidades > 1 ? 'es' : ''} × $${formatearPrecio(item.precio_unitario)}`;
                        imagen = item.imagen;
                    }

                    // Generar indicador de color si existe
                    let indicadorColor = '';
                    if (item.color_id && item.color_nombre) {
                        indicadorColor = `
                            <div class="item-color">
                                <div class="color-badge" style="background-color: ${item.color_hex};" title="${item.color_nombre}"></div>
                                <span>Color: ${item.color_nombre}</span>
                            </div>
                        `;
                    }

                    html += `
                        <div class="carrito-item">
                            <img src="${imagen}" alt="${item.nombre}" class="item-imagen"
                                 onerror="this.src='img/flores/fondo.jpg'">
                            <div class="item-info">
                                <div class="item-nombre">${item.nombre}</div>
                                <div class="item-detalles">
                                    ${detalles}
                                </div>
                                ${indicadorColor}
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="cantidad-control">
                                    <button class="btn-cantidad" onclick="actualizarCantidad('${clave}', ${cantidad - 1}, '${item.tipo || 'producto'}')">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <div class="cantidad-numero">${cantidad}</div>
                                    <button class="btn-cantidad" onclick="actualizarCantidad('${clave}', ${cantidad + 1}, '${item.tipo || 'producto'}')">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <div style="min-width: 100px; text-align: right; font-weight: bold; font-size: 1.1rem;">
                                    $${formatearPrecio(totalItem)}
                                </div>
                                <button class="btn-eliminar" onclick="eliminarItem('${clave}', '${nombreEscapado}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }

                carritoContenido.innerHTML = html;

                // Mostrar resumen
                document.getElementById('subtotal').textContent = '$' + formatearPrecio(subtotal);
                document.getElementById('total').textContent = '$' + formatearPrecio(subtotal);
                resumenContainer.style.display = 'block';

                // Mostrar botón de vaciar carrito
                document.getElementById('btn-vaciar-carrito').style.display = 'inline-block';

            } catch (error) {
                console.error('Error al cargar carrito:', error);
                alert('Error al cargar el carrito');
            }
        }

        async function actualizarCantidad(clave, nuevaCantidad, tipo) {
            if (nuevaCantidad < 0) return;

            try {
                const response = await fetch('api/carrito.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        accion: 'actualizar',
                        clave: clave,
                        cantidad: nuevaCantidad,
                        tipo: tipo
                    })
                });

                const data = await response.json();

                if (data.success) {
                    cargarCarrito();
                } else {
                    // Mostrar mensaje de error de stock
                    alert(data.message || 'No se pudo actualizar la cantidad');
                    cargarCarrito(); // Recargar para mostrar la cantidad correcta
                }
            } catch (error) {
                console.error('Error al actualizar cantidad:', error);
                alert('Error al actualizar la cantidad');
            }
        }

        async function eliminarItem(clave, nombre) {
            if (!confirm(`¿Deseas eliminar "${nombre}" del carrito?`)) {
                return;
            }

            try {
                const response = await fetch('api/carrito.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        accion: 'eliminar',
                        clave: clave
                    })
                });

                const data = await response.json();

                if (data.success) {
                    cargarCarrito();
                    mostrarNotificacion('Producto eliminado del carrito');
                } else {
                    alert('Error al eliminar: ' + (data.message || 'Error desconocido'));
                }
            } catch (error) {
                console.error('Error al eliminar item:', error);
                alert('Error al eliminar el producto');
            }
        }

        function mostrarNotificacion(mensaje) {
            const notificacion = document.createElement('div');
            notificacion.className = 'alert alert-info';
            notificacion.style.cssText = 'position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; box-shadow: 0 5px 15px rgba(0,0,0,0.3);';
            notificacion.innerHTML = `<i class="bi bi-info-circle"></i> ${mensaje}`;
            document.body.appendChild(notificacion);

            setTimeout(() => {
                notificacion.remove();
            }, 3000);
        }

        async function vaciarCarrito() {
            if (!confirm('¿Estás seguro que deseas vaciar todo el carrito?')) {
                return;
            }

            try {
                const response = await fetch('api/carrito.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        accion: 'vaciar'
                    })
                });

                const data = await response.json();

                if (data.success) {
                    cargarCarrito();
                    mostrarNotificacion('Carrito vaciado exitosamente');
                    // Ocultar el botón de vaciar carrito
                    document.getElementById('btn-vaciar-carrito').style.display = 'none';
                } else {
                    alert('Error al vaciar el carrito: ' + (data.message || 'Error desconocido'));
                }
            } catch (error) {
                console.error('Error al vaciar carrito:', error);
                alert('Error al vaciar el carrito');
            }
        }

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        // Cargar carrito al cargar la página
        document.addEventListener('DOMContentLoaded', cargarCarrito);
    </script>
</body>
</html>
