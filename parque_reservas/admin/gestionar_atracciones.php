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
    $id_atraccion = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM atracciones WHERE id = ?");
        $stmt->execute([$id_atraccion]);
        $mensaje_estado = "<div class='alert alert-success'>Atracción eliminada correctamente.</div>";
    } catch (PDOException $e) {
        $mensaje_estado = "<div class='alert alert-danger'>Error al eliminar la atracción: " . $e->getMessage() . "</div>";
    }
}

// --- 3. Lógica de Añadir/Editar (CREATE y UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $id_editar = isset($_POST['id_atraccion']) ? (int)$_POST['id_atraccion'] : 0;

    if ($id_editar > 0) {
        // Actualizar (UPDATE)
        $sql = "UPDATE atracciones SET nombre=?, descripción=?, precio=? WHERE id=?";
        $parametros = [$nombre, $descripcion, $precio, $id_editar];
        $accion = "actualizada";
    } else {
        // Añadir (CREATE)
        $sql = "INSERT INTO atracciones (nombre, descripción, precio) VALUES (?, ?, ?)";
        $parametros = [$nombre, $descripcion, $precio];
        $accion = "creada";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $mensaje_estado = "<div class='alert alert-success'>Atracción {$accion} correctamente.</div>";
    } catch (PDOException $e) {
        $mensaje_estado = "<div class='alert alert-danger'>Error al intentar {$accion}: " . $e->getMessage() . "</div>";
    }
}

// --- 4. Lógica de Carga para Edición ---
$datos_atraccion = ['id' => 0, 'nombre' => '', 'descripcion' => '', 'precio' => ''];
if (isset($_GET['action']) && $_GET['action'] == 'editar' && isset($_GET['id'])) {
    $id_editar = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM atracciones WHERE id = ?");
    $stmt->execute([$id_editar]);
    if ($datos = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $datos_atraccion = $datos;
    } else {
        $mensaje_estado = "<div class='alert alert-warning'>Atracción no encontrada.</div>";
    }
}

// --- 5. Lógica de Lectura (READ) ---
try {
    $stmt_lista = $pdo->query("SELECT * FROM atracciones ORDER BY id DESC");
    $lista_atracciones = $stmt_lista->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $lista_atracciones = [];
    $mensaje_estado = "<div class='alert alert-danger'>Error al cargar lista de atracciones.</div>";
}


include '../includes/header.php'; // Incluye el HTML de inicio y Bootstrap
?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🎠 Gestión de Atracciones</h2>
        <a href="dashboard.php" class="btn btn-secondary">← Volver al Dashboard</a>
    </div>

    <?php echo $mensaje_estado; ?>

    <ul class="nav nav-tabs mb-4" id="atraccionTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link <?php echo $datos_atraccion['id'] > 0 ? '' : 'active'; ?>" 
               id="agregar-tab" data-bs-toggle="tab" href="#agregar" role="tab" aria-controls="agregar" aria-selected="true">
               <?php echo $datos_atraccion['id'] > 0 ? 'Editar Atracción' : 'Añadir Nueva'; ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $datos_atraccion['id'] > 0 ? '' : 'active'; ?>" 
               id="lista-tab" data-bs-toggle="tab" href="#lista" role="tab" aria-controls="lista" aria-selected="false">Lista de Atracciones</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade <?php echo $datos_atraccion['id'] > 0 ? 'show active' : 'show active'; ?>" id="agregar" role="tabpanel" aria-labelledby="agregar-tab">
            <div class="card p-4 mb-4">
                <form method="POST" action="gestionar_atracciones.php">
                    <input type="hidden" name="id_atraccion" value="<?php echo $datos_atraccion['id']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos_atraccion['nombre']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio ($)</label>
                            <input type="number" class="form-control" id="precio" name="precio" step="0.01" value="<?php echo htmlspecialchars($datos_atraccion['precio']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($datos_atraccion['descripción']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <?php echo $datos_atraccion['id'] > 0 ? 'Guardar Cambios' : 'Añadir Atracción'; ?>
                    </button>
                    
                    <?php if ($datos_atraccion['id'] > 0): ?>
                        <a href="gestionar_atracciones.php" class="btn btn-warning">Cancelar Edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="tab-pane fade show active" id="lista" role="tabpanel" aria-labelledby="lista-tab">
            <h3>Lista de Atracciones</h3>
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
                        <?php if (count($lista_atracciones) > 0): ?>
                            <?php foreach ($lista_atracciones as $atraccion): ?>
                                <tr>
                                    <td><?php echo $atraccion['id']; ?></td>
                                    <td><?php echo htmlspecialchars($atraccion['nombre']); ?></td>
                                    <td>$<?php echo number_format($atraccion['precio'], 2); ?></td>
                                    <td>
                                        <a href="gestionar_atracciones.php?action=editar&id=<?php echo $atraccion['id']; ?>" class="btn btn-sm btn-info">Editar</a>
                                        <a href="gestionar_atracciones.php?action=eliminar&id=<?php echo $atraccion['id']; ?>" 
                                           onclick="return confirm('¿Está seguro de eliminar esta atracción?');" 
                                           class="btn btn-sm btn-danger">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No hay atracciones registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>