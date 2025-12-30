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
  <!-- Top Bar: Logo, Buscador, Usuario y Carrito -->
  <div class="top-bar">
    <div class="container-fluid">
      <div class="row align-items-center">
        <!-- Logo -->
        <div class="col-6 col-md-3">
          <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="img/logo3.png" alt="Terapias Elnath Logo" class="header-logo me-2">
            <span class="brand-text d-none d-md-inline">TERAPIAS ELNATH</span>
          </a>
        </div>

        <!-- Buscador -->
        <div class="col-12 col-md-5 order-3 order-md-2 mt-2 mt-md-0">
          <form action="busqueda.php" method="GET" class="search-form">
            <div class="input-group">
              <input type="text" name="q" class="form-control search-input" placeholder="Buscar productos, terapias, talleres..." required>
              <button class="btn btn-search" type="submit">
                <i class="bi bi-search"></i>
              </button>
            </div>
          </form>
        </div>

        <!-- Usuario y Carrito -->
        <div class="col-6 col-md-4 order-2 order-md-3">
          <div class="d-flex justify-content-end align-items-center gap-2">
            <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
              <!-- Usuario logueado -->
              <div class="dropdown">
                <button class="btn btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown">
                  <i class="bi bi-person-circle"></i>
                  <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="mi-cuenta.php"><i class="bi bi-person"></i> Mi Cuenta</a></li>
                  <li><a class="dropdown-item" href="mis-pedidos.php"><i class="bi bi-box"></i> Mis Pedidos</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                </ul>
              </div>
            <?php else: ?>
              <!-- No logueado -->
              <a href="login.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-in-right"></i>
                <span class="d-none d-md-inline">Iniciar Sesión</span>
              </a>
              <a href="registro.php" class="btn btn-light btn-sm">
                <i class="bi bi-person-plus"></i>
                <span class="d-none d-md-inline">Registrarse</span>
              </a>
            <?php endif; ?>

            <!-- Carrito -->
            <a class="btn btn-cart position-relative" href="carrito.php">
              <i class="bi bi-cart3"></i>
              <?php if ($cantidadCarrito > 0): ?>
                <span class="cart-badge-new"><?php echo $cantidadCarrito; ?></span>
              <?php endif; ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Banner de envíos -->
  <div class="shipping-banner-container d-none d-lg-block">
    <div class="shipping-banner">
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
  </div>
</header>

<!-- Menú de navegación (ahora en el body) -->
<nav class="main-nav sticky-top">
  <div class="container-fluid">
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
      <i class="bi bi-list"></i> Menú
    </button>

    <div class="collapse navbar-collapse" id="mainMenu">
      <ul class="nav-menu">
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
      </ul>
    </div>
  </div>
</nav>

<!-- Header Styles -->
<link rel="stylesheet" href="css/global/header.css">
