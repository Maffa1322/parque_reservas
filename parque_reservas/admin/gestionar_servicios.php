<?php
// admin/gestionar_atracciones.php
session_start();
include '../includes/conexion.php'; // Conexión a la BD

// --- Bloque de Seguridad Admin ---
// Redirige si el usuario no es Administrador o no está logueado
if (!isset($_SESSION['rol_nombre']) || $_SESSION['rol_nombre'] != 'Administrador') {
    header("Location: ../vistas/login.php");
    exit();
}

$mensaje_estado = ''; // Variable para mostrar mensajes de éxito/error
?>
<?php
// ... código de seguridad anterior ...

// --- 2. Lógica de Eliminación (DELETE) ---
if (isset($_GET['action']) && $_GET['action'] == 'eliminar' && isset($_GET['id'])) {
    $id_servicios = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM servicios WHERE id = ?");
        $stmt->execute([$id_servicios]);
        $mensaje_estado = "<div class='alert alert-success'>servicios eliminada correctamente.</div>";
    } catch (PDOException $e) {
        $mensaje_estado = "<div class='alert alert-danger'>Error al eliminar la atracción: " . $e->getMessage() . "</div>";
    }
}

// --- 3. Lógica de Añadir/Editar (CREATE y UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $id_editar = isset($_POST['id_servicios']) ? (int)$_POST['id_servicios'] : 0;

    if ($id_editar > 0) {
        // Actualizar (UPDATE)
        $sql = "UPDATE servicios SET nombre=?, descripción=?, precio=? WHERE id=?";
        $parametros = [$nombre, $descripcion, $precio, $id_editar];
        $accion = "actualizada";
    } else {
        // Añadir (CREATE)
        $sql = "INSERT INTO servicios (nombre, descripción, precio) VALUES (?, ?, ?)";
        $parametros = [$nombre, $descripcion, $precio];
        $accion = "creada";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $mensaje_estado = "<div class='alert alert-success'>servicios {$accion} correctamente.</div>";
    } catch (PDOException $e) {
        $mensaje_estado = "<div class='alert alert-danger'>Error al intentar {$accion}: " . $e->getMessage() . "</div>";
    }
}

// --- 4. Lógica de Carga para Edición ---
$datos_servicios = ['id' => 0, 'nombre' => '', 'descripcion' => '', 'precio' => ''];
if (isset($_GET['action']) && $_GET['action'] == 'editar' && isset($_GET['id'])) {
    $id_editar = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM servicios WHERE id = ?");
    $stmt->execute([$id_editar]);
    if ($datos = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $datos_servicios = $datos;
    } else {
        $mensaje_estado = "<div class='alert alert-warning'>servicios no encontrada.</div>";
    }
}

// --- 5. Lógica de Lectura (READ) ---
try {
    $stmt_lista = $pdo->query("SELECT * FROM servicios ORDER BY id DESC");
    $lista_servicios = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $lista_servicios = [];
    $mensaje_estado = "<div class='alert alert-danger'>Error al cargar lista de servicios.</div>";
}


include '../includes/header.php'; // Incluye el HTML de inicio y Bootstrap
?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2> Gestión de Servicios</h2>
        <a href="dashboard.php" class="btn btn-secondary">← Volver al Dashboard</a>
    </div>

    <?php echo $mensaje_estado; ?>

    <ul class="nav nav-tabs mb-4" id="servicioTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link <?php echo $datos_servicios['id'] > 0 ? '' : 'active'; ?>" 
               id="agregar-tab" data-bs-toggle="tab" href="#agregar" role="tab" aria-controls="agregar" aria-selected="true">
               <?php echo $datos_servicios['id'] > 0 ? 'Editar servicios' : 'Añadir Nueva'; ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $datos_servicios['id'] > 0 ? '' : 'active'; ?>" 
               id="lista-tab" data-bs-toggle="tab" href="#lista" role="tab" aria-controls="lista" aria-selected="false">Lista de servicios</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade <?php echo $datos_servicios['id'] > 0 ? 'show active' : 'show active'; ?>" id="agregar" role="tabpanel" aria-labelledby="agregar-tab">
            <div class="card p-4 mb-4">
                <form method="POST" action="gestionar_servicios.php">
                    <input type="hidden" name="id_servicios" value="<?php echo $datos_servicios['id']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos_servicios['nombre']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio ($)</label>
                            <input type="number" class="form-control" id="precio" name="precio" step="0.01" value="<?php echo htmlspecialchars($datos_servicios['precio']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($datos_servicios['descripción']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <?php echo $datos_servicios['id'] > 0 ? 'Guardar Cambios' : 'Añadir servicios'; ?>
                    </button>
                    
                    <?php if ($datos_servicios['id'] > 0): ?>
                        <a href="gestionar_servicios.php" class="btn btn-warning">Cancelar Edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="tab-pane fade show active" id="lista" role="tabpanel" aria-labelledby="lista-tab">
            <h3>Lista de servicios</h3>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($lista_servicios) > 0): ?>
                            <?php foreach ($lista_servicios as $servicio): ?>
                                <tr>
                                    <td><?php echo $servicio['id']; ?></td>
                                    <td><?php echo htmlspecialchars($servicio['nombre']); ?></td>
                                    <td>$<?php echo number_format($servicio['precio'], 2); ?></td>
                                    <td>
                                        <a href="gestionar_servicios.php?action=editar&id=<?php echo $servicio['id']; ?>" class="btn btn-sm btn-info">Editar</a>
                                        <a href="gestionar_servicios.php?action=eliminar&id=<?php echo $servicio['id']; ?>" 
                                           onclick="return confirm('¿Está seguro de eliminar esta servicio?');" 
                                           class="btn btn-sm btn-danger">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No hay Servicios registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>