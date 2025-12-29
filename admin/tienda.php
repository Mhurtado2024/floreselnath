<?php
require_once '../config/session.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }

        .navbar-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .navbar-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            margin: 0;
        }

        .admin-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .productos-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .producto-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            background: #fafafa;
            display: flex;
            gap: 20px;
            align-items: start;
        }

        .producto-imagen {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        .producto-info {
            flex: 1;
        }

        .producto-acciones {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .badge-activo {
            background: #4caf50;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .badge-inactivo {
            background: #f44336;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
        }

        .preview-imagen {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        .precio-input-group {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
        }

        .precio-input-group input {
            flex: 1;
        }

        .precio-label {
            min-width: 80px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-admin">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="navbar-title">TERAPIAS ELNATH - Tienda</h1>
                <div>
                    <a href="index.php" class="btn btn-light me-2">
                        <i class="bi bi-arrow-left"></i> Volver al Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-outline-light">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Botón para crear nuevo producto -->
        <div class="mb-4">
            <button class="btn btn-primary btn-lg" onclick="mostrarFormularioCrear()">
                <i class="bi bi-plus-circle"></i> Agregar Nuevo Producto
            </button>
        </div>

        <!-- Formulario de creación/edición (oculto por defecto) -->
        <div class="productos-card" id="formulario-producto" style="display: none;">
            <h3 id="form-titulo">Agregar Nuevo Producto</h3>
            <form id="form-producto" enctype="multipart/form-data">
                <input type="hidden" id="producto-id">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del Producto *</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoría *</label>
                            <select class="form-select" id="categoria" required>
                                <option value="">Seleccionar categoría</option>
                                <option value="Flores de Bach">Flores de Bach</option>
                                <option value="Cremas">Cremas</option>
                                <option value="Elíxires">Elíxires</option>
                                <option value="Otros">Otros</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción *</label>
                            <textarea class="form-control" id="descripcion" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock Disponible</label>
                            <input type="number" class="form-control" id="stock" value="100" min="0">
                            <small class="form-text text-muted">Deja 100 o más para stock ilimitado</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen del Producto</label>
                            <input type="file" class="form-control" id="imagen" accept="image/*" onchange="previsualizarImagen(event)">
                            <small class="form-text text-muted">Formatos permitidos: JPG, PNG, WebP (máx. 2MB)</small>
                            <div id="preview-container"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precios por Cantidad</label>

                            <div class="precio-input-group">
                                <input type="number" class="form-control" id="cantidad_1" value="1" min="1" readonly>
                                <span>unidad(es) a</span>
                                <input type="number" class="form-control" id="precio_1" placeholder="10000" step="100" required>
                                <span>CLP</span>
                            </div>

                            <div class="precio-input-group">
                                <input type="number" class="form-control" id="cantidad_2" value="2" min="1">
                                <span>unidad(es) a</span>
                                <input type="number" class="form-control" id="precio_2" placeholder="15000" step="100">
                                <span>CLP</span>
                            </div>

                            <div class="precio-input-group">
                                <input type="number" class="form-control" id="cantidad_3" value="3" min="1">
                                <span>unidad(es) a</span>
                                <input type="number" class="form-control" id="precio_3" placeholder="20000" step="100">
                                <span>CLP</span>
                            </div>

                            <small class="form-text text-muted">Deja vacíos los precios opcionales si no aplican</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="activo" checked>
                                <label class="form-check-label" for="activo">
                                    Producto activo (visible en la tienda)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Guardar Producto
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="cancelarFormulario()">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista de productos -->
        <div class="productos-card">
            <h3>Productos en la Tienda</h3>
            <div id="lista-productos">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cargar productos al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            cargarProductos();
        });

        // Mostrar formulario de creación
        function mostrarFormularioCrear() {
            document.getElementById('formulario-producto').style.display = 'block';
            document.getElementById('form-titulo').textContent = 'Agregar Nuevo Producto';
            document.getElementById('form-producto').reset();
            document.getElementById('producto-id').value = '';
            document.getElementById('preview-container').innerHTML = '';
            document.getElementById('activo').checked = true;
        }

        // Cancelar formulario
        function cancelarFormulario() {
            document.getElementById('formulario-producto').style.display = 'none';
            document.getElementById('form-producto').reset();
            document.getElementById('preview-container').innerHTML = '';
        }

        // Previsualizar imagen
        function previsualizarImagen(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('preview-container');

            if (file) {
                // Validar tamaño (2MB máximo)
                if (file.size > 2 * 1024 * 1024) {
                    alert('La imagen es muy grande. El tamaño máximo es 2MB.');
                    event.target.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `<img src="${e.target.result}" class="preview-imagen" alt="Vista previa">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.innerHTML = '';
            }
        }

        // Guardar producto
        document.getElementById('form-producto').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData();
            const productoId = document.getElementById('producto-id').value;

            formData.append('id', productoId);
            formData.append('nombre', document.getElementById('nombre').value);
            formData.append('categoria', document.getElementById('categoria').value);
            formData.append('descripcion', document.getElementById('descripcion').value);
            formData.append('precio_1', document.getElementById('precio_1').value);
            formData.append('precio_2', document.getElementById('precio_2').value || 0);
            formData.append('precio_3', document.getElementById('precio_3').value || 0);
            formData.append('cantidad_1', document.getElementById('cantidad_1').value);
            formData.append('cantidad_2', document.getElementById('cantidad_2').value);
            formData.append('cantidad_3', document.getElementById('cantidad_3').value);
            formData.append('stock', document.getElementById('stock').value);
            formData.append('activo', document.getElementById('activo').checked ? 1 : 0);

            // Agregar imagen si existe
            const imagenInput = document.getElementById('imagen');
            if (imagenInput.files.length > 0) {
                formData.append('imagen', imagenInput.files[0]);
            }

            fetch('../api/productos_admin.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(productoId ? 'Producto actualizado correctamente' : 'Producto agregado correctamente');
                    cancelarFormulario();
                    cargarProductos();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al guardar el producto');
            });
        });

        // Cargar productos
        function cargarProductos() {
            fetch('../api/productos_admin.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarProductos(data.productos);
                    } else {
                        document.getElementById('lista-productos').innerHTML =
                            '<div class="alert alert-warning">No se pudieron cargar los productos</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('lista-productos').innerHTML =
                        '<div class="alert alert-danger">Error al cargar los productos</div>';
                });
        }

        // Mostrar productos
        function mostrarProductos(productos) {
            const listaProductos = document.getElementById('lista-productos');

            if (productos.length === 0) {
                listaProductos.innerHTML = '<div class="alert alert-info">No hay productos registrados. Agrega tu primer producto.</div>';
                return;
            }

            let html = '';
            productos.forEach(producto => {
                const imagenUrl = producto.imagen ? `../${producto.imagen}` : '../img/productos/placeholder.jpg';
                const badgeEstado = producto.activo == 1
                    ? '<span class="badge-activo">Activo</span>'
                    : '<span class="badge-inactivo">Inactivo</span>';

                html += `
                    <div class="producto-item">
                        <img src="${imagenUrl}" alt="${producto.nombre}" class="producto-imagen">
                        <div class="producto-info">
                            <h5>${producto.nombre} ${badgeEstado}</h5>
                            <p class="mb-2"><strong>Categoría:</strong> ${producto.categoria}</p>
                            <p class="mb-2">${producto.descripcion}</p>
                            <div class="mb-2">
                                <strong>Precios:</strong><br>
                                ${producto.cantidad_1} ud: $${formatearNumero(producto.precio_1)}
                                ${producto.precio_2 > 0 ? ` | ${producto.cantidad_2} uds: $${formatearNumero(producto.precio_2)}` : ''}
                                ${producto.precio_3 > 0 ? ` | ${producto.cantidad_3} uds: $${formatearNumero(producto.precio_3)}` : ''}
                            </div>
                            <p class="mb-0"><strong>Stock:</strong> ${producto.stock >= 100 ? 'Ilimitado' : producto.stock + ' unidades'}</p>
                        </div>
                        <div class="producto-acciones">
                            <button class="btn btn-sm btn-primary" onclick="editarProducto(${producto.id})">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <button class="btn btn-sm btn-${producto.activo == 1 ? 'warning' : 'success'}"
                                    onclick="toggleEstado(${producto.id}, ${producto.activo})">
                                <i class="bi bi-toggle-${producto.activo == 1 ? 'on' : 'off'}"></i>
                                ${producto.activo == 1 ? 'Desactivar' : 'Activar'}
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${producto.id})">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                `;
            });

            listaProductos.innerHTML = html;
        }

        // Formatear número
        function formatearNumero(numero) {
            return new Intl.NumberFormat('es-CL').format(numero);
        }

        // Editar producto
        function editarProducto(id) {
            fetch(`../api/productos_admin.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.producto) {
                        const p = data.producto;

                        document.getElementById('form-titulo').textContent = 'Editar Producto';
                        document.getElementById('producto-id').value = p.id;
                        document.getElementById('nombre').value = p.nombre;
                        document.getElementById('categoria').value = p.categoria;
                        document.getElementById('descripcion').value = p.descripcion;
                        document.getElementById('precio_1').value = p.precio_1;
                        document.getElementById('precio_2').value = p.precio_2 || '';
                        document.getElementById('precio_3').value = p.precio_3 || '';
                        document.getElementById('cantidad_1').value = p.cantidad_1;
                        document.getElementById('cantidad_2').value = p.cantidad_2;
                        document.getElementById('cantidad_3').value = p.cantidad_3;
                        document.getElementById('stock').value = p.stock;
                        document.getElementById('activo').checked = p.activo == 1;

                        // Mostrar preview de imagen actual
                        if (p.imagen) {
                            document.getElementById('preview-container').innerHTML =
                                `<img src="../${p.imagen}" class="preview-imagen" alt="Imagen actual">
                                 <small class="d-block mt-1 text-muted">Imagen actual (sube una nueva para reemplazarla)</small>`;
                        }

                        document.getElementById('formulario-producto').style.display = 'block';
                        document.getElementById('formulario-producto').scrollIntoView({ behavior: 'smooth' });
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Toggle estado
        function toggleEstado(id, estadoActual) {
            if (confirm('¿Estás seguro de cambiar el estado de este producto?')) {
                fetch('../api/productos_admin.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id,
                        activo: estadoActual == 1 ? 0 : 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        cargarProductos();
                    } else {
                        alert('Error al cambiar el estado');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }

        // Eliminar producto
        function eliminarProducto(id) {
            if (confirm('¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.')) {
                fetch('../api/productos_admin.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Producto eliminado correctamente');
                        cargarProductos();
                    } else {
                        alert('Error al eliminar el producto');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>
