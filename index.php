<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"/>
<title>Terapias Elnath - Terapias Complementarias y Flores de Bach</title>
<meta name="description" content="Terapias Complementarias enfocadas en mejorar tu bienestar físico, mental, emocional y espiritual. Flores de Bach, Reiki, Geometría Sagrada y más."/>
<meta name="keywords" content="flores de bach, reiki, geometría sagrada, biomagnetismo, tameana, cruz de ankh, terapias alternativas, chile"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<!-- Favicon -->
<link rel="icon" type="image/png" href="img/logo3.png"/>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="css/global/header.css" rel="stylesheet"/>
<link href="css/styles.css" rel="stylesheet"/>
<link href="css/index-custom.css" rel="stylesheet"/>
</head>
<body>

<?php
include "header.php";
// Registrar visita a la página
require_once 'registrar_visita.php';
registrarVisita('index');
?>

<main class="container mt-5 text-center">

  <?php if (isset($_GET['logout']) && $_GET['logout'] === 'exitoso'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill"></i> Has cerrado sesión exitosamente.
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['login']) && $_GET['login'] === 'exitoso'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill"></i> ¡Bienvenido de vuelta, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?>!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill"></i> ¡Cuenta creada exitosamente! Bienvenido/a, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?>!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (isset($_GET['password_reset']) && $_GET['password_reset'] === 'exitoso'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill"></i> ¡Contraseña restablecida exitosamente! Bienvenido/a de vuelta, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?>!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Banner de Registro con Cupón de Descuento -->
  <?php if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']): ?>
    <div class="mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px 30px; border-radius: 20px; box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3); position: relative; overflow: hidden;">
      <div style="position: absolute; top: -20px; right: -20px; font-size: 120px; opacity: 0.1;">🎁</div>
      <div class="row align-items-center">
        <div class="col-md-8 text-white text-md-start text-center mb-3 mb-md-0">
          <h3 style="font-weight: 700; margin-bottom: 10px; font-size: 1.75rem;">
            <i class="bi bi-gift-fill"></i> ¡REGISTRATE Y OBTÉN 10% DE DESCUENTO!
          </h3>
          <p style="margin-bottom: 0; font-size: 1.3rem; opacity: 0.95;">
            Al crear tu cuenta, recibirás un <strong>cupón del 10%</strong> válido en todos los productos de nuestra tienda y terapias. ¡No te lo pierdas!
          </p>
        </div>
        <div class="col-md-4 text-center">
          <a href="registro" class="btn btn-light btn-lg" style="font-weight: 700; padding: 12px 30px; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); transition: all 0.3s ease;">
            <i class="bi bi-person-plus-fill"></i> Registrarme Ahora
          </a>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Logo -->
  <div class="logo-container">
    <img src="img/logo3.png" alt="Logo Terapias Elnath" class="logo-main">
  </div>

  <!-- Título Principal con Diseño Mejorado -->
  <div style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); padding: 40px 30px; border-radius: 25px; margin-bottom: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
    <h1 class="titulo-principal" style="margin-bottom: 15px;">
      TERAPIAS COMPLEMENTARIAS<br/>
      ELNATH
    </h1>
    <p class="subtitulo-principal" style="font-size: 1.3rem; color: #2e7d32; font-weight: 600; margin-bottom: 0;">
        Terapias enfocadas en mejorar tu bienestar físico, mental,<br>
      emocional y espiritual de forma integral
    </p>
  </div>
  
  <!-- Tarjetas de Información
  <div class="row mb-5 g-3">
    <div class="col-md-4">
      <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #667eea;">
        <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">🌸</div>
        <h5 style="color: #667eea; font-weight: 700; text-align: center; margin-bottom: 10px;">Bienestar Integral</h5>
        <p style="text-align: center; color: #555; margin-bottom: 0; font-size: 1.25rem; font-weight: 500;">
          Tratamientos holísticos que equilibran cuerpo, mente y espíritu
        </p>
      </div>
    </div>
    <div class="col-md-4">
      <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #4caf50;">
        <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">🙏</div>
        <h5 style="color: #4caf50; font-weight: 700; text-align: center; margin-bottom: 10px;">Terapias Naturales</h5>
        <p style="text-align: center; color: #555; margin-bottom: 0; font-size: 1.25rem; font-weight: 500;">
          Métodos reconocidos y respaldados para tu sanación
        </p>
      </div>
    </div>
    <div class="col-md-4">
      <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%; border-top: 4px solid #ff9800;">
        <div style="font-size: 2.5rem; text-align: center; margin-bottom: 15px;">💖</div>
        <h5 style="color: #ff9800; font-weight: 700; text-align: center; margin-bottom: 10px;">Atención Personalizada</h5>
        <p style="text-align: center; color: #555; margin-bottom: 0; font-size: 1.25rem; font-weight: 500;">
          Cada sesión adaptada a tus necesidades específicas
        </p>
      </div>
    </div>
  </div> 
  --> 

  <!-- Sección Terapias -->
  <h2 class="section-title">TERAPIAS</h2>
  <!--
  <p class="location-text text-center">
    <i class="bi bi-geo-alt-fill"></i> Quilpué, Región de Valparaíso
  </p>
  -->

  <?php
  // Mostrar carrusel de terapias desde base de datos
  require_once 'includes/carrusel_terapias.php';
  mostrarCarruselTerapias();
  ?>

    <!-- Sección Videos Informativos -->
  <section id="videos-informativos" class="mb-5">
    <h2 class="section-title">VIDEOS INFORMATIVOS</h2>
    <p class="text-center text-muted mb-4" style="font-size: 1.35rem; font-weight: 500;">Conoce más sobre nuestras terapias y tratamientos</p>

    <div id="videos-container" class="row justify-content-center">
      <!-- Los videos se cargarán aquí dinámicamente -->
      <div class="col-12 text-center">
        <p class="text-muted">Cargando videos...</p>
      </div>
    </div>
  </section>

  <!-- Banner de Envíos -->
  <div class="row justify-content-center mt-5 mb-4">
    <div class="col-lg-10">
      <div class="alert" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 20px; color: white; padding: 30px; box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);">
        <div class="row align-items-center">
          <div class="col-md-2 text-center">
            <i class="bi bi-truck" style="font-size: 4rem;"></i>
          </div>
          <div class="col-md-7">
            <h4 class="mb-2" style="font-size: 1.65rem;"><strong>Productos con Envío a Todo Chile</strong></h4>
            <p class="mb-0" style="font-size: 1.3rem;">Lleva nuestras Flores de Bach y productos a cualquier región del país. Entregas en 2-7 días hábiles.</p>
          </div>
          <div class="col-md-3 text-center">
            <a href="tienda.php" class="btn btn-light btn-lg" style="border-radius: 15px; font-weight: bold; padding: 12px 30px;">
              <i class="bi bi-cart-check"></i> Ir a Tienda
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sección de Testimonios -->
  <section class="testimonios-section mt-5">
    <h2 class="section-title">TESTIMONIOS</h2>
    <p class="text-muted mb-4" style="font-size: 1.35rem; font-weight: 500;">Últimas experiencias de nuestros consultantes con las terapias</p>

    <!-- Formulario para agregar testimonio -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-6">
        <div class="card testimonio-form-card">
          <div class="card-body p-4">
            <h5 class="card-title mb-3 testimonio-form-title">
              <i class="bi bi-chat-heart"></i> Comparte tu Experiencia
            </h5>
            <form id="form-testimonio">
              <div class="mb-3">
                <label for="nombre-testimonio" class="form-label">Tu Nombre <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nombre-testimonio" required
                       placeholder="Ej: María González" maxlength="100" minlength="2">
              </div>
              <div class="mb-3">
                <label for="texto-testimonio" class="form-label">Tu Testimonio <span class="text-danger">*</span></label>
                <textarea class="form-control" id="texto-testimonio" rows="4" required
                          placeholder="Cuéntanos tu experiencia con nuestras terapias..."
                          maxlength="1000" minlength="10"></textarea>
                <small class="text-muted d-block">
                  <span id="contador-caracteres">0</span>/1000 caracteres
                </small>

                <!-- BARRA DE EMOJIS CON "VER MÁS" -->
                <div class="mt-2 text-start emoji-picker">
                  <span class="me-2 text-muted">Agrega emojis:</span>

                  <!-- Fila principal (los más usados) -->
                  <div class="emoji-row">
                    <!-- Caritas / emociones -->
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="😊">😊</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="😁">😁</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🥰">🥰</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="😍">😍</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🤗">🤗</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="😇">😇</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="😌">😌</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🙏">🙏</button>

                    <!-- Corazones -->
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💖">💖</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💜">💜</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💙">💙</button>
                  </div>

                  <!-- Botón ver más / ver menos -->
                  <button type="button" class="btn btn-sm btn-link ps-0 mt-1" id="btn-ver-mas-emojis">
                    Ver más emojis
                  </button>

                  <!-- Fila extra (se muestra/oculta) -->
                  <div class="emoji-row mt-2 d-none" id="emoji-extra">
                    <!-- Más corazones -->
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💗">💗</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💚">💚</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🤍">🤍</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💓">💓</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💞">💞</button>

                    <!-- Luz / espiritual / naturaleza -->
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="✨">✨</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌟">🌟</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="💫">💫</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="☀️">☀️</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌙">🌙</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌈">🌈</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🪽">🪽</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🕊️">🕊️</button>

                    <!-- Flores / naturaleza -->
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌸">🌸</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌺">🌺</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌼">🌼</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌻">🌻</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌹">🌹</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌿">🌿</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🍃">🍃</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary emoji-button" data-emoji="🌊">🌊</button>
                  </div>
                </div>
                <!-- FIN BARRA DE EMOJIS CON "VER MÁS" -->

              </div>
              <button type="submit" class="btn btn-primary w-100 btn-enviar-testimonio">
                <i class="bi bi-send"></i> Enviar Testimonio
              </button>
            </form>
            <div id="mensaje-testimonio" class="mt-3"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Lista de testimonios -->
    <div class="row" id="lista-testimonios">
      <div class="col-12 text-center">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Cargando...</span>
        </div>
        <p class="text-muted mt-2">Cargando testimonios...</p>
      </div>
    </div>
  </section>

  <br/><br/><br/>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/testimonios.js"></script>

<!-- Script para cargar Videos Informativos -->
<script>
async function cargarVideosInformativos() {
    try {
        const response = await fetch('api/videos.php');
        const data = await response.json();

        if (data.success && data.videos.length > 0) {
            mostrarVideos(data.videos);
        } else {
            document.getElementById('videos-container').innerHTML =
                '<div class="col-12 text-center"><p class="text-muted">No hay videos disponibles en este momento</p></div>';
        }
    } catch (error) {
        console.error('Error al cargar videos:', error);
        document.getElementById('videos-container').innerHTML =
            '<div class="col-12 text-center"><p class="text-muted">Error al cargar videos</p></div>';
    }
}

function convertirVideoURL(url) {
    if (!url) return null;

    let videoId = null;

    // YouTube Shorts
    if (url.includes('youtube.com/shorts/')) {
        videoId = url.split('youtube.com/shorts/')[1].split('?')[0];
    }
    // YouTube normal
    else if (url.includes('youtube.com/watch')) {
        const urlParams = new URLSearchParams(url.split('?')[1]);
        videoId = urlParams.get('v');
    } else if (url.includes('youtu.be/')) {
        videoId = url.split('youtu.be/')[1].split('?')[0];
    } else if (url.includes('youtube.com/embed/')) {
        videoId = url.split('embed/')[1].split('?')[0];
    }

    if (videoId) {
        return `https://www.youtube.com/embed/${videoId}`;
    }

    // Vimeo
    if (url.includes('vimeo.com/')) {
        const vimeoId = url.split('vimeo.com/')[1].split('?')[0];
        return `https://player.vimeo.com/video/${vimeoId}`;
    }

    return url;
}

function mostrarVideos(videos) {
    const container = document.getElementById('videos-container');

    // Mostrar solo los 3 primeros videos inicialmente
    const videosIniciales = 3;
    let html = '';

    videos.forEach((video, index) => {
        const embedUrl = convertirVideoURL(video.video_url);
        const descripcion = video.descripcion ? `<p class="video-descripcion">${video.descripcion}</p>` : '';
        const claseOcultar = index >= videosIniciales ? 'video-oculto d-none' : '';

        html += `
            <div class="col-lg-4 col-md-6 mb-4 ${claseOcultar}">
                <div class="video-card">
                    <div class="video-embed-container">
                        <iframe
                            width="100%"
                            height="250"
                            src="${embedUrl}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            loading="lazy">
                        </iframe>
                    </div>
                    <div class="video-info">
                        <h5 class="video-titulo">${video.titulo}</h5>
                        ${descripcion}
                        ${video.categoria !== 'General' ? `<span class="video-categoria">${video.categoria}</span>` : ''}
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;

    // Agregar botón "Mostrar más" si hay más de 3 videos
    if (videos.length > videosIniciales) {
        const btnMostrarMas = `
            <div class="col-12 text-center mt-4">
                <button id="btn-mostrar-mas-videos" class="btn btn-primary btn-lg" style="border-radius: 15px; padding: 12px 40px; font-weight: 600; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);">
                    <i class="bi bi-chevron-down"></i> Mostrar más videos
                </button>
            </div>
        `;
        container.innerHTML += btnMostrarMas;

        // Agregar evento al botón
        const btnElement = document.getElementById('btn-mostrar-mas-videos');
        if (btnElement) {
            btnElement.addEventListener('click', function() {
                const videosOcultos = document.querySelectorAll('.video-oculto');
                const btnContainer = this.parentElement;

                // Remover la clase d-none primero para hacer visible el elemento
                videosOcultos.forEach(video => {
                    video.classList.remove('d-none');
                });

                // Usar setTimeout para permitir que el navegador procese el cambio de display
                setTimeout(() => {
                    videosOcultos.forEach((video, index) => {
                        // Agregar delay progresivo para cada video
                        setTimeout(() => {
                            video.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            video.style.opacity = '1';
                            video.style.transform = 'translateY(0)';
                            video.classList.remove('video-oculto');
                            video.classList.add('video-expandido');
                        }, index * 100);
                    });
                }, 10);

                // Cambiar el botón a "Mostrar menos"
                this.style.transition = 'opacity 0.3s ease';
                this.style.opacity = '0';
                setTimeout(() => {
                    btnContainer.innerHTML = `
                        <button id="btn-mostrar-menos-videos" class="btn btn-primary btn-lg" style="border-radius: 15px; padding: 12px 40px; font-weight: 600; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);">
                            <i class="bi bi-chevron-up"></i> Mostrar menos videos
                        </button>
                    `;

                    const btnMenos = document.getElementById('btn-mostrar-menos-videos');
                    btnMenos.style.opacity = '0';
                    setTimeout(() => {
                        btnMenos.style.transition = 'opacity 0.3s ease';
                        btnMenos.style.opacity = '1';
                    }, 10);

                    // Evento para el botón "Mostrar menos"
                    btnMenos.addEventListener('click', function() {
                        const videosExpandidos = document.querySelectorAll('.video-expandido');

                        // Ocultar videos con animación
                        videosExpandidos.forEach((video, index) => {
                            setTimeout(() => {
                                video.style.opacity = '0';
                                video.style.transform = 'translateY(20px)';
                            }, index * 50);
                        });

                        setTimeout(() => {
                            videosExpandidos.forEach(video => {
                                video.classList.add('d-none');
                                video.classList.remove('video-expandido');
                                video.classList.add('video-oculto');
                            });

                            // Volver al botón "Mostrar más"
                            this.style.opacity = '0';
                            setTimeout(() => {
                                btnContainer.innerHTML = `
                                    <button id="btn-mostrar-mas-videos" class="btn btn-primary btn-lg" style="border-radius: 15px; padding: 12px 40px; font-weight: 600; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);">
                                        <i class="bi bi-chevron-down"></i> Mostrar más videos
                                    </button>
                                `;

                                const nuevoBtn = document.getElementById('btn-mostrar-mas-videos');
                                nuevoBtn.style.opacity = '0';
                                setTimeout(() => {
                                    nuevoBtn.style.transition = 'opacity 0.3s ease';
                                    nuevoBtn.style.opacity = '1';
                                }, 10);

                                // Re-asignar el evento click
                                nuevoBtn.addEventListener('click', arguments.callee.bind(btnElement));

                                // Hacer scroll hacia la sección de videos
                                document.getElementById('videos-informativos').scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }, 300);
                        }, videosExpandidos.length * 50 + 200);
                    });
                }, 300);
            });
        }
    }
}

// Cargar videos al cargar la página
document.addEventListener('DOMContentLoaded', cargarVideosInformativos);
</script>

<!-- Script para insertar emojis en el textarea -->
<script>
(function () {
  const textarea = document.getElementById('texto-testimonio');
  const buttons = document.querySelectorAll('.emoji-button');
  const toggleBtn = document.getElementById('btn-ver-mas-emojis');
  const extraRow = document.getElementById('emoji-extra');

  if (!textarea) return;

  function actualizarContador() {
    const contador = document.getElementById('contador-caracteres');
    if (contador) {
      contador.textContent = textarea.value.length;
    }
  }

  function insertEmoji(emoji) {
    const start = textarea.selectionStart || 0;
    const end = textarea.selectionEnd || 0;
    const text = textarea.value;

    textarea.value = text.slice(0, start) + emoji + text.slice(end);
    const newPos = start + emoji.length;
    textarea.selectionStart = textarea.selectionEnd = newPos;
    textarea.focus();
    actualizarContador();
  }

  // Click en cualquier emoji
  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const emoji = btn.getAttribute('data-emoji') || btn.textContent.trim();
      insertEmoji(emoji);
    });
  });

  // Actualizar contador al escribir (por si el usuario teclea normal)
  textarea.addEventListener('input', actualizarContador);

  // Botón "Ver más / Ver menos emojis"
  if (toggleBtn && extraRow) {
    toggleBtn.addEventListener('click', function () {
      const isHidden = extraRow.classList.contains('d-none');
      if (isHidden) {
        extraRow.classList.remove('d-none');
        toggleBtn.textContent = 'Ver menos emojis';
      } else {
        extraRow.classList.add('d-none');
        toggleBtn.textContent = 'Ver más emojis';
      }
    });
  }
})();
</script>

<?php include "footer.php"; ?>

</body>
</html>
