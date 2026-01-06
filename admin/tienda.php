<?php
require_once '../config/session.php';
require_once '../config/database.php';

// Configurar variables para el header
$page_title = 'Gestión de Productos - Tienda';

$extra_styles = '
<style>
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
';

include 'admin_header.php';
?>

<!-- Contenido de la página -->
<div class="admin-header">
    <div class="container">
        <h1><i class="bi bi-shop"></i> Gestión de Productos - Tienda</h1>
    </div>
</div>
        <!-- Botones de acción -->
        <div class="mb-4 d-flex gap-3">
            <button class="btn btn-primary btn-lg" onclick="mostrarFormularioCrear()">
                <i class="bi bi-plus-circle"></i> Agregar Nuevo Producto
            </button>
            <button class="btn btn-outline-primary btn-lg" onclick="mostrarModalTiposProducto()">
                <i class="bi bi-tags"></i> Gestionar Tipos de Producto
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
                            <label for="tipo_producto_id" class="form-label">Tipo de Producto *</label>
                            <select class="form-select" id="tipo_producto_id" required>
                                <option value="">Seleccionar tipo de producto</option>
                                <!-- Se cargará dinámicamente -->
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoría</label>
                            <input type="text" class="form-control" id="categoria" placeholder="Opcional: subcategoría o etiqueta adicional">
                            <small class="form-text text-muted">Ejemplo: "Spray", "Gel", "Sérum", etc.</small>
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

    <!-- Modal de Gestión de Tipos de Producto -->
    <div class="modal fade" id="modalTiposProducto" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-tags"></i> Gestionar Tipos de Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Formulario para crear/editar tipo -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <h6 class="card-title" id="form-tipo-titulo">Nuevo Tipo de Producto</h6>
                            <form id="form-tipo-producto">
                                <input type="hidden" id="tipo-id">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tipo-nombre" class="form-label">Nombre *</label>
                                            <input type="text" class="form-control" id="tipo-nombre" required maxlength="100">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label for="tipo-orden" class="form-label">Orden</label>
                                            <input type="number" class="form-control" id="tipo-orden" value="0" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label d-block">Estado</label>
                                            <div class="form-check form-switch mt-2">
                                                <input class="form-check-input" type="checkbox" id="tipo-activo" checked>
                                                <label class="form-check-label" for="tipo-activo">Activo</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="tipo-descripcion" class="form-label">Descripción</label>
                                    <textarea class="form-control" id="tipo-descripcion" rows="2"></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Guardar
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="cancelarFormularioTipo()">
                                        Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Lista de tipos -->
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Tipos de Producto Registrados</h6>
                            <div id="lista-tipos-producto">
                                <div class="text-center py-3">
                                    <div class="spinner-border spinner-border-sm" role="status"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
$extra_scripts = <<<'EOT'
<script>
        // Cargar productos al cargar la página
        document.addEventListener("DOMContentLoaded", function() {
            // Ejecutar auto-instalación primero
            autoInstall().then(() => {
                cargarProductos();
                cargarTiposProductoSelect();
            }).catch(error => {
                console.error('Error en auto-instalación:', error);
                // Continuar aunque falle la instalación
                cargarProductos();
                cargarTiposProductoSelect();
            });
        });

        // Auto-instalación del sistema
        async function autoInstall() {
            try {
                const response = await fetch('api/auto_install.php');
                const data = await response.json();

                if (data.success) {
                    console.log('✓ Sistema instalado:', data.message);
                    if (data.details && data.details.length > 0) {
                        console.log('Detalles de instalación:', data.details);
                    }
                    if (data.summary) {
                        console.log('Resumen:', data.summary);
                    }
                } else {
                    console.warn('Instalación automática:', data.error);
                }
            } catch (error) {
                console.error('Error en auto-instalación:', error);
            }
        }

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
            formData.append('tipo_producto_id', document.getElementById('tipo_producto_id').value);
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

                const tipoBadge = producto.tipo_producto_nombre
                    ? `<span class="badge bg-info">${producto.tipo_producto_nombre}</span>`
                    : '';

                html += `
                    <div class="producto-item">
                        <img src="${imagenUrl}" alt="${producto.nombre}" class="producto-imagen">
                        <div class="producto-info">
                            <h5>${producto.nombre} ${badgeEstado} ${tipoBadge}</h5>
                            <p class="mb-2"><strong>Categoría:</strong> ${producto.categoria || 'Sin categoría'}</p>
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
                        document.getElementById('tipo_producto_id').value = p.tipo_producto_id || '';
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

        // ==========================================
        // FUNCIONES PARA GESTIÓN DE TIPOS DE PRODUCTO
        // ==========================================

        // Cargar tipos de producto en el select del formulario
        function cargarTiposProductoSelect() {
            fetch('api/tipos_producto.php?accion=listar')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('tipo_producto_id');
                        select.innerHTML = '<option value="">Seleccionar tipo de producto</option>';
                        data.tipos.forEach(tipo => {
                            if (tipo.activo == 1) {
                                select.innerHTML += `<option value="${tipo.id}">${tipo.nombre}</option>`;
                            }
                        });
                    }
                })
                .catch(error => console.error('Error al cargar tipos:', error));
        }

        // Mostrar modal de gestión de tipos
        function mostrarModalTiposProducto() {
            const modal = new bootstrap.Modal(document.getElementById('modalTiposProducto'));
            modal.show();
            cargarTiposProductoLista();
            cancelarFormularioTipo();
        }

        // Cargar lista de tipos en el modal
        function cargarTiposProductoLista() {
            fetch('api/tipos_producto.php?accion=listar')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarTiposProducto(data.tipos);
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Mostrar tipos de producto en la lista del modal
        function mostrarTiposProducto(tipos) {
            const container = document.getElementById('lista-tipos-producto');

            if (tipos.length === 0) {
                container.innerHTML = '<div class="alert alert-info">No hay tipos de producto registrados</div>';
                return;
            }

            let html = '<div class="table-responsive"><table class="table table-hover"><thead><tr>';
            html += '<th>Nombre</th><th>Descripción</th><th>Productos</th><th>Orden</th><th>Estado</th><th>Acciones</th>';
            html += '</tr></thead><tbody>';

            tipos.forEach(tipo => {
                const estadoBadge = tipo.activo == 1
                    ? '<span class="badge bg-success">Activo</span>'
                    : '<span class="badge bg-secondary">Inactivo</span>';

                html += `
                    <tr>
                        <td><strong>${tipo.nombre}</strong></td>
                        <td><small>${tipo.descripcion || '-'}</small></td>
                        <td><span class="badge bg-primary">${tipo.total_productos}</span></td>
                        <td>${tipo.orden}</td>
                        <td>${estadoBadge}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarTipoProducto(${tipo.id})" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarTipoProducto(${tipo.id})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += '</tbody></table></div>';
            container.innerHTML = html;
        }

        // Guardar tipo de producto (crear o actualizar)
        document.getElementById('form-tipo-producto').addEventListener('submit', function(e) {
            e.preventDefault();

            const tipoId = document.getElementById('tipo-id').value;
            const accion = tipoId ? 'actualizar' : 'crear';

            const datos = {
                accion: accion,
                nombre: document.getElementById('tipo-nombre').value.trim(),
                descripcion: document.getElementById('tipo-descripcion').value.trim(),
                orden: parseInt(document.getElementById('tipo-orden').value),
                activo: document.getElementById('tipo-activo').checked ? 1 : 0
            };

            if (tipoId) {
                datos.id = parseInt(tipoId);
            }

            fetch('api/tipos_producto.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    cargarTiposProductoLista();
                    cargarTiposProductoSelect(); // Actualizar el select del formulario de productos
                    cancelarFormularioTipo();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al guardar el tipo de producto');
            });
        });

        // Editar tipo de producto
        function editarTipoProducto(id) {
            fetch(`api/tipos_producto.php?accion=obtener&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const tipo = data.tipo;
                        document.getElementById('form-tipo-titulo').textContent = 'Editar Tipo de Producto';
                        document.getElementById('tipo-id').value = tipo.id;
                        document.getElementById('tipo-nombre').value = tipo.nombre;
                        document.getElementById('tipo-descripcion').value = tipo.descripcion || '';
                        document.getElementById('tipo-orden').value = tipo.orden;
                        document.getElementById('tipo-activo').checked = tipo.activo == 1;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Cancelar formulario de tipo
        function cancelarFormularioTipo() {
            document.getElementById('form-tipo-titulo').textContent = 'Nuevo Tipo de Producto';
            document.getElementById('form-tipo-producto').reset();
            document.getElementById('tipo-id').value = '';
            document.getElementById('tipo-activo').checked = true;
        }

        // Eliminar tipo de producto
        function eliminarTipoProducto(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este tipo de producto? Solo se puede eliminar si no tiene productos asociados.')) {
                fetch('api/tipos_producto.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ accion: 'eliminar', id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        cargarTiposProductoLista();
                        cargarTiposProductoSelect();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar el tipo de producto');
                });
            }
        }
</script>
EOT;

include 'admin_footer.php';
?>
