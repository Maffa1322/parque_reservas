<?php
// vistas/registro.php
session_start();
include '../includes/conexion.php'; // Incluimos la conexión PDO

$mensaje_error = '';
$mensaje_exito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Capturar y sanear datos del formulario
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $contraseña = $_POST['contraseña'];
    
    // Simple validación (debes mejorar esto)
    if (empty($nombre) || empty($email) || empty($contraseña) || empty($telefono) || empty($direccion)) {
        $mensaje_error = "Todos los campos son obligatorios.";
    } else {
        try {
            // 2. Verificar si el email ya existe en la tabla usuarios
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $mensaje_error = "Este correo electrónico ya está registrado.";
            } else {
                
                // 3. Iniciar una transacción para asegurar que ambas inserciones (cliente y usuario) se completen
                $pdo->beginTransaction();

                // 4. Insertar datos en la tabla 'clientes'
                $sql_cliente = "INSERT INTO clientes (nombre, correo, teléfono, dirección) VALUES (?, ?, ?, ?)";
                $stmt_cliente = $pdo->prepare($sql_cliente);
                $stmt_cliente->execute([$nombre, $email, $telefono, $direccion]);
                
                // Obtener el ID del cliente recién insertado
                $cliente_id = $pdo->lastInsertId();

                // 5. Hash de la contraseña antes de guardar
                $contraseña_hasheada = password_hash($contraseña, PASSWORD_DEFAULT);
                
                // 6. Obtener el ID del rol 'Cliente' (asumiendo que tiene id=1)
                $stmt_rol = $pdo->query("SELECT id FROM roles WHERE nombre = 'Cliente'");
                $rol_id = $stmt_rol->fetchColumn();

                // 7. Insertar datos en la tabla 'usuarios'
                $sql_usuario = "INSERT INTO usuarios (email, contraseña, cliente_id, rol_id) VALUES (?, ?, ?, ?)";
                $stmt_usuario = $pdo->prepare($sql_usuario);
                $stmt_usuario->execute([$email, $contraseña_hasheada, $cliente_id, $rol_id]);

                // 8. Confirmar la transacción
                $pdo->commit();
                
                $mensaje_exito = "¡Registro exitoso! Ya puedes iniciar sesión.";
                // Redireccionar al login después de un breve momento
                header("Refresh: 3; URL=login.php");

            }
        } catch (PDOException $e) {
            // Deshacer la transacción si algo falla
            $pdo->rollBack();
            $mensaje_error = "Error al registrar: " . $e->getMessage();
        }
    }
}

include '../includes/header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Registro de Cliente</h4>
                </div>
                <div class="card-body">
                    
                    <?php if ($mensaje_error): ?>
                        <div class="alert alert-danger" role="alert"><?php echo $mensaje_error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($mensaje_exito): ?>
                        <div class="alert alert-success" role="alert"><?php echo $mensaje_exito; ?></div>
                    <?php endif; ?>
                    
                    <form action="registro.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="contraseña" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contraseña" name="contraseña" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección Completa</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mt-2">Crear Cuenta</button>
                    </form>
                    <p class="mt-3 text-center">¿Ya tienes cuenta? <a href="login.php">Iniciar Sesión</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>