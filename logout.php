<?php
require_once 'config/session.php';

// Destruir todas las variables de sesión relacionadas con el usuario
unset($_SESSION['user_logged_in']);
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);

// Mantener el carrito si existe
$carrito = $_SESSION['carrito'] ?? [];

// Destruir la sesión completamente
session_destroy();

// Iniciar nueva sesión y restaurar el carrito
session_start();
if (!empty($carrito)) {
    $_SESSION['carrito'] = $carrito;
}

// Redirigir al inicio
header('Location: index.php?logout=exitoso');
exit;
?>
