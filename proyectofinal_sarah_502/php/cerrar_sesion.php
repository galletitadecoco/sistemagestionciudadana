
<?php
/*
 * Archivo: cerrar_sesion.php
 * Descripción: Cierra la sesión del usuario en COPACI.
 */

session_start();

// Vaciar todas las variables de sesión.
$_SESSION = [];

// Eliminar la cookie de sesión si existe.
if (ini_get("session.use_cookies")) {
    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $parametros["path"],
        $parametros["domain"],
        $parametros["secure"],
        $parametros["httponly"]
    );
}

// Destruir la sesión.
session_destroy();

// Regresar a la pantalla de inicio de sesión.
header("Location: ../login.php");
exit;
?>
