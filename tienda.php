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

        <!-- Filtro Dropdown Elegante -->
        <div class="mb-4">
            <div class="filtro-dropdown-container">
                <label class="filtro-label">
                    <i class="bi bi-funnel-fill"></i> Filtrar por Categoría
                </label>
                <div class="filtro-dropdown" id="filtro-dropdown">
                    <button class="filtro-dropdown-btn" id="filtro-dropdown-btn" type="button">
                        <span class="filtro-seleccionado">
                            <i class="bi bi-grid-fill"></i> Todos los Productos
                        </span>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                    </button>
                    <div class="filtro-dropdown-menu" id="filtro-dropdown-menu">
                        <div class="filtro-search">
                            <i class="bi bi-search"></i>
                            <input type="text" id="filtro-search-input" placeholder="Buscar categoría..." />
                        </div>
                        <div class="filtro-opciones" id="filtro-opciones">
                            <div class="filtro-opcion active" data-tipo="todos" onclick="seleccionarFiltro('todos', 'Todos los Productos', 'grid-fill')">
                                <i class="bi bi-grid-fill"></i>
                                <span>Todos los Productos</span>
                                <i class="bi bi-check2 check-icon"></i>
                            </div>
                            <!-- Las categorías se cargarán dinámicamente aquí -->
                        </div>
                    </div>
                </div>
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

            const filtroOpciones = document.getElementById('filtro-opciones');

            // Generar opciones para cada categoría
            categorias.forEach(categoria => {
                const icono = obtenerIconoTipo(categoria);
                const opcion = document.createElement('div');
                opcion.className = 'filtro-opcion';
                opcion.setAttribute('data-tipo', categoria);
                opcion.onclick = () => seleccionarFiltro(categoria, categoria, icono);
                opcion.innerHTML = `
                    <i class="bi bi-${icono}"></i>
                    <span>${categoria}</span>
                    <i class="bi bi-check2 check-icon"></i>
                `;
                filtroOpciones.appendChild(opcion);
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

            // Generar selector de colores si el producto tiene colores
            let selectorColores = '';
            if (producto.colores && producto.colores.length > 0) {
                selectorColores = `
                    <div class="color-selector mb-3">
                        <label class="color-label">
                            <i class="bi bi-palette-fill"></i> Selecciona un color:
                        </label>
                        <div class="color-carousel-container" id="carousel-${producto.id}">
                            <button class="carousel-btn carousel-btn-prev"
                                    onclick="navegarCarrusel(${producto.id}, -1)"
                                    aria-label="Color anterior">
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <div class="color-carousel-wrapper">
                                <div class="color-carousel" id="carousel-track-${producto.id}">
                                    ${producto.colores.map((color, index) => {
                                        const colorDisponible = parseInt(color.stock) > 0;
                                        const colorClass = colorDisponible ? '' : 'color-disabled';
                                        const checkedAttr = index === 0 && colorDisponible ? 'checked' : '';

                                        return `
                                            <div class="color-opcion ${colorClass} ${index === 0 && colorDisponible ? 'selected' : ''}"
                                                 onclick="seleccionarColor(this, ${producto.id}, ${color.id}, ${color.stock})"
                                                 title="${color.color_nombre}${!colorDisponible ? ' - Sin stock' : ' - Stock: ' + color.stock}">
                                                <input type="radio"
                                                       name="color_${producto.id}"
                                                       value="${color.id}"
                                                       data-stock="${color.stock}"
                                                       data-nombre="${color.color_nombre}"
                                                       ${checkedAttr}
                                                       ${!colorDisponible ? 'disabled' : ''}>
                                                <div class="color-circulo" style="background-color: ${color.color_hex};">
                                                    ${!colorDisponible ? '<i class="bi bi-x-lg"></i>' : ''}
                                                </div>
                                                <span class="color-nombre">${color.color_nombre}</span>
                                                <span class="color-stock">${colorDisponible ? color.stock + ' unid.' : 'Agotado'}</span>
                                            </div>
                                        `;
                                    }).join('')}
                                </div>
                            </div>

                            <button class="carousel-btn carousel-btn-next"
                                    onclick="navegarCarrusel(${producto.id}, 1)"
                                    aria-label="Siguiente color">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                        <div class="carousel-indicators" id="indicators-${producto.id}">
                            ${producto.colores.map((_, index) =>
                                `<div class="indicator ${index === 0 ? 'active' : ''}" data-index="${index}"></div>`
                            ).join('')}
                        </div>
                    </div>
                `;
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

                        ${selectorColores}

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

        function seleccionarFiltro(tipo, nombre, icono) {
            tipoActual = tipo;

            // Actualizar opciones activas
            document.querySelectorAll('.filtro-opcion').forEach(opt => {
                opt.classList.remove('active');
            });
            document.querySelector(`.filtro-opcion[data-tipo="${tipo}"]`).classList.add('active');

            // Actualizar el texto del botón
            const btnTexto = document.querySelector('.filtro-seleccionado');
            btnTexto.innerHTML = `<i class="bi bi-${icono}"></i> ${nombre}`;

            // Cerrar el dropdown
            document.getElementById('filtro-dropdown-menu').classList.remove('show');
            document.querySelector('.dropdown-arrow').classList.remove('rotated');

            // Filtrar productos
            filtrarPorTipo(tipo);
        }

        function filtrarPorTipo(tipo) {
            if (tipo === 'todos') {
                // Mostrar todos los productos sin agrupar
                mostrarProductos(todosLosProductos, false);
            } else {
                // Filtrar y mostrar productos de un tipo específico
                const productosFiltrados = todosLosProductos.filter(p => p.categoria === tipo);
                mostrarProductos(productosFiltrados, true);
            }
        }

        // Estado de los carruseles (índice actual por producto)
        const carruselesEstado = {};

        function navegarCarrusel(productoId, direccion) {
            const track = document.getElementById(`carousel-track-${productoId}`);
            const items = track.querySelectorAll('.color-opcion');
            const totalItems = items.length;

            // Inicializar estado si no existe
            if (!carruselesEstado[productoId]) {
                carruselesEstado[productoId] = { indiceActual: 0, itemsPorVista: 3 };
            }

            const estado = carruselesEstado[productoId];

            // Calcular cuántos items mostrar por vista (responsive)
            const anchoContenedor = track.parentElement.offsetWidth;
            estado.itemsPorVista = anchoContenedor < 400 ? 2 : 3;

            // Calcular nuevo índice
            const maxIndice = Math.max(0, totalItems - estado.itemsPorVista);
            estado.indiceActual = Math.max(0, Math.min(maxIndice, estado.indiceActual + direccion));

            // Calcular desplazamiento
            const itemWidth = items[0].offsetWidth + 10; // 10px de gap
            const desplazamiento = -(estado.indiceActual * itemWidth);

            // Aplicar transformación
            track.style.transform = `translateX(${desplazamiento}px)`;

            // Actualizar indicadores
            actualizarIndicadores(productoId, estado.indiceActual, totalItems);

            // Actualizar visibilidad de botones
            actualizarBotonesCarrusel(productoId, estado.indiceActual, maxIndice);
        }

        function actualizarIndicadores(productoId, indiceActual, totalItems) {
            const indicatorsContainer = document.getElementById(`indicators-${productoId}`);
            if (!indicatorsContainer) return;

            const indicators = indicatorsContainer.querySelectorAll('.indicator');
            indicators.forEach((indicator, index) => {
                indicator.classList.toggle('active', index === indiceActual);
            });
        }

        function actualizarBotonesCarrusel(productoId, indiceActual, maxIndice) {
            const container = document.getElementById(`carousel-${productoId}`);
            const btnPrev = container.querySelector('.carousel-btn-prev');
            const btnNext = container.querySelector('.carousel-btn-next');

            // Deshabilitar botón anterior si estamos al inicio
            btnPrev.style.opacity = indiceActual === 0 ? '0.3' : '1';
            btnPrev.style.cursor = indiceActual === 0 ? 'not-allowed' : 'pointer';
            btnPrev.disabled = indiceActual === 0;

            // Deshabilitar botón siguiente si estamos al final
            btnNext.style.opacity = indiceActual >= maxIndice ? '0.3' : '1';
            btnNext.style.cursor = indiceActual >= maxIndice ? 'not-allowed' : 'pointer';
            btnNext.disabled = indiceActual >= maxIndice;
        }

        function seleccionarColor(elemento, productoId, colorId, stockColor) {
            // Si el color está deshabilitado, no hacer nada
            if (parseInt(stockColor) <= 0) {
                alert('Este color no tiene stock disponible. Por favor, selecciona otro color.');
                return;
            }

            // Remover selección de todos los colores del producto
            const colores = document.querySelectorAll(`input[name="color_${productoId}"]`);
            colores.forEach(color => {
                color.closest('.color-opcion').classList.remove('selected');
            });

            // Marcar el color seleccionado
            elemento.classList.add('selected');
            const radio = elemento.querySelector('input[type="radio"]');
            radio.checked = true;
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

            // Verificar si el producto tiene colores
            const colorSeleccionado = document.querySelector(`input[name="color_${productoId}"]:checked`);
            let colorId = null;
            let colorNombre = null;

            if (colorSeleccionado) {
                colorId = parseInt(colorSeleccionado.value);
                colorNombre = colorSeleccionado.dataset.nombre;
                const stockColor = parseInt(colorSeleccionado.dataset.stock);

                // Validar stock del color seleccionado
                if (cantidadSeleccionada > stockColor) {
                    alert(`No hay suficiente stock del color ${colorNombre}.\nStock disponible: ${stockColor} unidades\nCantidad seleccionada: ${cantidadSeleccionada} unidades`);
                    return;
                }
            } else {
                // Validar que la cantidad no exceda el stock disponible general
                if (cantidadSeleccionada > stock) {
                    alert(`No hay suficiente stock disponible.\nStock actual: ${stock} unidades\nCantidad seleccionada: ${cantidadSeleccionada} unidades`);
                    return;
                }
            }

            // Preparar datos para enviar
            const datosCarrito = {
                accion: 'agregar',
                producto_id: productoId,
                opcion: opcion
            };

            // Agregar color si fue seleccionado
            if (colorId) {
                datosCarrito.color_id = colorId;
            }

            // Enviar al carrito
            fetch('api/carrito.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(datosCarrito)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    actualizarContadorCarrito();
                    const mensaje = colorNombre
                        ? `${nombreProducto} (${colorNombre}) agregado al carrito`
                        : `${nombreProducto} agregado al carrito`;
                    mostrarNotificacion(mensaje);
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

        // Toggle dropdown
        function toggleDropdown() {
            const menu = document.getElementById('filtro-dropdown-menu');
            const arrow = document.querySelector('.dropdown-arrow');
            menu.classList.toggle('show');
            arrow.classList.toggle('rotated');
        }

        // Buscar en el dropdown
        function buscarEnFiltro() {
            const input = document.getElementById('filtro-search-input');
            const filter = input.value.toLowerCase();
            const opciones = document.querySelectorAll('.filtro-opcion');

            opciones.forEach(opcion => {
                const texto = opcion.querySelector('span').textContent.toLowerCase();
                if (texto.includes(filter)) {
                    opcion.style.display = 'flex';
                } else {
                    opcion.style.display = 'none';
                }
            });
        }

        // Cargar productos al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            cargarProductos();
            actualizarContadorCarrito();

            // Event listeners para el dropdown
            document.getElementById('filtro-dropdown-btn').addEventListener('click', toggleDropdown);

            // Event listener para búsqueda
            document.getElementById('filtro-search-input').addEventListener('input', buscarEnFiltro);

            // Cerrar dropdown al hacer clic fuera
            document.addEventListener('click', (e) => {
                const dropdown = document.getElementById('filtro-dropdown');
                if (!dropdown.contains(e.target)) {
                    document.getElementById('filtro-dropdown-menu').classList.remove('show');
                    document.querySelector('.dropdown-arrow').classList.remove('rotated');
                }
            });
        });
    </script>
</body>
</html>
