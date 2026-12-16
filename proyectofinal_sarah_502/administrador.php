
<?php
/*
 * Archivo: administrador.php
 * Proyecto: COPACI
 * Descripción: Panel administrativo para consultar y gestionar
 * solicitudes de constancias, luminarias y baches.
 */

session_start();

require_once __DIR__ . "/php/conexion.php";

// Verificar que exista una sesión de administrador.
if (
    !isset($_SESSION["usuario_id"]) ||
    !isset($_SESSION["rol"]) ||
    $_SESSION["rol"] !== "administrador"
) {
    header("Location: php/login.php");
    exit;
}

$nombreAdmin = $_SESSION["nombre_usuario"] ?? "Administrador";

$mensaje = "";
$error = "";

// Generar token de seguridad para los formularios.
if (empty($_SESSION["csrf_admin"])) {
    $_SESSION["csrf_admin"] = bin2hex(random_bytes(32));
}

// Escapar datos para mostrarlos de forma segura.
function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}

// Obtener los estados permitidos de una tabla.
function obtenerEstados($conexion, $tabla) {

    $tablasPermitidas = [
        "constancias",
        "luminarias",
        "baches"
    ];

    if (!in_array($tabla, $tablasPermitidas, true)) {
        return [];
    }

    $resultado = $conexion->query(
        "SHOW COLUMNS FROM `$tabla` LIKE 'estado'"
    );

    if (!$resultado || $resultado->num_rows === 0) {
        return [];
    }

    $columna = $resultado->fetch_assoc();
    $tipo = $columna["Type"];

    if (strpos($tipo, "enum(") !== 0) {
        return [];
    }

    return str_getcsv(
        substr($tipo, 5, -1),
        ",",
        "'",
        "\\"
    );
}

// Traducir los estados para mostrarlos.
function nombreEstado($estado) {

    $nombres = [
        "pendiente" => "Pendiente",
        "en_proceso" => "En proceso",
        "resuelto" => "Resuelto",
        "resuelta" => "Resuelta",
        "aprobada" => "Aprobada",
        "aprobado" => "Aprobado",
        "rechazada" => "Rechazada",
        "rechazado" => "Rechazado"
    ];

    return $nombres[$estado] ?? ucfirst(
        str_replace("_", " ", $estado)
    );
}

// Obtener la clase visual del estado.
function claseEstado($estado) {

    if ($estado === "pendiente") {
        return "pendiente";
    }

    if ($estado === "en_proceso") {
        return "proceso";
    }

    return "resuelto";
}

// Procesar actualización de solicitudes.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_admin"], $token)
    ) {
        $error = "La solicitud no es válida. Recarga la página.";

    } else {

        $tabla = $_POST["tabla"] ?? "";
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $nuevoEstado = $_POST["estado"] ?? "";

        $tablasPermitidas = [
            "constancias" => "Constancia",
            "luminarias" => "Luminaria",
            "baches" => "Bache"
        ];

        if (
            !isset($tablasPermitidas[$tabla]) ||
            !$id ||
            !is_string($nuevoEstado) ||
            $nuevoEstado === ""
        ) {
            $error = "Los datos de actualización no son válidos.";

        } else {

            $estadosValidos = obtenerEstados($conexion, $tabla);

            if (!in_array($nuevoEstado, $estadosValidos, true)) {

                $error = "El estado seleccionado no es válido.";

            } else {

                try {

                    $sql = "UPDATE `$tabla`
                            SET estado = ?
                            WHERE id = ?";

                    $stmt = $conexion->prepare($sql);
                    $stmt->bind_param("si", $nuevoEstado, $id);
                    $stmt->execute();

                    $descripcion =
                        "El administrador actualizó una solicitud de " .
                        $tablasPermitidas[$tabla] .
                        " (ID: " . $id . ") al estado: " .
                        nombreEstado($nuevoEstado);

                    $usuarioId = (int)$_SESSION["usuario_id"];

                    // Registrar el movimiento administrativo.
                    $historial = $conexion->prepare(
                        "INSERT INTO historial_movimientos
                        (usuario_id, descripcion)
                        VALUES (?, ?)"
                    );

                    $historial->bind_param(
                        "is",
                        $usuarioId,
                        $descripcion
                    );

                    $historial->execute();

                    $historial->close();
                    $stmt->close();

                    $_SESSION["mensaje_admin"] =
                        "La solicitud se actualizó correctamente.";

                    header("Location: administrador.php");
                    exit;

                } catch (mysqli_sql_exception $e) {

                    error_log(
                        "Error al actualizar solicitud: " .
                        $e->getMessage()
                    );

                    $error =
                        "Ocurrió un error al actualizar la solicitud.";
                }
            }
        }
    }
}

// Recuperar mensaje de actualización.
if (isset($_SESSION["mensaje_admin"])) {

    $mensaje = $_SESSION["mensaje_admin"];

    unset($_SESSION["mensaje_admin"]);
}

// Consultar solicitudes y nombre de los ciudadanos.
function consultarSolicitudes($conexion, $tabla) {

    $tablasPermitidas = [
        "constancias",
        "luminarias",
        "baches"
    ];

    if (!in_array($tabla, $tablasPermitidas, true)) {
        return [];
    }

    $sql = "SELECT s.*, u.nombre AS nombre_ciudadano
            FROM `$tabla` s
            INNER JOIN usuarios u
            ON s.usuario_id = u.id
            ORDER BY s.id DESC";

    $resultado = $conexion->query($sql);

    if (!$resultado) {
        return [];
    }

    return $resultado->fetch_all(MYSQLI_ASSOC);
}

// Obtener las solicitudes.
$constancias = consultarSolicitudes($conexion, "constancias");
$luminarias = consultarSolicitudes($conexion, "luminarias");
$baches = consultarSolicitudes($conexion, "baches");

// Unir las solicitudes para calcular estadísticas.
$todasSolicitudes = array_merge(
    $constancias,
    $luminarias,
    $baches
);

$totalSolicitudes = count($todasSolicitudes);
$totalPendientes = 0;
$totalProceso = 0;
$totalResueltas = 0;

foreach ($todasSolicitudes as $solicitud) {

    $estado = $solicitud["estado"];

    if ($estado === "pendiente") {

        $totalPendientes++;

    } elseif ($estado === "en_proceso") {

        $totalProceso++;

    } else {

        $totalResueltas++;
    }
}

// Consultar historial de movimientos.
$resultadoHistorial = $conexion->query(
    "SELECT h.descripcion,
            h.fecha_movimiento,
            u.nombre
     FROM historial_movimientos h
     LEFT JOIN usuarios u
     ON h.usuario_id = u.id
     ORDER BY h.fecha_movimiento DESC
     LIMIT 50"
);

$historialMovimientos = $resultadoHistorial
    ? $resultadoHistorial->fetch_all(MYSQLI_ASSOC)
    : [];

// Mostrar una fila de solicitud.
function imprimirFila($conexion, $solicitud, $tabla, $columnas) {

    $estados = obtenerEstados($conexion, $tabla);

    echo "<tr>";

    echo "<td>" .
        escapar($solicitud["folio"] ?? "—") .
        "</td>";

    echo "<td>" .
        escapar($solicitud["nombre_ciudadano"] ?? "—") .
        "</td>";

    foreach ($columnas as $columna) {

        $valor = $solicitud[$columna] ?? "—";

        if (
            in_array(
                $columna,
                ["fecha_solicitud", "fecha_reporte"],
                true
            ) &&
            $valor !== "—"
        ) {
            $valor = date(
                "d/m/Y",
                strtotime($valor)
            );
        }

        echo "<td>" . escapar($valor) . "</td>";
    }

    $estado = $solicitud["estado"];

    echo '<td>
        <span class="estado ' .
        escapar(claseEstado($estado)) .
        '">' .
        escapar(nombreEstado($estado)) .
        '</span>
    </td>';

    echo '<td>
        <form method="POST" action="administrador.php">

            <input type="hidden"
                   name="csrf_token"
                   value="' .
                   escapar($_SESSION["csrf_admin"]) .
                   '">

            <input type="hidden"
                   name="tabla"
                   value="' . escapar($tabla) . '">

            <input type="hidden"
                   name="id"
                   value="' . escapar($solicitud["id"]) . '">

            <select name="estado"
                    aria-label="Actualizar estado">';

    foreach ($estados as $opcion) {

        $seleccionado =
            ($opcion === $estado) ? "selected" : "";

        echo '<option value="' .
            escapar($opcion) .
            '" ' . $seleccionado . '>' .
            escapar(nombreEstado($opcion)) .
            '</option>';
    }

    echo '</select>

            <button type="submit"
                    class="btn-guardar">
                Guardar
            </button>

        </form>
    </td>';

    echo "</tr>";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Panel Administrativo | COPACI</title>

    <link rel="stylesheet" href="css/estilos.css">

    <style>

        body {
            background: #fff5f8;
        }

        .admin-layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px 1fr;
        }

        .admin-sidebar {
            background: #594b57;
            color: white;
            padding: 30px 20px;
        }

        .admin-logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .admin-logo span {
            color: #f4c9dc;
        }

        .admin-sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .admin-sidebar nav a {
            padding: 13px;
            border-radius: 12px;
            color: #f5e8ef;
            font-size: 14px;
            transition: .3s;
        }

        .admin-sidebar nav a:hover,
        .admin-sidebar nav a.activo {
            background: #d98caf;
            color: white;
        }

        .admin-principal {
            padding: 35px;
            min-width: 0;
        }

        .admin-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .admin-encabezado h1 {
            color: #594855;
            font-size: 28px;
        }

        .admin-encabezado p {
            color: #92818c;
            font-size: 13px;
        }

        .btn-salir {
            background: #d98caf;
            border: none;
            padding: 12px 22px;
            color: white;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-guardar {
            background: #d98caf;
            border: none;
            padding: 8px 12px;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 5px;
        }

        .btn-guardar:hover,
        .btn-salir:hover {
            background: #bd7899;
        }

        .admin-mensaje {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #e5f5e9;
            color: #538765;
        }

        .admin-error {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            background: #ffe5e5;
            color: #a33;
        }

        .admin-bienvenida {
            background: linear-gradient(120deg, #f7dce9, #deeff6);
            border-radius: 22px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .admin-bienvenida h2 {
            color: #594855;
            margin-bottom: 8px;
        }

        .admin-bienvenida p {
            color: #80717b;
            font-size: 14px;
        }

        .admin-estadisticas {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .admin-tarjeta {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: var(--sombra);
        }

        .admin-tarjeta span {
            font-size: 13px;
            color: #92818c;
        }

        .admin-tarjeta h3 {
            font-size: 32px;
            color: #bd819e;
            margin-top: 10px;
        }

        .admin-seccion {
            background: white;
            padding: 28px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: var(--sombra);
            scroll-margin-top: 25px;
        }

        .admin-seccion h2 {
            font-family: 'Playfair Display', serif;
            color: #594855;
            margin-bottom: 20px;
        }

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        .admin-tabla {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .admin-tabla th,
        .admin-tabla td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f1e5ec;
            font-size: 13px;
        }

        .admin-tabla th {
            color: #a47790;
            background: #fff5f9;
        }

        .admin-tabla td {
            color: #756572;
        }

        .estado {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .pendiente {
            background: #fff0d9;
            color: #b17b36;
        }

        .proceso {
            background: #e4f1f8;
            color: #5488a4;
        }

        .resuelto {
            background: #e5f5e9;
            color: #538765;
        }

        .admin-tabla select {
            padding: 8px;
            border: 1px solid #eadce4;
            border-radius: 8px;
            color: #665563;
            background: white;
        }

        .admin-vacio {
            text-align: center;
            padding: 25px;
            color: #a28d9a;
        }

        .admin-historial {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .admin-movimiento {
            padding: 15px;
            background: #fff6f9;
            border-radius: 12px;
            border-left: 4px solid #d98caf;
            font-size: 13px;
            color: #756572;
        }

        @media(max-width: 1000px) {

            .admin-estadisticas {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media(max-width: 700px) {

            .admin-layout {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                padding: 20px;
            }

            .admin-logo {
                margin-bottom: 15px;
            }

            .admin-sidebar nav {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .admin-sidebar nav a {
                font-size: 12px;
            }

            .admin-principal {
                padding: 20px 12px;
            }

            .admin-estadisticas {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .admin-tarjeta {
                padding: 15px;
            }

            .admin-seccion {
                padding: 18px;
            }

        }

    </style>

</head>

<body>

<div class="admin-layout">

    <aside class="admin-sidebar">

        <div class="admin-logo">
            ♡ COPACI<span>.</span>
        </div>

        <nav>

            <a href="#inicio" class="activo">⌂ Inicio</a>

            <a href="#constancias">▤ Constancias</a>

            <a href="#luminarias">☼ Luminarias</a>

            <a href="#baches">⌁ Baches</a>

            <a href="#historial">◷ Historial</a>

        </nav>

    </aside>

    <main class="admin-principal">

        <header class="admin-encabezado" id="inicio">

            <div>

                <h1>Panel administrativo</h1>

                <p>
                    Plataforma Web de Control Ciudadano COPACI
                </p>

            </div>

            <form action="php/cerrar_sesion.php" method="POST">

                <button type="submit" class="btn-salir">
                    Cerrar sesión ↗
                </button>

            </form>

        </header>

        <?php if ($mensaje !== ""): ?>

            <div class="admin-mensaje">
                <?= escapar($mensaje) ?>
            </div>

        <?php endif; ?>

        <?php if ($error !== ""): ?>

            <div class="admin-error">
                <?= escapar($error) ?>
            </div>

        <?php endif; ?>

        <section class="admin-bienvenida">

            <h2>
                ¡Bienvenido, <?= escapar($nombreAdmin) ?>! 💗
            </h2>

            <p>
                Desde aquí puedes supervisar y gestionar las solicitudes
                de los ciudadanos de tu comunidad.
            </p>

        </section>

        <section class="admin-estadisticas">

            <article class="admin-tarjeta">

                <span>Total de solicitudes</span>

                <h3><?= $totalSolicitudes ?></h3>

            </article>

            <article class="admin-tarjeta">

                <span>Pendientes</span>

                <h3><?= $totalPendientes ?></h3>

            </article>

            <article class="admin-tarjeta">

                <span>En proceso</span>

                <h3><?= $totalProceso ?></h3>

            </article>

            <article class="admin-tarjeta">

                <span>Resueltas / finalizadas</span>

                <h3><?= $totalResueltas ?></h3>

            </article>

        </section>

        <!-- SOLICITUDES DE CONSTANCIAS -->

        <section class="admin-seccion" id="constancias">

            <h2>▤ Solicitudes de constancias</h2>

            <div class="tabla-contenedor">

                <table class="admin-tabla">

                    <thead>

                        <tr>
                            <th>Folio</th>
                            <th>Ciudadano</th>
                            <th>Documento</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Actualizar</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($constancias)): ?>

                            <tr>
                                <td colspan="6" class="admin-vacio">
                                    No hay solicitudes registradas.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($constancias as $solicitud): ?>

                                <?php
                                imprimirFila(
                                    $conexion,
                                    $solicitud,
                                    "constancias",
                                    ["tipo_documento", "fecha_solicitud"]
                                );
                                ?>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- REPORTES DE LUMINARIAS -->

        <section class="admin-seccion" id="luminarias">

            <h2>☼ Reportes de luminarias</h2>

            <div class="tabla-contenedor">

                <table class="admin-tabla">

                    <thead>

                        <tr>
                            <th>Folio</th>
                            <th>Ciudadano</th>
                            <th>Ubicación</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Actualizar</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($luminarias)): ?>

                            <tr>
                                <td colspan="6" class="admin-vacio">
                                    No hay reportes registrados.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($luminarias as $solicitud): ?>

                                <?php
                                imprimirFila(
                                    $conexion,
                                    $solicitud,
                                    "luminarias",
                                    ["ubicacion", "descripcion"]
                                );
                                ?>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- REPORTES DE BACHES -->

        <section class="admin-seccion" id="baches">

            <h2>⌁ Reportes de baches</h2>

            <div class="tabla-contenedor">

                <table class="admin-tabla">

                    <thead>

                        <tr>
                            <th>Folio</th>
                            <th>Ciudadano</th>
                            <th>Ubicación</th>
                            <th>Gravedad</th>
                            <th>Estado</th>
                            <th>Actualizar</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($baches)): ?>

                            <tr>
                                <td colspan="6" class="admin-vacio">
                                    No hay reportes registrados.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($baches as $solicitud): ?>

                                <?php
                                imprimirFila(
                                    $conexion,
                                    $solicitud,
                                    "baches",
                                    ["ubicacion", "gravedad"]
                                );
                                ?>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- HISTORIAL DE MOVIMIENTOS -->

        <section class="admin-seccion" id="historial">

            <h2>◷ Historial de movimientos</h2>

            <div id="listaHistorial" class="admin-historial">

                <?php if (empty($historialMovimientos)): ?>

                    <p class="admin-vacio">
                        No hay movimientos registrados.
                    </p>

                <?php else: ?>

                    <?php foreach ($historialMovimientos as $movimiento): ?>

                        <div class="admin-movimiento">

                            <?= escapar($movimiento["descripcion"]) ?>

                            <br>

                            <small>

                                <?= escapar(
                                    $movimiento["nombre"] ?? "Administrador"
                                ) ?>

                                ·

                                <?= date(
                                    "d/m/Y H:i",
                                    strtotime($movimiento["fecha_movimiento"])
                                ) ?>

                            </small>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

</body>

</html>
