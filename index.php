<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"/>
<title>Flores Elnath - Terapias Complementarias y Flores de Bach</title>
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

<?php include "header.php"; ?>

<main class="container mt-5 text-center">
  <!-- Logo -->
  <div class="logo-container">
    <img src="img/logo3.png" alt="Logo Flores Elnath" class="logo-main">
  </div>

  <!-- Título Principal -->
  <h1 class="titulo-principal">
    FLORES DE BACH<br/>
    Y TERAPIAS COMPLEMENTARIAS ELNATH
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
                <small class="text-muted">
                  <span id="contador-caracteres">0</span>/1000 caracteres
                </small>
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

<?php include "footer.php"; ?>

</body>
</html>
