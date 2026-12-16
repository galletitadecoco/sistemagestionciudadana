
<?php
/*
 * Archivo: php/login.php
 * Descripción: Valida las credenciales y el rol del usuario.
 */

session_start();

require_once __DIR__ . "/conexion.php";

// Comprobar que el formulario se haya enviado mediante POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

// Recibir los datos del formulario.
$usuario = trim($_POST["usuario"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";
$rol = $_POST["rol"] ?? "";

// Validar que no falten datos.
if ($usuario === "" || $contrasena === "" || $rol === "") {
    exit("Por favor, completa todos los campos.");
}

// Validar el rol seleccionado.
if (!in_array($rol, ["administrador", "ciudadano"], true)) {
    exit("El tipo de usuario seleccionado no es válido.");
}

// Buscar al usuario en la base de datos.
$sql = "SELECT id, nombre, usuario, contrasena, rol, activo
        FROM usuarios
        WHERE usuario = ?
        LIMIT 1";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    exit("Error al preparar la consulta.");
}

$stmt->bind_param("s", $usuario);
$stmt->execute();

$resultado = $stmt->get_result();

// Comprobar que exista el usuario.
if ($resultado->num_rows !== 1) {
    $stmt->close();
    exit("Usuario o contraseña incorrectos.");
}

$datos = $resultado->fetch_assoc();
$stmt->close();

// Comprobar si la cuenta está activa.
if ((int) $datos["activo"] !== 1) {
    exit("Tu cuenta se encuentra desactivada.");
}

// Comprobar la contraseña.
if (!password_verify($contrasena, $datos["contrasena"])) {
    exit("Usuario o contraseña incorrectos.");
}

// Comprobar que el rol seleccionado coincida con el de la base de datos.
if ($rol !== $datos["rol"]) {
    exit("El tipo de acceso seleccionado no corresponde a tu cuenta.");
}

// Crear la sesión.
session_regenerate_id(true);

$_SESSION["usuario_id"] = $datos["id"];
$_SESSION["nombre_usuario"] = $datos["nombre"];
$_SESSION["rol"] = $datos["rol"];

// Redirigir según el rol registrado en la base de datos.
if ($datos["rol"] === "administrador") {
    header("Location: ../administrador.php");
    exit;
}

if ($datos["rol"] === "ciudadano") {
    header("Location: ../ciudadano.php");
    exit;
}

exit("No se pudo determinar el tipo de usuario.");
?>
