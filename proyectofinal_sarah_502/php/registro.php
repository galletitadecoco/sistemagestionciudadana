
<?php
/*
 * Archivo: registro.php
 * Descripción: Registra nuevos ciudadanos en COPACI.
 */

session_start();

require_once __DIR__ . "/conexion.php";

// Solo aceptar formularios enviados mediante POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../registro.php");
    exit;
}

// Recibir los datos.
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$contrasena = $_POST["password"] ?? "";
$confirmar = $_POST["confirmarPassword"] ?? "";
$privacidad = $_POST["privacidad"] ?? "";

// Validar campos obligatorios.
if (
    $nombre === "" ||
    $correo === "" ||
    $contrasena === "" ||
    $confirmar === "" ||
    $privacidad !== "1"
) {
    exit("Completa todos los campos y acepta el aviso de privacidad.");
}

// Validar nombre.
if (strlen($nombre) < 3 || strlen($nombre) > 100) {
    exit("El nombre debe tener entre 3 y 100 caracteres.");
}

// Validar correo.
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    exit("El correo electrónico no es válido.");
}

if (strlen($correo) > 50) {
    exit("El correo no puede superar los 50 caracteres.");
}

// Validar contraseña.
if (strlen($contrasena) < 8 || strlen($contrasena) > 64) {
    exit("La contraseña debe tener entre 8 y 64 caracteres.");
}

// Confirmar contraseña.
if ($contrasena !== $confirmar) {
    exit("Las contraseñas no coinciden.");
}

// Verificar que el correo no esté registrado.
$sql = "SELECT id FROM usuarios WHERE usuario = ? LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    exit("Este correo ya se encuentra registrado.");
}

$stmt->close();

// Proteger la contraseña.
$contrasenaSegura = password_hash($contrasena, PASSWORD_DEFAULT);

// Asignar automáticamente el rol de ciudadano.
$rol = "ciudadano";
$activo = 1;

// Guardar el nuevo usuario.
$sql = "INSERT INTO usuarios
        (nombre, usuario, contrasena, rol, activo)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    exit("No se pudo preparar el registro.");
}

$stmt->bind_param(
    "ssssi",
    $nombre,
    $correo,
    $contrasenaSegura,
    $rol,
    $activo
);

if ($stmt->execute()) {
    $stmt->close();

    header("Location: ../login.php?registro=exitoso");
    exit;
}

$stmt->close();

exit("Ocurrió un error al registrar tu cuenta.");
?>
