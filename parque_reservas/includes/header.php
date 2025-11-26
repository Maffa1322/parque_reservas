<?php
// includes/header.php

// 1. GESTIÓN DE SESIÓN
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. LÓGICA DE PREFIJO DE RUTA
// Detecta si el archivo que incluye el header está en la carpeta 'admin' o 'vistas'
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$base_prefix = ($current_dir == 'admin' || $current_dir == 'vistas') ? '../' : './';

// 3. INCLUSIÓN DE CONEXIÓN
// Incluimos la conexión solo una vez
include_once $base_prefix . 'includes/conexion.php'; 

// 4. VARIABLES DE SESIÓN Y ROL
$is_logged_in = isset($_SESSION['usuario_id']);
$is_admin = $is_logged_in && isset($_SESSION['rol_nombre']) && $_SESSION['rol_nombre'] == 'Administrador';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parque de Atracciones - Sistema de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base_prefix; ?>css/estilos.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base_prefix; ?>vistas/index.php">🎢 Parque Central</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if ($is_admin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_prefix; ?>admin/dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_prefix; ?>admin/gestionar_atracciones.php">Atracciones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_prefix; ?>admin/gestionar_reservas.php">Reservas</a>
                    </li>
                <?php elseif ($is_logged_in): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_prefix; ?>vistas/reservar.php">Reservar Entradas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_prefix; ?>vistas/mis_reservas.php">Mis Reservas</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto">
                <?php if ($is_logged_in): ?>
                    <li class="nav-item">
                        <a class="btn btn-danger" href="<?php echo $base_prefix; ?>vistas/logout.php">Cerrar Sesión</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light me-2" href="<?php echo $base_prefix; ?>vistas/login.php">Iniciar Sesión</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-success" href="<?php echo $base_prefix; ?>vistas/registro.php">Regístrate</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>