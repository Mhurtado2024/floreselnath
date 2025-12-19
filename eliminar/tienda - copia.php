<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Flores Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: url('img/flores/fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .tienda-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin: 30px auto;
            max-width: 1200px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .producto-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .producto-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .producto-imagen {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .producto-nombre {
            font-size: 1.3rem;
            font-weight: bold;
            color: #4a148c;
            margin-bottom: 10px;
        }

        .producto-descripcion {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 15px;
            min-height: 60px;
        }

        .precio-selector {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .precio-opcion {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            margin: 5px 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .precio-opcion:hover {
            background: #e9ecef;
        }

        .precio-opcion.selected {
            background: #4a148c;
            color: white;
        }

        .precio-opcion input[type="radio"] {
            margin-right: 10px;
        }

        .btn-agregar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-agregar:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .carrito-flotante {
            position: fixed;
            top: 100px;
            right: 30px;
            background: white;
            border-radius: 50%;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            cursor: pointer;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .carrito-flotante:hover {
            transform: scale(1.1);
        }

        .carrito-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .titulo-tienda {
            font-family: 'Dancing Script', cursive;
            font-size: 3rem;
            color: #4a148c;
            text-align: center;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .tienda-container {
                padding: 20px;
            }

            .carrito-flotante {
                right: 15px;
                width: 60px;
                height: 60px;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
</head>
<body class="p-4">
    <?php include "header.php"; ?>

    <!-- Carrito flotante -->
    <div class="carrito-flotante" onclick="window.location.href='carrito.php'">
        <i class="bi bi-cart3" style="font-size: 2rem; color: #4a148c;"></i>
        <span class="carrito-badge" id="carrito-count">0</span>
    </div>

    <div class="tienda-container">
        <h1 class="titulo-tienda">Nuestra Tienda</h1>

        <div class="row" id="productos-container">
            <!-- Los productos se cargarán aquí dinámicamente -->
        </div>
    </div>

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
                                <img src="${producto.imagen}" alt="${producto.nombre}" class="producto-imagen"
                                     onerror="this.src='img/flores/fondo.jpg'">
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
