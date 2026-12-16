
<?php
/*
 * Archivo: ciudadano.php
 * Descripción: Panel del ciudadano de COPACI.
 * Permite registrar constancias, reportes de luminarias,
 * reportes de baches y consultar las solicitudes realizadas.
 */

session_start();

require_once __DIR__ . "/php/conexion.php";

// Verificar que exista una sesión iniciada.
if (
    !isset($_SESSION["usuario_id"]) ||
    !isset($_SESSION["rol"]) ||
    $_SESSION["rol"] !== "ciudadano"
) {
    header("Location: php/login.php");
    exit;
}

$usuario_id = (int) $_SESSION["usuario_id"];
$nombre_usuario = $_SESSION["nombre_usuario"] ?? "Ciudadano";

function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

function generarFolio($prefijo) {
    return $prefijo . "-" . date("Ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));
}

function registrarMovimiento($conexion, $usuario_id, $descripcion) {
    $sql = "INSERT INTO historial_movimientos (usuario_id, descripcion)
            VALUES (?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $descripcion);
    $stmt->execute();
    $stmt->close();
}

// Procesar formularios.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $accion = $_POST["accion"] ?? "";

        // Solicitud de constancia.
        if ($accion === "constancia") {
            $tipo = trim($_POST["tipoConstancia"] ?? "");
            $motivo = trim($_POST["motivoConstancia"] ?? "");

            if ($tipo === "" || $motivo === "") {
                throw new Exception("Completa todos los campos de la constancia.");
            }

            $folio = generarFolio("CON");

            // El formulario original no solicita domicilio.
            $domicilio = "No especificado";

            $sql = "INSERT INTO constancias
                    (usuario_id, folio, tipo_documento, domicilio, descripcion, estado)
                    VALUES (?, ?, ?, ?, ?, 'pendiente')";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "issss",
                $usuario_id,
                $folio,
                $tipo,
                $domicilio,
                $motivo
            );
            $stmt->execute();
            $stmt->close();

            registrarMovimiento(
                $conexion,
                $usuario_id,
                "Se registró la solicitud de constancia con folio " . $folio
            );

            $_SESSION["mensaje_ciudadano"] =
                "Tu solicitud de constancia se registró correctamente. Folio: " . $folio;
        }

        // Reporte de luminaria.
        elseif ($accion === "luminaria") {
            $ubicacion = trim($_POST["ubicacionLuminaria"] ?? "");
            $entreCalles = trim($_POST["entreCalles"] ?? "");
            $descripcion = trim($_POST["descripcionLuminaria"] ?? "");

            if ($ubicacion === "" || $entreCalles === "" || $descripcion === "") {
                throw new Exception("Completa todos los campos del reporte de luminaria.");
            }

            $ubicacionCompleta = $ubicacion . " (Entre calles: " . $entreCalles . ")";
            $folio = generarFolio("LUM");

            $sql = "INSERT INTO luminarias
                    (usuario_id, folio, ubicacion, descripcion, estado)
                    VALUES (?, ?, ?, ?, 'pendiente')";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "isss",
                $usuario_id,
                $folio,
                $ubicacionCompleta,
                $descripcion
            );
            $stmt->execute();
            $stmt->close();

            registrarMovimiento(
                $conexion,
                $usuario_id,
                "Se registró un reporte de luminaria con folio " . $folio
            );

            $_SESSION["mensaje_ciudadano"] =
                "Tu reporte de luminaria se registró correctamente. Folio: " . $folio;
        }

        // Reporte de bache.
        elseif ($accion === "bache") {
            $ubicacion = trim($_POST["ubicacionBache"] ?? "");
            $gravedad = trim($_POST["gravedadBache"] ?? "");
            $descripcion = trim($_POST["descripcionBache"] ?? "");

            if ($ubicacion === "" || $gravedad === "" || $descripcion === "") {
                throw new Exception("Completa todos los campos del reporte de bache.");
            }

            if (!in_array($gravedad, ["Bajo", "Medio", "Alto"], true)) {
                throw new Exception("Selecciona un nivel de gravedad válido.");
            }

            $folio = generarFolio("BAC");

            $sql = "INSERT INTO baches
                    (usuario_id, folio, ubicacion, descripcion, gravedad, estado)
                    VALUES (?, ?, ?, ?, ?, 'pendiente')";

            $stmt = $conexion->prepare($sql);
            $stmt->bind_param(
                "issss",
                $usuario_id,
                $folio,
                $ubicacion,
                $descripcion,
                $gravedad
            );
            $stmt->execute();
            $stmt->close();

            registrarMovimiento(
                $conexion,
                $usuario_id,
                "Se registró un reporte de bache con folio " . $folio
            );

            $_SESSION["mensaje_ciudadano"] =
                "Tu reporte de bache se registró correctamente. Folio: " . $folio;
        }

        else {
            throw new Exception("No se reconoció el formulario enviado.");
        }

    } catch (Throwable $error) {
        $_SESSION["mensaje_ciudadano_error"] = $error->getMessage();
    }

    header("Location: ciudadano.php");
    exit;
}

// Recuperar mensajes.
$mensaje = $_SESSION["mensaje_ciudadano"] ?? "";
$mensajeError = $_SESSION["mensaje_ciudadano_error"] ?? "";

unset(
    $_SESSION["mensaje_ciudadano"],
    $_SESSION["mensaje_ciudadano_error"]
);

// Consultar cantidades de solicitudes del ciudadano.
$totalConstancias = 0;
$totalLuminarias = 0;
$totalBaches = 0;

$sql = "SELECT COUNT(*) AS total FROM constancias WHERE usuario_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$totalConstancias = (int) $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$sql = "SELECT COUNT(*) AS total FROM luminarias WHERE usuario_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$totalLuminarias = (int) $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$sql = "SELECT COUNT(*) AS total FROM baches WHERE usuario_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$totalBaches = (int) $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$totalSolicitudes = $totalConstancias + $totalLuminarias + $totalBaches;

// Consultar historial de solicitudes.
$sql = "
    SELECT folio, tipo_documento AS tipo, fecha_solicitud AS fecha, estado
    FROM constancias
    WHERE usuario_id = ?

    UNION ALL

    SELECT folio, 'Reporte de luminaria' AS tipo, fecha_reporte AS fecha, estado
    FROM luminarias
    WHERE usuario_id = ?

    UNION ALL

    SELECT folio, 'Reporte de bache' AS tipo, fecha_reporte AS fecha, estado
    FROM baches
    WHERE usuario_id = ?

    ORDER BY fecha DESC
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("iii", $usuario_id, $usuario_id, $usuario_id);
$stmt->execute();
$resultadoHistorial = $stmt->get_result();

$historial = [];

while ($fila = $resultadoHistorial->fetch_assoc()) {
    $historial[] = $fila;
}

$stmt->close();

function nombreEstado($estado) {
    $estados = [
        "pendiente" => "Pendiente",
        "en_proceso" => "En proceso",
        "aprobada" => "Aprobada",
        "resuelto" => "Resuelto",
        "rechazada" => "Rechazada",
        "completada" => "Completada"
    ];

    return $estados[$estado] ?? ucfirst(str_replace("_", " ", $estado));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Ciudadano | COPACI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body class="pagina-ciudadano">

<div class="panel-ciudadano">

    <!-- MENÚ LATERAL -->

    <aside class="sidebar">

        <a href="index.php" class="logo">
            <span class="logo-icono">C</span>
            COPACI
        </a>

        <p class="sidebar-etiqueta">MENÚ PRINCIPAL</p>

        <nav class="menu-lateral">

            <a href="#inicio" class="enlace-lateral activo">
                <span>⌂</span> Inicio
            </a>

            <a href="#constancias" class="enlace-lateral">
                <span>▤</span> Constancias
            </a>

            <a href="#luminarias" class="enlace-lateral">
                <span>💡</span> Reportar luminarias
            </a>

            <a href="#baches" class="enlace-lateral">
                <span>⚒</span> Reportar baches
            </a>

            <a href="#historial" class="enlace-lateral">
                <span>◷</span> Historial
            </a>

        </nav>

        <div class="sidebar-inferior">

            <div class="sidebar-ayuda">
                <span>♡</span>
                <p>Tu participación ayuda a mejorar nuestra comunidad.</p>
            </div>

            <form action="php/cerrar_sesion.php" method="POST">
                <button type="submit" class="btn-cerrar">
                    ↪ Cerrar sesión
                </button>
            </form>

        </div>

    </aside>


    <!-- CONTENIDO PRINCIPAL -->

    <main class="contenido-ciudadano">

        <!-- ENCABEZADO -->

        <header class="encabezado-panel">

            <div>
                <span class="panel-etiqueta">PLATAFORMA CIUDADANA</span>
                <h1>Mi panel COPACI</h1>
            </div>

            <div class="usuario-panel">
                <div class="usuario-avatar">♡</div>

                <div>
                    <strong id="nombreUsuario"><?= e($nombre_usuario) ?></strong>
                    <small>Vecino / Ciudadano</small>
                </div>
            </div>

        </header>


        <?php if ($mensaje !== ""): ?>
            <div class="mensaje-exito" role="status">
                <?= e($mensaje) ?>
            </div>
        <?php endif; ?>

        <?php if ($mensajeError !== ""): ?>
            <div class="mensaje-error" role="alert">
                <?= e($mensajeError) ?>
            </div>
        <?php endif; ?>


        <!-- BIENVENIDA -->

        <section id="inicio" class="bienvenida-panel">

            <div>
                <span>BIENVENIDO A TU ESPACIO CIUDADANO</span>

                <h2>
                    ¡Hola, <span id="bienvenidaNombre"><?= e($nombre_usuario) ?></span>!
                </h2>

                <p>
                    Desde aquí puedes solicitar constancias,
                    reportar problemas de tu comunidad y consultar
                    el estado de tus solicitudes.
                </p>
            </div>

            <div class="bienvenida-icono">🌷</div>

        </section>


        <!-- RESUMEN -->

        <section class="resumen-panel">

            <div class="tarjeta-resumen">
                <div class="resumen-icono rosa">▤</div>
                <p>Total de solicitudes</p>
                <h3 id="totalSolicitudes"><?= $totalSolicitudes ?></h3>
                <small>Solicitudes registradas</small>
            </div>

            <div class="tarjeta-resumen">
                <div class="resumen-icono azul">💡</div>
                <p>Reportes de luminarias</p>
                <h3 id="totalLuminarias"><?= $totalLuminarias ?></h3>
                <small>Fallas reportadas</small>
            </div>

            <div class="tarjeta-resumen">
                <div class="resumen-icono crema">⚒</div>
                <p>Reportes de baches</p>
                <h3 id="totalBaches"><?= $totalBaches ?></h3>
                <small>Problemas registrados</small>
            </div>

            <div class="tarjeta-resumen">
                <div class="resumen-icono verde">✓</div>
                <p>Constancias</p>
                <h3 id="totalConstancias"><?= $totalConstancias ?></h3>
                <small>Solicitudes realizadas</small>
            </div>

        </section>


        <!-- CONSTANCIAS -->

        <section id="constancias" class="seccion-panel">

            <div class="titulo-panel">
                <span>DOCUMENTOS OFICIALES</span>
                <h2>Solicitud de constancias</h2>
                <p>
                    Solicita documentos oficiales de manera digital.
                </p>
            </div>

            <div class="tarjeta-formulario">

                <form id="formConstancia" method="POST" action="ciudadano.php">

                    <input type="hidden" name="accion" value="constancia">

                    <div class="grupo-campo">
                        <label for="tipoConstancia">
                            Tipo de constancia
                        </label>

                        <select id="tipoConstancia" name="tipoConstancia" required>
                            <option value="">Selecciona una constancia</option>
                            <option value="Constancia de residencia">
                                Constancia de residencia
                            </option>
                        </select>
                    </div>

                    <div class="grupo-campo">
                        <label for="motivoConstancia">
                            Motivo de la solicitud
                        </label>

                        <textarea
                            id="motivoConstancia"
                            name="motivoConstancia"
                            rows="4"
                            placeholder="Describe brevemente para qué necesitas la constancia..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn-panel">
                        Solicitar constancia →
                    </button>

                </form>

            </div>

        </section>


        <!-- REPORTES DE LUMINARIAS -->

        <section id="luminarias" class="seccion-panel">

            <div class="titulo-panel">
                <span>SERVICIOS PÚBLICOS</span>
                <h2>Reporte de luminarias</h2>
                <p>
                    Informa sobre lámparas apagadas o descompuestas.
                </p>
            </div>

            <div class="tarjeta-formulario">

                <form id="formLuminaria" method="POST" action="ciudadano.php">

                    <input type="hidden" name="accion" value="luminaria">

                    <div class="grupo-campo">
                        <label for="ubicacionLuminaria">
                            Ubicación o calle
                        </label>

                        <input
                            type="text"
                            id="ubicacionLuminaria"
                            name="ubicacionLuminaria"
                            placeholder="Ej. Avenida Principal"
                            required
                        >
                    </div>

                    <div class="grupo-campo">
                        <label for="entreCalles">
                            ¿Entre qué calles se encuentra?
                        </label>

                        <input
                            type="text"
                            id="entreCalles"
                            name="entreCalles"
                            placeholder="Ej. Calle Norte y Calle Sur"
                            required
                        >
                    </div>

                    <div class="grupo-campo">
                        <label for="descripcionLuminaria">
                            Descripción de la falla
                        </label>

                        <textarea
                            id="descripcionLuminaria"
                            name="descripcionLuminaria"
                            rows="4"
                            placeholder="Describe el problema de la luminaria..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn-panel">
                        Enviar reporte →
                    </button>

                </form>

            </div>

        </section>


        <!-- REPORTES DE BACHES -->

        <section id="baches" class="seccion-panel">

            <div class="titulo-panel">
                <span>INFRAESTRUCTURA PÚBLICA</span>
                <h2>Reporte de baches</h2>
                <p>
                    Ayúdanos a identificar daños en las calles.
                </p>
            </div>

            <div class="tarjeta-formulario">

                <form id="formBache" method="POST" action="ciudadano.php">

                    <input type="hidden" name="accion" value="bache">

                    <div class="grupo-campo">
                        <label for="ubicacionBache">
                            Ubicación o dirección
                        </label>

                        <input
                            type="text"
                            id="ubicacionBache"
                            name="ubicacionBache"
                            placeholder="Escribe la calle y ubicación"
                            required
                        >
                    </div>

                    <div class="grupo-campo">
                        <label for="gravedadBache">
                            Nivel de gravedad
                        </label>

                        <select id="gravedadBache" name="gravedadBache" required>
                            <option value="">Selecciona la gravedad</option>
                            <option value="Bajo">Bajo</option>
                            <option value="Medio">Medio</option>
                            <option value="Alto">Alto</option>
                        </select>
                    </div>

                    <div class="grupo-campo">
                        <label for="descripcionBache">
                            Descripción del problema
                        </label>

                        <textarea
                            id="descripcionBache"
                            name="descripcionBache"
                            rows="4"
                            placeholder="Describe el tamaño o las condiciones del bache..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn-panel">
                        Enviar reporte →
                    </button>

                </form>

            </div>

        </section>


        <!-- HISTORIAL -->

        <section id="historial" class="seccion-panel">

            <div class="titulo-panel">
                <span>SEGUIMIENTO</span>
                <h2>Historial de solicitudes</h2>
                <p>
                    Consulta los trámites y reportes que has realizado.
                </p>
            </div>

            <div class="tabla-contenedor">

                <table class="tabla-historial">

                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Tipo</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody id="tablaHistorial">

                        <?php if (count($historial) > 0): ?>

                            <?php foreach ($historial as $solicitud): ?>

                                <tr>
                                    <td><?= e($solicitud["folio"]) ?></td>

                                    <td><?= e($solicitud["tipo"]) ?></td>

                                    <td>
                                        <?= e(date("d/m/Y", strtotime($solicitud["fecha"]))) ?>
                                    </td>

                                    <td>
                                        <?= e(nombreEstado($solicitud["estado"])) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4">
                                    Aún no tienes solicitudes registradas.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- PIE -->

        <footer class="footer-panel">
            <p>© 2026 Melany Sarahí Hernández Bajonero</p>
            <p>Tu comunidad, tu voz. ♡</p>
        </footer>

    </main>

</div>

<script>
    // Imprimir el comprobante o la página cuando sea necesario.
    // El comprobante de constancia se puede incorporar después.
</script>

</body>
</html>
