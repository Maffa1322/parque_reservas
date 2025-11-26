<?php
// admin/index.php

// ESTAS 3 LÍNEAS REVELARÁN EL ERROR OCULTO
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// El resto del código que ya tenías:
header("Location: dashboard.php");
exit();
?>
<?php
// admin/index.php

// La lógica de seguridad ya está en dashboard.php, 
// así que simplemente redirigimos el tráfico al dashboard.
// El dashboard se encargará de enviarlo a login si no está autenticado.

header("Location: dashboard.php");
exit();
?>