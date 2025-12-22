<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8"/>
<title>Flores de Bach - Flores Elnath</title>
<meta name="description" content="Descubre las Flores de Bach, esencias florales para tratar estados emocionales. Método reconocido por la OMS."/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
<link href="css/styles.css" rel="stylesheet"/>
<style>
  /* Estilos del carrusel (mismo estilo que index.php) */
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
    .carousel-control-prev {
      left: -30px;
    }

    .carousel-control-next {
      right: -30px;
    }
  }

  /* Estilos del marco de imagen (mismo estilo que index.php) */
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

  .imagen-marco:hover img {
    transform: scale(1.05);
  }
</style>
</head>

<body class="p-4" style="background: url('img/flores/fondo.jpg') no-repeat center center fixed; background-size: cover;">

<?php include "header.php"; ?>

<main class="container mt-4 text-center">
  <div class="container">

    <h1 class="mb-4">Flores de Bach</h1>

    <p class="parrafos">Son un conjunto de esencias florales que tratan todo tipo de estados emocionales. Método reconocido por la OMS. Estudiado por el doctor Edward Bach.
      Pueden ser utilizados en niños y niñas, adultos, embarazadas, mascotas. No tienen contraindicaciones, ni efectos secundarios.
      El tiempo que tardan en hacer efecto varía de persona a persona, pueden ser semanas o meses. El tiempo de tratamiento puede durar meses o ser indefinido.
    </p><br/>

    <div id="floresCarousel" class="carousel slide mt-4" data-bs-interval="3000" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="row">
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores1.jpg" alt="Flores de Bach">
              </div>
            </div>
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores2.jpg" alt="Flores de Bach">
              </div>
            </div>
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores3.jpg" alt="Flores de Bach">
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <div class="row">
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores4.jpg" alt="Flores de Bach">
              </div>
            </div>
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores5.jpg" alt="Flores de Bach">
              </div>
            </div>
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores6.1.jpg" alt="Flores de Bach">
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <div class="row">
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores7.jpg" alt="Flores de Bach">
              </div>
            </div>
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores8.jpg" alt="Flores de Bach">
              </div>
            </div>
            <div class="col-4">
              <div class="imagen-marco">
                <img src="img/flores/flores9.jpg" alt="Flores de Bach">
              </div>
            </div>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#floresCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#floresCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>

    <h2 class="mt-5 mb-4 text-white fw-bold text-center">Beneficios de la Terapia</h2><br/>

    <div class="benefits-timeline">
      <div class="benefit-item">
        <div class="benefit-icon">🌸</div>
        <div>Equilibrio emocional</div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">🌿</div>
        <div>Reducción del estrés y la ansiedad</div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">😴</div>
        <div>Mejora del sueño</div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">🧠</div>
        <div>Mayor concentración y claridad mental</div>
      </div>
      <div class="benefit-item">
        <div class="benefit-icon">💪</div>
        <div>Fortalecimiento de la autoestima</div>
      </div>
    </div>
    <br/>

    <h2 class="mt-5 mb-4 text-white fw-bold text-center">Productos</h2><br/>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
      <div class="col">
        <div class="card text-center bg-dark bg-opacity-50 text-white h-100">
          <img src="img/producto1.png" class="card-img-top" alt="Flores de bach para uso general"/>
          <div class="card-body">
            <h5 class="card-title"><a href="tienda.php" class="text-white text-decoration-none">Flores de bach para uso general</a></h5>
            <p class="card-text">Valor x unidad: $10.000<br>Valor x 2 unidades: $15.000<br>Valor x 3 unidades: $20.000</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center bg-dark bg-opacity-50 text-white h-100">
          <img src="img/producto2.png" class="card-img-top" alt="Flores de bach según sello astrológico"/>
          <div class="card-body">
            <h5 class="card-title"><a href="tienda.php" class="text-white text-decoration-none">Flores de bach según sello astrológico</a></h5>
            <p class="card-text">Valor x unidad: $10.000<br>Valor x 2 unidades: $15.000<br>Valor x 3 unidades: $20.000</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center bg-dark bg-opacity-50 text-white h-100">
          <img src="img/producto3.png" class="card-img-top" alt="Crema corporal 100ml a base de flores"/>
          <div class="card-body">
            <h5 class="card-title"><a href="tienda.php" class="text-white text-decoration-none">Crema corporal 100ml a base de flores</a></h5>
            <p class="card-text">Valor x unidad: $10.000<br>Valor x 2 unidades: $15.000<br>Valor x 3 unidades: $20.000</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card text-center bg-dark bg-opacity-50 text-white h-100">
          <img src="img/producto4.png" class="card-img-top" alt="Crema facial 50ml a base de flores"/>
          <div class="card-body">
            <h5 class="card-title"><a href="tienda.php" class="text-white text-decoration-none">Crema facial 50ml a base de flores</a></h5>
            <p class="card-text">Valor x unidad: $10.000<br>Valor x 2 unidades: $15.000<br>Valor x 3 unidades: $20.000</p>
          </div>
        </div>
      </div>
    </div>
    <br/>
    <br/>

    <a href="index.php" class="btn btn-primary mt-3">Volver al inicio</a>
  </div>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include "footer.php"; ?>

</body>
</html>
