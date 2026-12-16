
<?php
/*
 * Archivo: conexion.php
 * Descripción: Conecta el sistema COPACI
 * con la base de datos MySQL.
 */

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "proyectofinal_sarah_502";

// Crear conexión
$conexion = new mysqli(
    $servidor,
    $usuario,
    $contrasena,
    $base_datos
);

// Comprobar conexión
if ($conexion->connect_error) {
    die("Error al conectar con la base de datos.");
}

// Configurar caracteres
$conexion->set_charset("utf8mb4");
?>
