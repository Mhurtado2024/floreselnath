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
    <title>Carrito de Compras - Flores Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: url('img/flores/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .carrito-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin: 30px auto;
            max-width: 1000px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .titulo-carrito {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            color: #4a148c;
            text-align: center;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .carrito-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .item-imagen {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }

        .item-info {
            flex: 1;
        }

        .item-nombre {
            font-weight: bold;
            color: #4a148c;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .item-detalles {
            color: #666;
            font-size: 0.9rem;
        }

        .cantidad-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cantidad {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid #4a148c;
            background: white;
            color: #4a148c;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-cantidad:hover {
            background: #4a148c;
            color: white;
        }

        .cantidad-numero {
            min-width: 40px;
            text-align: center;
            font-weight: bold;
        }

        .btn-eliminar {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-eliminar:hover {
            transform: scale(1.1);
        }

        .resumen-compra {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
        }

        .resumen-linea {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .resumen-total {
            border-top: 2px solid rgba(255,255,255,0.3);
            padding-top: 15px;
            margin-top: 15px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .btn-finalizar {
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

        .btn-finalizar:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }

        .carrito-vacio {
            text-align: center;
            padding: 60px 20px;
        }

        .carrito-vacio i {
            font-size: 5rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .btn-seguir-comprando {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-seguir-comprando:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .carrito-item {
                flex-direction: column;
                text-align: center;
            }

            .item-precio-cantidad {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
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
            <a href="tienda.php" class="btn btn-seguir-comprando">
                <i class="bi bi-arrow-left"></i> Seguir Comprando
            </a>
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
                    return;
                }

                // Mostrar items del carrito
                let html = '';
                let subtotal = 0;

                for (const [clave, item] of Object.entries(data.carrito)) {
                    const totalItem = item.precio_unitario * item.cantidad_items;
                    subtotal += totalItem;

                    html += `
                        <div class="carrito-item">
                            <img src="${item.imagen}" alt="${item.nombre}" class="item-imagen"
                                 onerror="this.src='img/flores/fondo.jpg'">
                            <div class="item-info">
                                <div class="item-nombre">${item.nombre}</div>
                                <div class="item-detalles">
                                    ${item.cantidad_unidades} unidad${item.cantidad_unidades > 1 ? 'es' : ''} × $${formatearPrecio(item.precio_unitario)}
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="cantidad-control">
                                    <button class="btn-cantidad" onclick="actualizarCantidad('${clave}', ${item.cantidad_items - 1})">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <div class="cantidad-numero">${item.cantidad_items}</div>
                                    <button class="btn-cantidad" onclick="actualizarCantidad('${clave}', ${item.cantidad_items + 1})">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <div style="min-width: 100px; text-align: right; font-weight: bold; font-size: 1.1rem;">
                                    $${formatearPrecio(totalItem)}
                                </div>
                                <button class="btn-eliminar" onclick="eliminarItem('${clave}', '${item.nombre}')">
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

            } catch (error) {
                console.error('Error al cargar carrito:', error);
                alert('Error al cargar el carrito');
            }
        }

        async function actualizarCantidad(clave, nuevaCantidad) {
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
                        cantidad: nuevaCantidad
                    })
                });

                const data = await response.json();

                if (data.success) {
                    cargarCarrito();
                }
            } catch (error) {
                console.error('Error al actualizar cantidad:', error);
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
                }
            } catch (error) {
                console.error('Error al eliminar item:', error);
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

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        // Cargar carrito al cargar la página
        document.addEventListener('DOMContentLoaded', cargarCarrito);
    </script>
</body>
</html>
