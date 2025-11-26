<?php
// vistas/login.php
session_start();

// 1. Si el usuario ya está logueado, redirigir al dashboard o a la página principal.
if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['rol_nombre'] == 'Administrador') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: reservar.php");
    }
    exit();
}

// Incluir la conexión a la base de datos
include '../includes/conexion.php';

$mensaje_error = '';

// 2. Procesamiento del formulario POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $contraseña = $_POST['contraseña'];

    if (empty($email) || empty($contraseña)) {
        $mensaje_error = "Por favor, complete todos los campos.";
    } else {
        try {
            // 3. Preparar la consulta SQL para obtener el usuario y su rol
            $sql = "SELECT u.id AS usuario_id, u.contraseña, r.nombre AS rol_nombre 
                    FROM usuarios u
                    JOIN roles r ON u.rol_id = r.id
                    WHERE u.email = :email";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // 4. Verificar credenciales
            if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
                
                // ¡Credenciales válidas! Inicializar variables de sesión.
                $_SESSION['usuario_id'] = $usuario['usuario_id'];
                $_SESSION['rol_nombre'] = $usuario['rol_nombre'];
                
                // 5. Redirigir según el rol
                if ($usuario['rol_nombre'] == 'Administrador') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: reservar.php");
                }
                exit();

            } else {
                $mensaje_error = "Credenciales incorrectas. Verifique su email y contraseña.";
            }

        } catch (PDOException $e) {
            $mensaje_error = "Ocurrió un error al intentar iniciar sesión.";
            // Para depuración: echo $e->getMessage();
        }
    }
}

// Incluir el encabezado para el HTML (asegúrate de que header.php incluya el HTML inicial y BS5)
include '../includes/header.php'; 
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Inicio de Sesión</h4>
                </div>
                <div class="card-body">
                    <?php if ($mensaje_error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $mensaje_error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="contraseña" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="contraseña" name="contraseña" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Ingresar</button>
                    </form>
                    <p class="mt-3 text-center">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>