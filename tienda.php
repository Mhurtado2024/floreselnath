<?php
// Iniciar sesión al principio del archivo para evitar warnings
if (session_status() === PHP_SESSION_NONE) {
    require_once 'config/session.php';
}
require_once 'registrar_visita.php';
registrarVisita('productos.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/global/header.css">
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/pages/tienda.css" rel="stylesheet">
</head>
<body>
    <?php include "header.php"; ?>

    <!-- Carrito flotante -->
    <div class="carrito-flotante" onclick="window.location.href='carrito.php'">
        <i class="bi bi-cart3 carrito-icono"></i>
        <span class="carrito-badge" id="carrito-count">0</span>
    </div>

    <main class="container mt-5 text-center">
        <h1 class="page-title" style="text-align: center !important;">TIENDA</h1>
        <p class="page-subtitle">Descubre nuestros productos de Flores de Bach</p>

        <!-- Banner de Envíos -->
        <div class="alert alert-info mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2"><i class="bi bi-truck"></i> Envíos a Todo Chile</h5>
                    <p class="mb-0">Realizamos envíos a todas las regiones del país. Tiempo de entrega: 2-7 días hábiles según destino.</p>
                </div>
                <div class="col-md-4 text-end">
                    <i class="bi bi-geo-alt-fill shipping-icon"></i>
                </div>
            </div>
        </div>

        <div class="row" id="productos-container">
            <!-- Los productos se cargarán aquí dinámicamente -->
        </div>
    </main>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cargar productos desde la base de datos
        async function cargarProductos() {
            try {
                const response = await fetch('api/productos.php');
                const productos = await response.json();

                const container = document.getElementById('productos-container');
                container.innerHTML = '';

                productos.forEach(producto => {
                    const productoHTML = `
                        <div class="col-md-6 col-lg-6">
                            <div class="producto-card">
                                <div class="imagen-marco">
                                    <img src="${producto.imagen}" alt="${producto.nombre}" class="producto-imagen"
                                         onerror="this.src='img/flores/fondo.jpg'">
                                </div>
                                <h3 class="producto-nombre">${producto.nombre}</h3>
                                <p class="producto-descripcion">${producto.descripcion}</p>

                                <div class="precio-selector">
                                    <div class="precio-opcion" onclick="seleccionarPrecio(this, ${producto.id}, 1, ${producto.precio_1})">
                                        <label style="cursor: pointer; width: 100%;">
                                            <input type="radio" name="precio_${producto.id}" value="1">
                                            ${producto.cantidad_1} unidad${producto.cantidad_1 > 1 ? 'es' : ''}
                                        </label>
                                        <strong>$${formatearPrecio(producto.precio_1)}</strong>
                                    </div>
                                    <div class="precio-opcion" onclick="seleccionarPrecio(this, ${producto.id}, 2, ${producto.precio_2})">
                                        <label style="cursor: pointer; width: 100%;">
                                            <input type="radio" name="precio_${producto.id}" value="2">
                                            ${producto.cantidad_2} unidades
                                        </label>
                                        <strong>$${formatearPrecio(producto.precio_2)}</strong>
                                    </div>
                                    <div class="precio-opcion" onclick="seleccionarPrecio(this, ${producto.id}, 3, ${producto.precio_3})">
                                        <label style="cursor: pointer; width: 100%;">
                                            <input type="radio" name="precio_${producto.id}" value="3">
                                            ${producto.cantidad_3} unidades
                                        </label>
                                        <strong>$${formatearPrecio(producto.precio_3)}</strong>
                                    </div>
                                </div>

                                <button class="btn-agregar" onclick="agregarAlCarrito(${producto.id}, '${producto.nombre}')">
                                    <i class="bi bi-cart-plus"></i> Agregar al Carrito
                                </button>
                            </div>
                        </div>
                    `;
                    container.innerHTML += productoHTML;
                });

                // Seleccionar la primera opción de cada producto por defecto
                productos.forEach(producto => {
                    const primerOpcion = document.querySelector(`input[name="precio_${producto.id}"]`);
                    if (primerOpcion) {
                        primerOpcion.checked = true;
                        primerOpcion.closest('.precio-opcion').classList.add('selected');
                    }
                });

            } catch (error) {
                console.error('Error al cargar productos:', error);
                document.getElementById('productos-container').innerHTML =
                    '<div class="col-12 text-center"><p class="text-danger">Error al cargar productos. Por favor, intenta más tarde.</p></div>';
            }
        }

        function seleccionarPrecio(elemento, productoId, opcion, precio) {
            // Remover selección de todas las opciones del producto
            const opciones = document.querySelectorAll(`input[name="precio_${productoId}"]`);
            opciones.forEach(opt => {
                opt.closest('.precio-opcion').classList.remove('selected');
            });

            // Marcar la opción seleccionada
            elemento.classList.add('selected');
            const radio = elemento.querySelector('input[type="radio"]');
            radio.checked = true;
        }

        function agregarAlCarrito(productoId, nombreProducto) {
            // Obtener la opción de precio seleccionada
            const radioSeleccionado = document.querySelector(`input[name="precio_${productoId}"]:checked`);

            if (!radioSeleccionado) {
                alert('Por favor, selecciona una cantidad');
                return;
            }

            const opcion = radioSeleccionado.value;

            // Enviar al carrito
            fetch('api/carrito.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    accion: 'agregar',
                    producto_id: productoId,
                    opcion: opcion
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    actualizarContadorCarrito();
                    mostrarNotificacion(`${nombreProducto} agregado al carrito`);
                } else {
                    alert('Error al agregar al carrito: ' + (data.message || 'Error desconocido'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al agregar al carrito');
            });
        }

        function actualizarContadorCarrito() {
            fetch('api/carrito.php?accion=contar')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('carrito-count').textContent = data.cantidad || 0;
                })
                .catch(error => console.error('Error al actualizar contador:', error));
        }

        function mostrarNotificacion(mensaje) {
            // Crear elemento de notificación
            const notificacion = document.createElement('div');
            notificacion.className = 'alert alert-success';
            notificacion.style.cssText = 'position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; box-shadow: 0 5px 15px rgba(0,0,0,0.3);';
            notificacion.innerHTML = `<i class="bi bi-check-circle"></i> ${mensaje}`;
            document.body.appendChild(notificacion);

            // Remover después de 3 segundos
            setTimeout(() => {
                notificacion.remove();
            }, 3000);
        }

        function formatearPrecio(precio) {
            return new Intl.NumberFormat('es-CL').format(precio);
        }

        // Cargar productos al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            cargarProductos();
            actualizarContadorCarrito();
        });
    </script>
</body>
</html>
