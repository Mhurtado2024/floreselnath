<?php
// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: index.php');
    exit;
}

// Determinar la página actual para resaltar en el menú
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Panel de Administración' ?> - Terapias Elnath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }

        .navbar-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .navbar-title {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            margin: 0;
        }

        .admin-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .nav-tabs .nav-link {
            color: #667eea;
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            border-bottom-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }

        .nav-tabs .nav-link.active {
            color: #764ba2;
            border-bottom-color: #764ba2;
            background: white;
            font-weight: 700;
        }

        .admin-header {
            background: linear-gradient(135deg, #4a5d23 0%, #6b8e23 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            border-radius: 10px;
        }

        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-radius: 15px;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            border-color: white;
        }
    </style>
    <?php if (isset($extra_styles)): ?>
        <?= $extra_styles ?>
    <?php endif; ?>
</head>
<body>

<!-- Navbar superior -->
<nav class="navbar-admin">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center w-100">
            <h1 class="navbar-title">Terapias Complementarias Elnath</h1>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    <i class="bi bi-person-circle"></i>
                    <?= htmlspecialchars($_SESSION['admin_nombre'] ?? $_SESSION['admin_username']) ?>
                </span>
                <a href="../index.php" class="btn btn-sm btn-light" target="_blank">
                    <i class="bi bi-house"></i> Ver Sitio
                </a>
                <a href="logout.php" class="btn btn-sm btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="admin-container">
    <!-- Navegación por menú -->
    <ul class="nav nav-tabs mb-4" id="adminTabs">
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'pedidos.php' ? 'active' : '' ?>" href="pedidos.php">
                <i class="bi bi-cart-check"></i> Pedidos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'clientes.php' ? 'active' : '' ?>" href="clientes.php">
                <i class="bi bi-people"></i> Clientes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'visitas.php' ? 'active' : '' ?>" href="visitas.php">
                <i class="bi bi-eye"></i> Visitas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'productos.php' ? 'active' : '' ?>" href="productos.php">
                <i class="bi bi-box"></i> Productos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'tienda.php' ? 'active' : '' ?>" href="tienda.php">
                <i class="bi bi-shop"></i> Tienda
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'terapias.php' ? 'active' : '' ?>" href="terapias.php">
                <i class="bi bi-heart-pulse"></i> Terapias
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'talleres.php' ? 'active' : '' ?>" href="talleres.php">
                <i class="bi bi-clipboard-check"></i> Talleres
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'carrusel.php' ? 'active' : '' ?>" href="carrusel.php">
                <i class="bi bi-images"></i> Carrusel
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'cupones.php' ? 'active' : '' ?>" href="cupones.php">
                <i class="bi bi-tag"></i> Cupones
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'testimonios.php' ? 'active' : '' ?>" href="testimonios.php">
                <i class="bi bi-chat-quote"></i> Testimonios
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'videos.php' ? 'active' : '' ?>" href="videos.php">
                <i class="bi bi-play-circle"></i> Videos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'usuarios.php' ? 'active' : '' ?>" href="usuarios.php">
                <i class="bi bi-person-gear"></i> Usuarios
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_page == 'backup.php' ? 'active' : '' ?>" href="backup.php">
                <i class="bi bi-database"></i> Backup
            </a>
        </li>
    </ul>

    <!-- Contenido de la página -->
