
<?php
session_start();

// Si ya inició sesión, enviarlo al panel correspondiente.
if (isset($_SESSION["usuario_id"], $_SESSION["rol"])) {
    if ($_SESSION["rol"] === "administrador") {
        header("Location: administrador.php");
        exit;
    }

    if ($_SESSION["rol"] === "ciudadano") {
        header("Location: ciudadano.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | COPACI</title>

    <meta name="description" content="Inicia sesión en COPACI para consultar tus solicitudes ciudadanas.">

    <link rel="stylesheet" href="css/estilos.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

</head>

<body class="pagina-registro">

    <!-- ENCABEZADO -->

    <header class="encabezado">

        <nav class="navegacion">

            <a href="index.php" class="logo">
                <span class="logo-icono">C</span>
                <span>COPACI</span>
            </a>

            <ul class="menu">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="index.php#servicios">Servicios</a></li>
                <li><a href="index.php#nosotros">Nosotros</a></li>
            </ul>

            <div class="botones-menu">
                <a href="registro.php" class="btn-registrarse">
                    Registrarse
                </a>
            </div>

        </nav>

    </header>


    <!-- FORMULARIO DE INICIO DE SESIÓN -->

    <main class="registro-principal">

        <section class="registro-contenedor login-contenedor">

            <!-- LADO DECORATIVO -->

            <div class="registro-lateral">

                <span class="registro-flor">♡</span>

                <span class="registro-etiqueta">
                    QUÉ BUENO TENERTE AQUÍ
                </span>

                <h1>
                    ¡Bienvenido de nuevo!
                </h1>

                <p>
                    Tu comunidad te espera.
                    Ingresa a COPACI y continúa participando
                    en el mejoramiento de nuestro entorno.
                </p>

                <div class="registro-decoracion">

                    <span>✿</span>

                    <p>
                        Cada participación cuenta.
                        Juntos construimos una comunidad mejor.
                    </p>

                </div>

            </div>


            <!-- FORMULARIO -->

            <div class="registro-formulario login-formulario">

                <div class="registro-titulo">

                    <span class="subtitulo">
                        ACCESO AL SISTEMA
                    </span>

                    <h2>
                        Iniciar <span>sesión</span>
                    </h2>

                    <p>
                        Selecciona tu tipo de acceso e ingresa tus datos.
                    </p>

                </div>


                <form id="loginForm" action="php/login.php" method="POST">

                    <!-- TIPO DE USUARIO -->

                    <div class="grupo-campo">

                        <label for="loginRol">
                            ¿Cómo deseas ingresar?
                        </label>

                        <select
                            id="loginRol"
                            name="rol"
                            required
                        >

                            <option value="ciudadano">
                                Ciudadano / Vecino
                            </option>

                            <option value="administrador">
                                Administrador COPACI
                            </option>

                        </select>

                    </div>


                    <!-- USUARIO -->

                    <div class="grupo-campo">

                        <label for="loginUsuario">
                            Nombre de usuario
                        </label>

                        <input
                            type="text"
                            id="loginUsuario"
                            name="usuario"
                            placeholder="Escribe tu nombre de usuario"
                            autocomplete="username"
                            required
                        >

                    </div>


                    <!-- CONTRASEÑA -->

                    <div class="grupo-campo">

                        <label for="loginPassword">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="loginPassword"
                            name="contrasena"
                            placeholder="Escribe tu contraseña"
                            autocomplete="current-password"
                            required
                        >

                    </div>


                    <!-- BOTÓN -->

                    <button
                        type="submit"
                        class="btn-registro"
                        id="btnLogin"
                    >
                        Iniciar sesión →
                    </button>


                    <!-- REGISTRO -->

                    <p class="registro-login">

                        ¿Todavía no tienes una cuenta?

                        <a href="registro.php">
                            Regístrate aquí
                        </a>

                    </p>

                    <p class="volver-inicio">
                        <a href="index.php">
                            ← Volver a la página principal
                        </a>
                    </p>

                </form>

            </div>

        </section>

    </main>


    <!-- PIE DE PÁGINA -->

    <footer class="footer-registro">

        <p>
            © 2026 Melany Sarahí Hernández Bajonero
        </p>

        <p>
            Tu comunidad, tu voz y tu participación ♡
        </p>

    </footer>

</body>

</html>
