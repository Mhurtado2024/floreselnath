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

    <main class="container mt-5">
        <div class="text-center">
            <h1 class="page-title">TIENDA</h1>
            <p class="page-subtitle">Descubre nuestros productos</p>
        </div>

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

        <!-- Filtros por Tipo de Producto -->
        <div class="mb-4">
            <div class="d-flex justify-content-center flex-wrap gap-2" id="filtros-container">
                <button class="btn btn-filter active" data-tipo="todos" onclick="filtrarPorTipo('todos')">
                    <i class="bi bi-grid-fill"></i> Todos
                </button>
                <!-- Los filtros se cargarán dinámicamente aquí -->
            </div>
        </div>

        <!-- Contenedor de Productos -->
        <div id="productos-por-tipo">
            <!-- Los productos agrupados por tipo se cargarán aquí -->
        </div>
    </main>

    <!-- Modal para mostrar imagen en tamaño original -->
    <div class="modal fade" id="imagenModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagenModalLabel">Imagen del Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="imagenModalImg" src="" alt="" class="img-fluid" style="max-height: 80vh;">
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let todosLosProductos = [];
        let tipoActual = 'todos';

        // Cargar productos desde la base de datos
        async function cargarProductos() {
            try {
                const response = await fetch('api/productos.php');
                const productos = await response.json();
                todosLosProductos = productos;

                // Generar filtros dinámicos
                generarFiltrosDinamicos(productos);

                // Por defecto mostrar todos sin agrupar
                mostrarProductos(productos, false);

            } catch (error) {
                console.error('Error al cargar productos:', error);
                document.getElementById('productos-por-tipo').innerHTML =
                    '<div class="col-12 text-center"><p class="text-danger">Error al cargar productos. Por favor, intenta más tarde.</p></div>';
            }
        }

        function generarFiltrosDinamicos(productos) {
            // Obtener categorías únicas
            const categorias = [...new Set(productos.map(p => p.categoria).filter(c => c))];

            // Ordenar alfabéticamente
            categorias.sort();

            const filtrosContainer = document.getElementById('filtros-container');

            // Generar botones para cada categoría
            categorias.forEach(categoria => {
                const button = document.createElement('button');
                button.className = 'btn btn-filter';
                button.setAttribute('data-tipo', categoria);
                button.onclick = () => filtrarPorTipo(categoria);
                button.innerHTML = `<i class="bi bi-${obtenerIconoTipo(categoria)}"></i> ${categoria}`;
                filtrosContainer.appendChild(button);
            });
        }

        function mostrarProductos(productos, mostrarAgrupado = true) {
            const container = document.getElementById('productos-por-tipo');
            container.innerHTML = '';

            if (!mostrarAgrupado) {
                // Vista simple sin agrupar (para "Todos")
                const productosHTML = `
                    <div class="row g-4">
                        ${productos.map(producto => generarHTMLProducto(producto)).join('')}
                    </div>
                `;
                container.innerHTML = productosHTML;
            } else {
                // Agrupar productos por tipo
                const productosPorTipo = {};
                productos.forEach(producto => {
                    const tipo = producto.categoria || 'Otros';
                    if (!productosPorTipo[tipo]) {
                        productosPorTipo[tipo] = [];
                    }
                    productosPorTipo[tipo].push(producto);
                });

                // Mostrar cada grupo de productos
                Object.keys(productosPorTipo).sort().forEach(tipo => {
                    const productosDelTipo = productosPorTipo[tipo];

                    const seccionHTML = `
                        <div class="tipo-seccion mb-5" data-tipo="${tipo}">
                            <h2 class="tipo-titulo">
                                <i class="bi bi-${obtenerIconoTipo(tipo)}"></i> ${tipo}
                                <span class="badge bg-secondary ms-2">${productosDelTipo.length} producto${productosDelTipo.length !== 1 ? 's' : ''}</span>
                            </h2>
                            <div class="row g-4" id="productos-${tipo.replace(/\s+/g, '-')}">
                                ${productosDelTipo.map(producto => generarHTMLProducto(producto)).join('')}
                            </div>
                        </div>
                    `;
                    container.innerHTML += seccionHTML;
                });
            }

            // Seleccionar la primera opción de cada producto por defecto
            productos.forEach(producto => {
                const primerOpcion = document.querySelector(`input[name="precio_${producto.id}"]`);
                if (primerOpcion) {
                    primerOpcion.checked = true;
                    primerOpcion.closest('.precio-opcion').classList.add('selected');
                }
            });
        }

        function generarHTMLProducto(producto) {
            const stock = parseInt(producto.stock) || 0;
            const stockBajo = stock > 0 && stock <= 10;
            const sinStock = stock <= 0;

            let stockBadgeClass = 'bg-success';
            let stockTexto = `En stock: ${stock} unidades`;

            if (sinStock) {
                stockBadgeClass = 'bg-danger';
                stockTexto = 'Sin stock';
            } else if (stockBajo) {
                stockBadgeClass = 'bg-warning text-dark';
                stockTexto = `Stock bajo: ${stock} unidades`;
            }

            return `
                <div class="col-md-6 col-lg-4">
                    <div class="producto-card ${sinStock ? 'producto-sin-stock' : ''}">
                        <div class="imagen-marco" style="cursor: pointer;" onclick="mostrarImagenCompleta('${producto.imagen}', '${producto.nombre}')">
                            <img src="${producto.imagen}" alt="${producto.nombre}" class="producto-imagen"
                                 onerror="this.src='img/flores/fondo.jpg'">
                            ${sinStock ? '<div class="overlay-sin-stock"><span>Agotado</span></div>' : ''}
                        </div>
                        <h3 class="producto-nombre">${producto.nombre}</h3>
                        <p class="producto-descripcion">${producto.descripcion}</p>

                        <!-- Indicador de Stock -->
                        <div class="mb-3">
                            <span class="badge ${stockBadgeClass}">
                                <i class="bi bi-box-seam"></i> ${stockTexto}
                            </span>
                        </div>

                        <div class="precio-selector">
                            <div class="precio-opcion" onclick="seleccionarPrecio(this, ${producto.id}, 1, ${producto.precio_1}, ${producto.cantidad_1}, ${stock})">
                                <label style="cursor: pointer; width: 100%;">
                                    <input type="radio" name="precio_${producto.id}" value="1" data-cantidad="${producto.cantidad_1}">
                                    ${producto.cantidad_1} unidad${producto.cantidad_1 > 1 ? 'es' : ''}
                                </label>
                                <strong>$${formatearPrecio(producto.precio_1)}</strong>
                            </div>
                            <div class="precio-opcion" onclick="seleccionarPrecio(this, ${producto.id}, 2, ${producto.precio_2}, ${producto.cantidad_2}, ${stock})">
                                <label style="cursor: pointer; width: 100%;">
                                    <input type="radio" name="precio_${producto.id}" value="2" data-cantidad="${producto.cantidad_2}">
                                    ${producto.cantidad_2} unidades
                                </label>
                                <strong>$${formatearPrecio(producto.precio_2)}</strong>
                            </div>
                            <div class="precio-opcion" onclick="seleccionarPrecio(this, ${producto.id}, 3, ${producto.precio_3}, ${producto.cantidad_3}, ${stock})">
                                <label style="cursor: pointer; width: 100%;">
                                    <input type="radio" name="precio_${producto.id}" value="3" data-cantidad="${producto.cantidad_3}">
                                    ${producto.cantidad_3} unidades
                                </label>
                                <strong>$${formatearPrecio(producto.precio_3)}</strong>
                            </div>
                        </div>

                        <button class="btn-agregar" onclick="agregarAlCarrito(${producto.id}, '${producto.nombre}', ${stock})"
                                ${sinStock ? 'disabled' : ''}>
                            <i class="bi bi-cart-plus"></i> ${sinStock ? 'Sin Stock' : 'Agregar al Carrito'}
                        </button>
                    </div>
                </div>
            `;
        }

        function obtenerIconoTipo(tipo) {
            const iconos = {
                'Flores de Bach': 'flower2',
                'Cremas': 'droplet-half',
                'Inciensos': 'fire',
                'Humidificador': 'moisture',
                'Aceite': 'droplet-fill',
                'Aceites': 'droplet-fill',
                'Palo Santo': 'tree',
                'Palo Santo original': 'tree',
                'Jabón': 'box2-heart',
                'Jabones': 'box2-heart',
                'Agua Florida': 'droplet',
                'Velas': 'lightbulb',
                'Ombligueras': 'heart-pulse'
            };
            return iconos[tipo] || 'box-seam';
        }

        function filtrarPorTipo(tipo) {
            tipoActual = tipo;

            // Actualizar botones activos
            document.querySelectorAll('.btn-filter').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelector(`[data-tipo="${tipo}"]`).classList.add('active');

            if (tipo === 'todos') {
                // Mostrar todos los productos sin agrupar
                mostrarProductos(todosLosProductos, false);
            } else {
                // Filtrar y mostrar productos de un tipo específico
                const productosFiltrados = todosLosProductos.filter(p => p.categoria === tipo);
                mostrarProductos(productosFiltrados, true);
            }
        }

        function seleccionarPrecio(elemento, productoId, opcion, precio, cantidad, stock) {
            // Verificar si hay suficiente stock
            if (cantidad > stock) {
                alert(`No hay suficiente stock disponible. Stock actual: ${stock} unidades`);
                return;
            }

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

        function agregarAlCarrito(productoId, nombreProducto, stock) {
            // Verificar stock disponible
            if (stock <= 0) {
                alert('Este producto no tiene stock disponible');
                return;
            }

            // Obtener la opción de precio seleccionada
            const radioSeleccionado = document.querySelector(`input[name="precio_${productoId}"]:checked`);

            if (!radioSeleccionado) {
                alert('Por favor, selecciona una cantidad');
                return;
            }

            const opcion = radioSeleccionado.value;
            const cantidadSeleccionada = parseInt(radioSeleccionado.dataset.cantidad) || 1;

            // Validar que la cantidad no exceda el stock disponible
            if (cantidadSeleccionada > stock) {
                alert(`No hay suficiente stock disponible.\nStock actual: ${stock} unidades\nCantidad seleccionada: ${cantidadSeleccionada} unidades`);
                return;
            }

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

        function mostrarImagenCompleta(imagenUrl, nombreProducto) {
            const modal = new bootstrap.Modal(document.getElementById('imagenModal'));
            document.getElementById('imagenModalImg').src = imagenUrl;
            document.getElementById('imagenModalLabel').textContent = nombreProducto;
            modal.show();
        }

        // Cargar productos al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            cargarProductos();
            actualizarContadorCarrito();
        });
    </script>
</body>
</html>
