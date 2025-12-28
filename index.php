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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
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
  <!-- Logo -->
  <div class="logo-container">
    <img src="img/logo3.png" alt="Logo Terapias Elnath" class="logo-main">
  </div>

  <!-- Título Principal -->
  <h1 class="titulo-principal">
    TERAPIAS COMPLEMENTARIAS<br/>
    ELNATH
  </h1>

  <!-- Subtítulo -->
  <p class="subtitulo-principal">
    Terapias Complementarias enfocadas en mejorar tu bienestar físico, mental,
  </p>
  <p class="subtitulo-principal mb-5">
    emocional y espiritual de forma integral
  </p>  

  <!-- Sección Terapias -->
  <h2 class="section-title">TERAPIAS</h2>
  <p class="location-text text-center">
    <i class="bi bi-geo-alt-fill"></i> Quilpué, Región de Valparaíso
  </p>



  <div id="terapiasCarousel" class="carousel slide mt-5" data-bs-interval="4000" data-bs-ride="carousel">
    <div class="carousel-inner">
      <!-- Slide 1 -->
      <div class="carousel-item active">
        <div class="row justify-content-center">
          <?php
          $terapias1 = [
            ['url' => 'detalle_flores.php', 'img' => 'flores de bach.png', 'alt' => 'Flores de Bach', 'titulo' => 'FLORES DE BACH'],
            ['url' => 'detalle_geometria.php', 'img' => 'geometria sagrada.png', 'alt' => 'Geometría Sagrada', 'titulo' => 'GEOMETRÍA SAGRADA'],
            ['url' => 'detalle_reiki.php', 'img' => 'reiki.png', 'alt' => 'Reiki', 'titulo' => 'REIKI']
          ];

          foreach ($terapias1 as $terapia) {
            echo '<div class="col-lg-4 col-md-6">
                    <div class="terapia-card">
                      <a href="' . $terapia['url'] . '" class="text-decoration-none">
                        <div class="imagen-marco">
                          <img src="img/carrusel/' . $terapia['img'] . '" alt="' . $terapia['alt'] . '" />
                        </div>
                        <h5>' . $terapia['titulo'] . '</h5>
                      </a>
                    </div>
                  </div>';
          }
          ?>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <div class="row justify-content-center">
          <?php
          $terapias2 = [
            ['url' => 'detalle_cruzankh.php', 'img' => 'cruz de ankh.png', 'alt' => 'Cruz de Ankh', 'titulo' => 'CRUZ DE ANKH'],
            ['url' => 'detalle_bio.php', 'img' => 'biomagnetismo.png', 'alt' => 'Biomagnetismo', 'titulo' => 'BIOMAGNETISMO'],
            ['url' => 'detalle_tameana.php', 'img' => 'tameana.png', 'alt' => 'Tameana', 'titulo' => 'TAMEANA']
          ];

          foreach ($terapias2 as $terapia) {
            echo '<div class="col-lg-4 col-md-6">
                    <div class="terapia-card">
                      <a href="' . $terapia['url'] . '" class="text-decoration-none">
                        <div class="imagen-marco">
                          <img src="img/carrusel/' . $terapia['img'] . '" alt="' . $terapia['alt'] . '" />
                        </div>
                        <h5>' . $terapia['titulo'] . '</h5>
                      </a>
                    </div>
                  </div>';
          }
          ?>
        </div>
      </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#terapiasCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Anterior</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#terapiasCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Siguiente</span>
    </button>
  </div>

    <!-- Sección Videos Informativos -->
  <section id="videos-informativos" class="mb-5">
    <h2 class="section-title">VIDEOS INFORMATIVOS</h2>
    <p class="text-center text-muted mb-4">Conoce más sobre nuestras terapias y tratamientos</p>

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
            <h4 class="mb-2"><strong>Productos con Envío a Todo Chile</strong></h4>
            <p class="mb-0" style="font-size: 1.1rem;">Lleva nuestras Flores de Bach y productos a cualquier región del país. Entregas en 2-7 días hábiles.</p>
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
    <p class="text-muted mb-4">Experiencias de nuestros clientes con las terapias</p>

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
    let html = '';

    videos.forEach(video => {
        const embedUrl = convertirVideoURL(video.video_url);
        const descripcion = video.descripcion ? `<p class="video-descripcion">${video.descripcion}</p>` : '';

        html += `
            <div class="col-lg-4 col-md-6 mb-4">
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
