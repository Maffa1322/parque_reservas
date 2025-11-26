<?php
// vistas/logout.php

// 1. Iniciar la sesión (necesario para poder manipularla)
session_start();

// 2. Destruir todas las variables de sesión
$_SESSION = array();

// 3. Si se utiliza un ID de sesión basado en cookies, destrúyela.
// Nota: Esto borrará la cookie de sesión del navegador.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finalmente, destruir la sesión
session_destroy();

// 5. Redirigir al usuario a la página de login (o a la página principal)
header("Location: login.php");
exit(); 
?>