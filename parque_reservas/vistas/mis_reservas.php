<?php
// vistas/mis_reservas.php
session_start();
include '../includes/conexion.php'; 

// --- Bloque de Seguridad Cliente ---
// Redirige si el usuario no está logueado o si es Administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_nombre'] == 'Administrador') {
    header("Location: login.php");
    exit();
}

$cliente_id = $_SESSION['usuario_id'];
$mensaje_estado = '';
$reservas = [];

try {
    // Consulta principal: Obtiene SÓLO las reservas del cliente logueado
    $sql_reservas = "
        SELECT 
            r.id AS reserva_id,
            r.fecha,
            r.hora
        FROM reservas r
        WHERE r.cliente_id = ? 
        ORDER BY r.fecha DESC, r.hora DESC
    ";
    $stmt_reservas = $pdo->prepare($sql_reservas);
    $stmt_reservas->execute([$cliente_id]);
    $reservas = $stmt_reservas->fetchAll(PDO::FETCH_ASSOC);

    // Consulta de apoyo: Obtener detalles de atracciones por reserva
    // No necesitamos filtrar por cliente_id aquí, ya que la consulta principal ya filtró los IDs de reserva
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
    $mensaje_estado = "<div class='alert alert-danger'>Error al cargar el historial: " . $e->getMessage() . "</div>";
}

include '../includes/header.php';
?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🏷️ Mis Reservas</h2>
        <a href="reservar.php" class="btn btn-primary">Nueva Reserva</a>
    </div>

    <?php echo $mensaje_estado; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID Reserva</th>
                    <th>Fecha / Hora</th>
                    <th>Atracciones Reservadas</th>
                    <th>Servicios Reservados</th>
                    <th>Costo Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($reservas) > 0): ?>
                    <?php foreach ($reservas as $reserva): 
                        $reserva_id = $reserva['reserva_id'];
                        $atracciones = isset($detalles_atracciones[$reserva_id]) ? $detalles_atracciones[$reserva_id] : [];
                        $servicios = isset($detalles_servicios[$reserva_id]) ? $detalles_servicios[$reserva_id] : [];
                        $total = 0; // Reiniciar el total para cada reserva
                    ?>
                        <tr>
                            <td>#<?php echo $reserva['reserva_id']; ?></td>
                            <td>
                                <strong><?php echo date('d/m/Y', strtotime($reserva['fecha'])); ?></strong><br>
                                <?php echo date('H:i', strtotime($reserva['hora'])); ?> hrs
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
                            <td class="fw-bold text-success">$<?php echo number_format($total, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Aún no has realizado ninguna reserva. ¡<a href="reservar.php">Reserva ahora</a>!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>