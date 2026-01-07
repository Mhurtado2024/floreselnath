/**
 * JavaScript para manejar testimonios
 * Terapias Elnath
 */

document.addEventListener('DOMContentLoaded', function() {
    // Cargar testimonios al iniciar
    cargarTestimonios();

    // Configurar contador de caracteres
    const textoTestimonio = document.getElementById('texto-testimonio');
    const contadorCaracteres = document.getElementById('contador-caracteres');

    if (textoTestimonio && contadorCaracteres) {
        textoTestimonio.addEventListener('input', function() {
            contadorCaracteres.textContent = this.value.length;
        });
    }

    // Configurar envío de testimonio
    const formTestimonio = document.getElementById('form-testimonio');
    if (formTestimonio) {
        formTestimonio.addEventListener('submit', manejarEnvioTestimonio);
    }
});

/**
 * Maneja el envío del formulario de testimonio
 */
function manejarEnvioTestimonio(e) {
    e.preventDefault();

    const nombre = document.getElementById('nombre-testimonio').value.trim();
    const testimonio = document.getElementById('texto-testimonio').value.trim();
    const btnSubmit = document.querySelector('#form-testimonio button[type="submit"]');

    // Validar
    if (!validarTestimonio(nombre, testimonio)) {
        return;
    }

    // Deshabilitar botón
    btnSubmit.disabled = true;
    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Enviando...';

    // Enviar a la API
    fetch('api/testimonios.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            nombre: nombre,
            testimonio: testimonio
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarMensaje(data.message, 'success');
            document.getElementById('form-testimonio').reset();
            document.getElementById('contador-caracteres').textContent = '0';
            // Recargar testimonios después de 1 segundo
            setTimeout(cargarTestimonios, 1000);
        } else {
            mostrarMensaje(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarMensaje('Error al enviar el testimonio. Por favor intenta nuevamente.', 'danger');
    })
    .finally(() => {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = '<i class="bi bi-send"></i> Enviar Testimonio';
    });
}

/**
 * Valida los datos del testimonio
 */
function validarTestimonio(nombre, testimonio) {
    if (nombre.length < 2 || nombre.length > 100) {
        mostrarMensaje('El nombre debe tener entre 2 y 100 caracteres', 'danger');
        return false;
    }

    if (testimonio.length < 10 || testimonio.length > 1000) {
        mostrarMensaje('El testimonio debe tener entre 10 y 1000 caracteres', 'danger');
        return false;
    }

    return true;
}

/**
 * Muestra un mensaje de alerta
 */
function mostrarMensaje(texto, tipo) {
    const mensajeDiv = document.getElementById('mensaje-testimonio');
    if (!mensajeDiv) return;

    mensajeDiv.innerHTML = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${texto}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

/**
 * Carga los testimonios desde la API
 */
function cargarTestimonios() {
    fetch('api/testimonios.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarTestimonios(data.testimonios);
            } else {
                mostrarErrorCarga();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarErrorCarga();
        });
}

/**
 * Muestra los testimonios en el DOM
 */
function mostrarTestimonios(testimonios) {
    const listaDiv = document.getElementById('lista-testimonios');
    if (!listaDiv) return;

    if (testimonios.length === 0) {
        listaDiv.innerHTML = `
            <div class="col-12 text-center">
                <p class="text-muted">Sé el primero en dejar un testimonio</p>
            </div>
        `;
        return;
    }

    // Mostrar solo los 3 primeros testimonios inicialmente
    const testimoniosIniciales = 3;
    let html = '';

    testimonios.forEach((testimonio, index) => {
        const claseOcultar = index >= testimoniosIniciales ? 'testimonio-oculto d-none' : '';
        html += crearCardTestimonio(testimonio, claseOcultar);
    });

    listaDiv.innerHTML = html;

    // Agregar botón "Mostrar más" si hay más de 3 testimonios
    if (testimonios.length > testimoniosIniciales) {
        const btnMostrarMas = `
            <div class="col-12 text-center mt-4">
                <button id="btn-mostrar-mas" class="btn btn-primary btn-lg" style="border-radius: 15px; padding: 12px 40px; font-weight: 600;">
                    <i class="bi bi-chevron-down"></i> Mostrar más testimonios
                </button>
            </div>
        `;
        listaDiv.innerHTML += btnMostrarMas;

        // Agregar evento al botón
        const btnElement = document.getElementById('btn-mostrar-mas');
        if (btnElement) {
            btnElement.addEventListener('click', function() {
                const testimoniosOcultos = document.querySelectorAll('.testimonio-oculto');
                const btnContainer = this.parentElement;

                // Remover la clase d-none primero para hacer visible el elemento
                testimoniosOcultos.forEach(testimonio => {
                    testimonio.classList.remove('d-none');
                });

                // Usar setTimeout para permitir que el navegador procese el cambio de display
                setTimeout(() => {
                    testimoniosOcultos.forEach((testimonio, index) => {
                        // Agregar delay progresivo para cada testimonio
                        setTimeout(() => {
                            testimonio.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            testimonio.style.opacity = '1';
                            testimonio.style.transform = 'translateY(0)';
                            testimonio.classList.remove('testimonio-oculto');
                            testimonio.classList.add('testimonio-expandido');
                        }, index * 100);
                    });
                }, 10);

                // Cambiar el botón a "Mostrar menos"
                this.style.transition = 'opacity 0.3s ease';
                this.style.opacity = '0';
                setTimeout(() => {
                    btnContainer.innerHTML = `
                        <button id="btn-mostrar-menos" class="btn btn-primary btn-lg" style="border-radius: 15px; padding: 12px 40px; font-weight: 600;">
                            <i class="bi bi-chevron-up"></i> Mostrar menos testimonios
                        </button>
                    `;

                    const btnMenos = document.getElementById('btn-mostrar-menos');
                    btnMenos.style.opacity = '0';
                    setTimeout(() => {
                        btnMenos.style.transition = 'opacity 0.3s ease';
                        btnMenos.style.opacity = '1';
                    }, 10);

                    // Evento para el botón "Mostrar menos"
                    btnMenos.addEventListener('click', function() {
                        const testimoniosExpandidos = document.querySelectorAll('.testimonio-expandido');

                        // Ocultar testimonios con animación
                        testimoniosExpandidos.forEach((testimonio, index) => {
                            setTimeout(() => {
                                testimonio.style.opacity = '0';
                                testimonio.style.transform = 'translateY(20px)';
                            }, index * 50);
                        });

                        setTimeout(() => {
                            testimoniosExpandidos.forEach(testimonio => {
                                testimonio.classList.add('d-none');
                                testimonio.classList.remove('testimonio-expandido');
                                testimonio.classList.add('testimonio-oculto');
                            });

                            // Volver al botón "Mostrar más"
                            this.style.opacity = '0';
                            setTimeout(() => {
                                btnContainer.innerHTML = `
                                    <button id="btn-mostrar-mas" class="btn btn-primary btn-lg" style="border-radius: 15px; padding: 12px 40px; font-weight: 600;">
                                        <i class="bi bi-chevron-down"></i> Mostrar más testimonios
                                    </button>
                                `;

                                const nuevoBtn = document.getElementById('btn-mostrar-mas');
                                nuevoBtn.style.opacity = '0';
                                setTimeout(() => {
                                    nuevoBtn.style.transition = 'opacity 0.3s ease';
                                    nuevoBtn.style.opacity = '1';
                                }, 10);

                                // Re-asignar el evento click llamando a la función original
                                nuevoBtn.addEventListener('click', arguments.callee);

                                // Hacer scroll hacia la sección de testimonios
                                document.querySelector('.testimonios-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }, 300);
                        }, testimoniosExpandidos.length * 50 + 200);
                    });
                }, 300);

                agregarEfectosHover();
            });
        }
    }

    agregarEfectosHover();
}

/**
 * Crea el HTML de una card de testimonio
 */
function crearCardTestimonio(testimonio, claseAdicional = '') {
    const fecha = new Date(testimonio.fecha);
    const fechaFormateada = fecha.toLocaleDateString('es-CL', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    const tieneVideo = testimonio.video_url && testimonio.video_url.trim() !== '';
    const tieneTexto = testimonio.testimonio && testimonio.testimonio.trim() !== '';
    const videoHTML = tieneVideo ? generarVideoHTML(testimonio.video_url) : '';
    const iconoAvatar = tieneVideo ? 'camera-video' : 'person';

    return `
        <div class="col-lg-4 col-md-6 mb-4 ${claseAdicional}">
            <div class="card card-testimonio h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimonio-avatar">
                            <i class="bi bi-${iconoAvatar}-fill text-white fs-4"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-0 fw-bold" style="font-size: 1.15rem;">${escapeHtml(testimonio.nombre)}</h6>
                            <small class="text-muted" style="font-size: 0.95rem;">${fechaFormateada}</small>
                        </div>
                    </div>

                    ${videoHTML}

                    ${tieneTexto ? `
                        <p class="card-text text-muted" style="line-height: 1.6; font-size: 1.3rem;">
                            <i class="bi bi-quote text-primary"></i>
                            ${escapeHtml(testimonio.testimonio)}
                            <i class="bi bi-quote text-primary"></i>
                        </p>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
}

/**
 * Genera el HTML para embeber un video
 */
function generarVideoHTML(videoUrl) {
    if (!videoUrl) return '';

    // Instagram
    if (videoUrl.includes('instagram.com')) {
        const instagramMatch = videoUrl.match(/\/p\/([A-Za-z0-9_-]+)/);
        if (instagramMatch) {
            const postId = instagramMatch[1];
            return `
                <div class="ratio ratio-1x1 mb-3" style="border-radius: 10px; overflow: hidden;">
                    <iframe src="https://www.instagram.com/p/${postId}/embed"
                            frameborder="0"
                            scrolling="no"
                            allowtransparency="true"
                            style="border: none; overflow: hidden;">
                    </iframe>
                </div>
            `;
        }
    }

    // YouTube
    if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
        let videoId = '';
        if (videoUrl.includes('youtu.be/')) {
            videoId = videoUrl.split('youtu.be/')[1].split('?')[0];
        } else if (videoUrl.includes('watch?v=')) {
            videoId = videoUrl.split('watch?v=')[1].split('&')[0];
        }

        if (videoId) {
            return `
                <div class="ratio ratio-16x9 mb-3" style="border-radius: 10px; overflow: hidden;">
                    <iframe src="https://www.youtube.com/embed/${videoId}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                    </iframe>
                </div>
            `;
        }
    }

    return '';
}

/**
 * Agrega efectos hover a las cards
 */
function agregarEfectosHover() {
    const cards = document.querySelectorAll('.card-testimonio');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 30px rgba(102, 126, 234, 0.2)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });
}

/**
 * Muestra mensaje de error al cargar testimonios
 */
function mostrarErrorCarga() {
    const listaDiv = document.getElementById('lista-testimonios');
    if (listaDiv) {
        listaDiv.innerHTML = `
            <div class="col-12 text-center">
                <p class="text-muted">No se pudieron cargar los testimonios</p>
            </div>
        `;
    }
}

/**
 * Escapa HTML para prevenir XSS
 */
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
