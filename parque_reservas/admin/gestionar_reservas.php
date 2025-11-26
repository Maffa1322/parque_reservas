<?php
// admin/gestionar_reservas.php
session_start();
include '../includes/conexion.php'; 

// --- Bloque de Seguridad Admin ---
// Redirige si el usuario no es Administrador o no está logueado
if (!isset($_SESSION['rol_nombre']) || $_SESSION['rol_nombre'] != 'Administrador') {
    header("Location: ../vistas/login.php");
    exit();
}

$mensaje_estado = '';
$reservas = [];

try {
    // Consulta principal: Obtiene las reservas y el nombre del cliente
    $sql_reservas = "
        SELECT 
            r.id AS reserva_id,
            r.fecha,
            r.hora,
            c.nombre AS cliente_nombre,
            c.correo AS cliente_correo
        FROM reservas r
        JOIN clientes c ON r.cliente_id = c.id
        ORDER BY r.fecha DESC, r.hora DESC
    ";
    $stmt_reservas = $pdo->query($sql_reservas);
    $reservas = $stmt_reservas->fetchAll(PDO::FETCH_ASSOC);

    // Consulta de apoyo: Obtener detalles de atracciones por reserva
    $sql_atracciones = "
        SELECT 
            ra.reserva_id,
            a.nombre,
            a.precio
        FROM reserva_atraccion ra
        JOIN atracciones a ON ra.atraccion_id = a.id
    ";
    $stmt_atracciones = $pdo->query($sql_atracciones);
    $detalles_atracciones = $stmt_atracciones->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);

    // Consulta de apoyo: Obtener detalles de servicios por reserva
    $sql_servicios = "
        SELECT 
            rs.reserva_id,
            s.nombre,
            s.precio
        FROM reserva_servicio rs
        JOIN servicios s ON rs.servicio_id = s.id
    ";
    $stmt_servicios = $pdo->query($sql_servicios);
    $detalles_servicios = $stmt_servicios->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $mensaje_estado = "<div class='alert alert-danger'>Error al cargar las reservas: " . $e->getMessage() . "</div>";
}

include '../includes/header.php';
?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🗓️ Gestión de Todas las Reservas</h2>
        <a href="dashboard.php" class="btn btn-secondary">← Volver al Dashboard</a>
    </div>

    <?php echo $mensaje_estado; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Fecha / Hora</th>
                    <th>Cliente</th>
                    <th>Atracciones Reservadas</th>
                    <th>Servicios Reservados</th>
                    </tr>
            </thead>
            <tbody>
                <?php if (count($reservas) > 0): ?>
                    <?php foreach ($reservas as $reserva): 
                        $reserva_id = $reserva['reserva_id'];
                        $atracciones = isset($detalles_atracciones[$reserva_id]) ? $detalles_atracciones[$reserva_id] : [];
                        $servicios = isset($detalles_servicios[$reserva_id]) ? $detalles_servicios[$reserva_id] : [];
                        $total = 0;
                    ?>
                        <tr>
                            <td><?php echo $reserva['reserva_id']; ?></td>
                            <td>
                                <strong><?php echo date('d/m/Y', strtotime($reserva['fecha'])); ?></strong><br>
                                <?php echo date('H:i', strtotime($reserva['hora'])); ?> hrs
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($reserva['cliente_nombre']); ?></strong><br>
                                <small><?php echo htmlspecialchars($reserva['cliente_correo']); ?></small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($atracciones as $atrac): 
                                        $total += $atrac['precio']; ?>
                                        <li><?php echo htmlspecialchars($atrac['nombre']); ?> ($<?php echo number_format($atrac['precio'], 2); ?>)</li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($servicios as $serv): 
                                        $total += $serv['precio']; ?>
                                        <li><?php echo htmlspecialchars($serv['nombre']); ?> ($<?php echo number_format($serv['precio'], 2); ?>)</li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No hay reservas registradas en el sistema.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>