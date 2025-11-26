<?php
// vistas/reservar.php

// ESTAS 3 LÍNEAS REVELARÁN EL ERROR
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 
// ... el resto del código ...

// vistas/reservar.php
session_start();
include '../includes/conexion.php';

// 1. Bloque de Seguridad: Solo Clientes (o Administrador)
// Aseguramos que haya una sesión iniciada.
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_nombre'] == 'Administrador') {
    // Si es Admin, lo redirigimos a su dashboard.
    if ($_SESSION['rol_nombre'] == 'Administrador') {
        header("Location: ../admin/dashboard.php");
        exit();
    }
    // Si no está logueado, lo mandamos a login.
    header("Location: login.php");
    exit();
}

$cliente_id = $_SESSION['usuario_id']; // Usaremos el ID de usuario como cliente_id temporalmente. 
                                        // (Nota: En un proyecto más complejo, deberías hacer un JOIN 
                                        // para obtener el cliente_id real basado en el email de usuarios).
                                        // Por ahora, asumimos que el usuario_id coincide con el cliente_id.

$mensaje_estado = '';

// --- 2. Lógica de Procesamiento de Reserva (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = trim($_POST['fecha']);
    $hora = trim($_POST['hora']);
    $atracciones_seleccionadas = isset($_POST['atracciones']) ? $_POST['atracciones'] : [];
    $servicios_seleccionados = isset($_POST['servicios']) ? $_POST['servicios'] : [];

    if (empty($fecha) || empty($hora) || (empty($atracciones_seleccionadas) && empty($servicios_seleccionados))) {
        $mensaje_estado = "<div class='alert alert-warning'>Debe seleccionar una fecha, hora y al menos una atracción o servicio.</div>";
    } else {
        try {
            $pdo->beginTransaction(); // Iniciar Transacción

            // A. Insertar la Reserva Principal
            $sql_reserva = "INSERT INTO reservas (cliente_id, fecha, hora) VALUES (?, ?, ?)";
            $stmt_reserva = $pdo->prepare($sql_reserva);
            $stmt_reserva->execute([$cliente_id, $fecha, $hora]);
            $reserva_id = $pdo->lastInsertId();

            // B. Insertar Atracciones Seleccionadas
            $sql_atraccion = "INSERT INTO reserva_atraccion (reserva_id, atraccion_id, cantidad) VALUES (?, ?, 1)";
            $stmt_atraccion = $pdo->prepare($sql_atraccion);
            foreach ($atracciones_seleccionadas as $atraccion_id) {
                $stmt_atraccion->execute([$reserva_id, $atraccion_id]);
            }

            // C. Insertar Servicios Seleccionados
            $sql_servicio = "INSERT INTO reserva_servicio (reserva_id, servicio_id, cantidad) VALUES (?, ?, 1)";
            $stmt_servicio = $pdo->prepare($sql_servicio);
            foreach ($servicios_seleccionados as $servicio_id) {
                $stmt_servicio->execute([$reserva_id, $servicio_id]);
            }

            $pdo->commit(); // Confirmar Transacción
            $mensaje_estado = "<div class='alert alert-success'>¡Reserva creada con éxito! Su número de reserva es: #{$reserva_id}.</div>";
            
        } catch (PDOException $e) {
            $pdo->rollBack(); // Deshacer si hay error
            $mensaje_estado = "<div class='alert alert-danger'>Error al procesar la reserva: " . $e->getMessage() . "</div>";
        }
    }
}

// --- 3. Lógica de Carga de Datos (READ) ---
try {
    $stmt_atracciones = $pdo->query("SELECT id, nombre, precio FROM atracciones ORDER BY nombre");
    $lista_atracciones = $stmt_atracciones->fetchAll(PDO::FETCH_ASSOC);

    $stmt_servicios = $pdo->query("SELECT id, nombre, precio FROM servicios ORDER BY nombre");
    $lista_servicios = $stmt_servicios->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $lista_atracciones = [];
    $lista_servicios = [];
    $mensaje_estado .= "<div class='alert alert-danger'>Error al cargar opciones disponibles.</div>";
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2>🎡 Crea tu Reserva</h2>
    <p>Selecciona la fecha, hora y elige las atracciones y servicios que deseas reservar.</p>

    <?php echo $mensaje_estado; ?>

    <form method="POST" action="reservar.php">
        <div class="card p-4 shadow-sm mb-4">
            <h4>Datos de la Reserva</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="hora" class="form-label">Hora</label>
                    <input type="time" class="form-control" id="hora" name="hora" required>
                </div>
            </div>
        </div>

        <div class="card p-4 shadow-sm mb-4">
            <h4>🎢 Atracciones Disponibles</h4>
            <div class="row">
                <?php if (count($lista_atracciones) > 0): ?>
                    <?php foreach ($lista_atracciones as $atrac): ?>
                        <div class="col-md-4 mb-3">
                            <div class="form-check border p-2 rounded">
                                <input class="form-check-input" type="checkbox" name="atracciones[]" value="<?php echo $atrac['id']; ?>" id="atrac_<?php echo $atrac['id']; ?>">
                                <label class="form-check-label w-100" for="atrac_<?php echo $atrac['id']; ?>">
                                    <span class="fw-bold"><?php echo htmlspecialchars($atrac['nombre']); ?></span>
                                    <span class="float-end">$<?php echo number_format($atrac['precio'], 2); ?></span>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No hay atracciones disponibles para reservar.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card p-4 shadow-sm mb-4">
            <h4>🍔 Servicios Adicionales</h4>
            <div class="row">
                <?php if (count($lista_servicios) > 0): ?>
                    <?php foreach ($lista_servicios as $serv): ?>
                        <div class="col-md-4 mb-3">
                            <div class="form-check border p-2 rounded">
                                <input class="form-check-input" type="checkbox" name="servicios[]" value="<?php echo $serv['id']; ?>" id="serv_<?php echo $serv['id']; ?>">
                                <label class="form-check-label w-100" for="serv_<?php echo $serv['id']; ?>">
                                    <span class="fw-bold"><?php echo htmlspecialchars($serv['nombre']); ?></span>
                                    <span class="float-end">$<?php echo number_format($serv['precio'], 2); ?></span>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No hay servicios adicionales disponibles para reservar.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <button type="submit" class="btn btn-success btn-lg w-100 mb-5">Confirmar Reserva</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>