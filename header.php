<?php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calcular cantidad de items en el carrito
$cantidadCarrito = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cantidadCarrito += $item['cantidad'];
    }
}
?>

<header class="header-custom">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <!-- Logo y nombre -->
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="img/logo3.png" alt="Flores Elnath Logo" class="header-logo me-2">
        <span class="brand-text">FLORES ELNATH</span>
      </a>

      <!-- Banner de envíos animado -->
      <div class="shipping-banner d-none d-lg-block">
        <div class="shipping-content">
          <span class="shipping-text">Productos con envío a todo Chile</span>
          <i class="bi bi-truck"></i>
          <span class="shipping-text">Productos con envío a todo Chile</span>
          <i class="bi bi-box-seam"></i>
          <span class="shipping-text">Productos con envío a todo Chile</span>
          <i class="bi bi-truck"></i>
          <span class="shipping-text">Productos con envío a todo Chile</span>
          <i class="bi bi-box-seam"></i>
        </div>
      </div>

      <!-- Botón hamburguesa para móviles -->
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menú de navegación -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link" href="index.php">
              <i class="bi bi-house-door"></i> Inicio
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="tienda.php">
              <i class="bi bi-shop"></i> Tienda
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="terapias.php">
              <i class="bi bi-calendar-check"></i> Terapias
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contacto.php">
              <i class="bi bi-envelope"></i> Contacto
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link cart-link" href="carrito.php">
              <i class="bi bi-cart3"></i> Carrito
              <?php if ($cantidadCarrito > 0): ?>
                <span class="cart-badge"><?php echo $cantidadCarrito; ?></span>
              <?php endif; ?>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

<style>
.header-custom {
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  position: sticky;
  top: 0;
  z-index: 1000;
  backdrop-filter: blur(10px);
}

.header-custom .navbar {
  position: relative;
}

/* Banner de envíos animado */
.shipping-banner {
  position: absolute;
  left: 250px;
  right: 570px;
  top: 50%;
  transform: translateY(-50%);
  overflow: hidden;
  z-index: 0;
  pointer-events: none;
}

.shipping-content {
  display: flex;
  align-items: center;
  white-space: nowrap;
  gap: 25px;
  animation: scrollShipping 20s linear infinite;
  padding-left: 100%;
}

.shipping-text {
  font-size: 1rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  color: white;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
  padding: 0 15px;
}

.shipping-banner i {
  font-size: 1.3rem;
  color: #FFD700;
  animation: bounceIcon 2s infinite;
  filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.5));
}

@keyframes scrollShipping {
  from {
    transform: translateX(0);
  }
  to {
    transform: translateX(-100%);
  }
}

@keyframes bounceIcon {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-4px);
  }
}

.shipping-banner:hover .shipping-content {
  animation-play-state: paused;
}

.header-logo {
  width: 50px;
  height: 50px;
  object-fit: contain;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
  transition: transform 0.3s ease;
}

.navbar-brand:hover .header-logo {
  transform: rotate(360deg) scale(1.1);
}

.brand-text {
  font-family: 'Dancing Script', cursive;
  font-size: 1.5rem;
  font-weight: bold;
  color: white;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
  letter-spacing: 1px;
}

.navbar-brand {
  position: relative;
  z-index: 10;
}

.navbar-nav .nav-link {
  color: white !important;
  font-size: 1.1rem;
  font-weight: 500;
  padding: 0.5rem 1rem !important;
  margin: 0 0.25rem;
  border-radius: 8px;
  transition: all 0.3s ease;
  position: relative;
  z-index: 10;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

.navbar-nav .nav-link i {
  margin-right: 0.3rem;
}

.navbar-nav .nav-link:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: translateY(-2px);
}

.navbar-nav .nav-link::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 0;
  height: 2px;
  background: white;
  transition: width 0.3s ease;
}

.navbar-nav .nav-link:hover::after {
  width: 80%;
}

.cart-link {
  position: relative;
}

.cart-badge {
  position: absolute;
  top: 0;
  right: 0;
  background: #ff4757;
  color: white;
  font-size: 0.7rem;
  font-weight: bold;
  padding: 0.2rem 0.4rem;
  border-radius: 10px;
  min-width: 18px;
  text-align: center;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
}

.navbar-toggler {
  padding: 0.5rem;
  font-size: 1.5rem;
}

.navbar-toggler:focus {
  box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.3);
}

/* Responsive */
@media (max-width: 991px) {
  .brand-text {
    font-size: 1.2rem;
  }

  .header-logo {
    width: 40px;
    height: 40px;
  }

  .navbar-nav {
    padding-top: 1rem;
  }

  .navbar-nav .nav-link {
    margin: 0.25rem 0;
    text-align: center;
  }
}

@media (max-width: 576px) {
  .brand-text {
    font-size: 1rem;
  }

  .header-logo {
    width: 35px;
    height: 35px;
  }

  .navbar-nav .nav-link {
    font-size: 1rem;
  }
}
</style>
