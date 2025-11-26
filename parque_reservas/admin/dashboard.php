<?php
// admin/dashboard.php
session_start();
// La seguridad y la conexión están en el header, pero la verificación inicial es necesaria aquí.

// --- Bloque de Seguridad Admin ---
if (!isset($_SESSION['rol_nombre']) || $_SESSION['rol_nombre'] != 'Administrador') {
    header("Location: ../vistas/login.php");
    exit();
}
// Fin de la seguridad
?>
<?php include '../includes/header.php'; ?>

<div class="container mt-5">
    <h2>👑 Dashboard de Administración</h2>
    <p class="lead">Bienvenido, **<?php echo htmlspecialchars($_SESSION['rol_nombre']); ?>**. Utiliza este panel para gestionar las reservas y los recursos del parque.</p>

    <div class="row mt-5">
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Gestión de Reservas</h5>
                    <p class="card-text">Revisa, filtra y gestiona todas las reservas realizadas por los clientes.</p>
                    <a href="gestionar_reservas.php" class="btn btn-primary w-100">Ver Reservas</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Gestión de Atracciones</h5>
                    <p class="card-text">Añade, edita o elimina las atracciones disponibles en el parque.</p>
                    <a href="gestionar_atracciones.php" class="btn btn-success w-100">Gestionar Atracciones</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Gestión de Servicios</h5>
                    <p class="card-text">Administra los servicios adicionales (comida, souvenirs, etc.).</p>
                    <a href="gestionar_servicios.php" class="btn btn-info w-100">Gestionar Servicios</a>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>