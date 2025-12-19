<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"/>
<title>Flores Elnath - Terapias Complementarias y Flores de Bach</title>
<meta name="description" content="Terapias Complementarias enfocadas a mejorar tu bienestar físico, mental, emocional y espiritual. Flores de Bach, Reiki, Geometría Sagrada y más."/>
<meta name="keywords" content="flores de bach, reiki, geometría sagrada, biomagnetismo, tameana, cruz de ankh, terapias alternativas, chile"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="css/styles.css" rel="stylesheet"/>
<style>
  /* El fondo ya está definido en styles.css, no lo sobreescribimos */

  /* Sobrescribir estilos del h1 del styles.css que agrega el fondo gris */
  main h1 {
    background: none !important;
    background-color: transparent !important;
    background-image: none !important;
    padding: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    display: inline !important;
  }

  .section-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #4a5d23 !important;
    margin: 50px 0 40px 0;
    position: relative;
    display: inline-block;
    text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9),
                 0 0 8px rgba(255, 255, 255, 0.7),
                 0 0 12px rgba(255, 255, 255, 0.5) !important;
    background: none !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: #4a5d23 !important;
    background-clip: unset !important;
  }

  .section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: #4a5d23;
    border-radius: 2px;
    box-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9);
  }

  .terapia-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
  }

  .terapia-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    transform: scaleX(0);
    transition: transform 0.4s ease;
  }

  .terapia-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.25);
    border-color: rgba(102, 126, 234, 0.3);
  }

  .terapia-card:hover::before {
    transform: scaleX(1);
  }

  .imagen-marco {
    position: relative;
    width: 100%;
    aspect-ratio: 4/3;
    border-radius: 15px;
    overflow: hidden;
    background: linear-gradient(135deg, #f5f7fa 0%, #e8eaf6 100%);
    padding: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
  }

  .imagen-marco::before {
    content: '';
    position: absolute;
    top: 5px;
    left: 5px;
    right: 5px;
    bottom: 5px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 10px;
    pointer-events: none;
  }

  .imagen-marco img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.4s ease;
  }

  .terapia-card:hover .imagen-marco img {
    transform: scale(1.05);
  }

  .terapia-card h5 {
    font-weight: 800;
    color: #000000 !important;
    margin-top: 15px;
    font-size: 1.3rem;
    letter-spacing: 0.5px;
    text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9),
                 0 0 8px rgba(255, 255, 255, 0.7),
                 0 0 12px rgba(255, 255, 255, 0.5) !important;
    background: none !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: #000000 !important;
    background-clip: unset !important;
    filter: none !important;
  }

  .carousel-control-prev,
  .carousel-control-next {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.8;
    transition: all 0.3s ease;
  }

  .carousel-control-prev:hover,
  .carousel-control-next:hover {
    opacity: 1;
    transform: translateY(-50%) scale(1.1);
  }

  .carousel-control-prev {
    left: -70px;
  }

  .carousel-control-next {
    right: -70px;
  }

  .carousel-inner {
    padding: 20px 0;
  }

  @media (max-width: 768px) {
    .hero-section h1 {
      font-size: 2rem;
    }

    .carousel-control-prev {
      left: -30px;
    }

    .carousel-control-next {
      right: -30px;
    }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<main class="container mt-5 text-center">
  <div style="margin-bottom: 20px; margin-top: -20px;">
    <img src="img/logo3.png" alt="Logo Flores Elnath" style="height: 218px; filter: drop-shadow(3px 3px 8px rgba(0, 0, 0, 0.3)); margin-bottom: 20px;">
  </div>
  <h1 style="color: #000000 !important; font-weight: 800; font-size: 3.36rem; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8), 0 0 10px rgba(255, 255, 255, 0.6);">FLORES DE BACH<br/>Y TERAPIAS COMPLEMENTARIAS ELNATH</h1>
  <br/>
  <br/>
  <p class="lead mb-1" style="color: #1e3a8a !important; font-size: 2.34rem !important; text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9), 0 0 8px rgba(255, 255, 255, 0.7);">Terapias Complementarias enfocadas a mejorar tu bienestar físico, mental,</p>
  <p class="lead mb-4" style="color: #1e3a8a !important; font-size: 2.34rem !important; text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9), 0 0 8px rgba(255, 255, 255, 0.7);">emocional y espiritual de forma integral</p>

  <h2 class="section-title">TERAPIAS</h2>

  <div id="terapiasCarousel" class="carousel slide mt-5" data-bs-interval="4000" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6">
            <div class="terapia-card">
              <a href="detalle_flores.php" class="text-decoration-none">
                <div class="imagen-marco">
                  <img src="img/carrusel/flores de bach.png" alt="Flores de Bach" />
                </div>
                <h5>FLORES DE BACH</h5>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="terapia-card">
              <a href="detalle_geometria.php" class="text-decoration-none">
                <div class="imagen-marco">
                  <img src="img/carrusel/geometria sagrada.png" alt="Geometría Sagrada" />
                </div>
                <h5>GEOMETRÍA SAGRADA</h5>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="terapia-card">
              <a href="detalle_reiki.php" class="text-decoration-none">
                <div class="imagen-marco">
                  <img src="img/carrusel/reiki.png" alt="Reiki" />
                </div>
                <h5>REIKI</h5>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6">
            <div class="terapia-card">
              <a href="detalle_cruzankh.php" class="text-decoration-none">
                <div class="imagen-marco">
                  <img src="img/carrusel/cruz de ankh.png" alt="Cruz de Ankh" />
                </div>
                <h5>CRUZ DE ANKH</h5>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="terapia-card">
              <a href="detalle_bio.php" class="text-decoration-none">
                <div class="imagen-marco">
                  <img src="img/carrusel/biomagnetismo.png" alt="Biomagnetismo" />
                </div>
                <h5>BIOMAGNETISMO</h5>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="terapia-card">
              <a href="detalle_tameana.php" class="text-decoration-none">
                <div class="imagen-marco">
                  <img src="img/carrusel/tameana.png" alt="Tameana" />
                </div>
                <h5>TAMEANA</h5>
              </a>
            </div>
          </div>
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

  <br/><br/><br/>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include "footer.php"; ?>

</body>
</html>
