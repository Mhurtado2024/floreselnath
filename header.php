<?php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calcular cantidad de items en el carrito
$cantidadCarrito = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        // Manejar tanto productos como talleres
        if (isset($item['tipo']) && $item['tipo'] === 'taller') {
            $cantidadCarrito += $item['cantidad'] ?? 0;
        } else {
            $cantidadCarrito += $item['cantidad_items'] ?? 0;
        }
    }
}
?>

<header class="header-custom">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <!-- Logo y nombre -->
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="img/logo3.png" alt="Terapias Elnath Logo" class="header-logo me-2">
        <span class="brand-text">TERAPIAS ELNATH</span>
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
            <a class="nav-link" href="talleres.php">
              <i class="bi bi-book"></i> Talleres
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

<!-- Header Styles -->
<link rel="stylesheet" href="css/global/header.css">
