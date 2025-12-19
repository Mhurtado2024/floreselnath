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
</head>
<body>

<?php include "header.php"; ?>

<main class="container mt-5 text-center">
  <h1>FLORES DE BACH Y TERAPIAS<br/>ENERGÉTICAS ELNATH</h1>
  <p class="lead mb-1">Terapias Complementarias enfocadas a mejorar tu bienestar físico, mental,</p>
  <p class="lead mb-4">emocional y espiritual de forma integral</p>

  <h2 class="mt-4 mb-3">TERAPIAS</h2>

  <div id="terapiasCarousel" class="carousel slide mt-4" data-bs-interval="4000" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <div class="row">
          <div class="col-4">
            <a href="detalle_flores.php"><img src="img/Fbach.png" alt="Flores de Bach" class="d-block mx-auto rounded" style="max-height:200px;" /></a>
            <h5 class="mt-2">FLORES DE BACH</h5>
          </div>
          <div class="col-4">
            <a href="detalle_geometria.php"><img src="img/geometriSagrada.jpg" alt="Geometría Sagrada" class="d-block mx-auto rounded" style="max-height:200px;" /></a>
            <h5 class="mt-2">GEOMETRÍA SAGRADA</h5>
          </div>
          <div class="col-4">
            <a href="detalle_reiki.php"><img src="img/reiki.png" alt="Reiki" class="d-block mx-auto rounded" style="max-height:200px;" /></a>
            <h5 class="mt-2">REIKI</h5>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row">
          <div class="col-4">
            <a href="detalle_cruzankh.php"><img src="img/cruzAnkh.png" alt="Cruz de Ankh" class="d-block mx-auto rounded" style="max-height:200px;" /></a>
            <h5 class="mt-2">CRUZ DE ANKH</h5>
          </div>
          <div class="col-4">
            <a href="detalle_bio.php"><img src="img/BIO.png" alt="Biomagnetismo" class="d-block mx-auto rounded" style="max-height:200px;" /></a>
            <h5 class="mt-2">BIOMAGNETISMO</h5>
          </div>
          <div class="col-4">
            <a href="detalle_tameana.php"><img src="img/Tameana.png" alt="Tameana" class="d-block mx-auto rounded" style="max-height:200px;" /></a>
            <h5 class="mt-2">TAMEANA</h5>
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
