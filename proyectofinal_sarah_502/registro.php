
<?php
session_start();

if (isset($_SESSION["usuario_id"])) {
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

    <title>Registro | COPACI</title>

    <meta name="description" content="Regístrate en COPACI y participa en el mejoramiento de tu comunidad.">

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

                <a href="login.php" class="btn-iniciar">
                    Iniciar sesión
                </a>

            </div>

        </nav>

    </header>


    <!-- FORMULARIO DE REGISTRO -->

    <main class="registro-principal">

        <section class="registro-contenedor">

            <!-- LADO DECORATIVO -->

            <div class="registro-lateral">

                <span class="registro-flor">✿</span>

                <span class="registro-etiqueta">
                    BIENVENIDO A COPACI
                </span>

                <h1>
                    ¡Únete a nuestra comunidad!
                </h1>

                <p>
                    Crea tu cuenta y comienza a participar
                    en el mejoramiento de tu comunidad.
                </p>

                <div class="registro-decoracion">

                    <span>♡</span>

                    <p>
                        Tu voz es importante.
                        Tu participación hace la diferencia.
                    </p>

                </div>

            </div>


            <!-- FORMULARIO -->

            <div class="registro-formulario">

                <div class="registro-titulo">

                    <span class="subtitulo">
                        CREA TU CUENTA
                    </span>

                    <h2>
                        Registro de <span>ciudadano</span>
                    </h2>

                    <p>
                        Completa tus datos para formar parte de COPACI.
                    </p>

                </div>


                <form id="registroForm" action="php/registro.php" method="POST">

                    <!-- NOMBRE -->

                    <div class="grupo-campo">

                        <label for="nombre">
                            Nombre completo
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            placeholder="Escribe tu nombre completo"
                            autocomplete="name"
                            minlength="3"
                            maxlength="100"
                            required
                        >

                    </div>


                    <!-- DIRECCIÓN -->

                    <div class="grupo-campo">

                        <label for="direccion">
                            Dirección / Calle
                        </label>

                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            placeholder="Escribe tu calle y número"
                            autocomplete="street-address"
                            maxlength="150"
                            required
                        >

                    </div>


                    <!-- CORREO -->

                    <div class="grupo-campo">

                        <label for="correo">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            placeholder="ejemplo@correo.com"
                            autocomplete="email"
                            maxlength="50"
                            required
                        >

                        <small>
                            Utilizarás este correo para iniciar sesión.
                        </small>

                    </div>


                    <!-- CONTRASEÑA -->

                    <div class="grupo-campo">

                        <label for="password">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Crea una contraseña"
                            autocomplete="new-password"
                            minlength="8"
                            maxlength="64"
                            required
                        >

                        <small>
                            Utiliza al menos 8 caracteres.
                        </small>

                    </div>


                    <!-- CONFIRMAR CONTRASEÑA -->

                    <div class="grupo-campo">

                        <label for="confirmarPassword">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            id="confirmarPassword"
                            name="confirmarPassword"
                            placeholder="Escribe nuevamente tu contraseña"
                            autocomplete="new-password"
                            minlength="8"
                            maxlength="64"
                            required
                        >

                    </div>


                    <!-- AVISO DE PRIVACIDAD -->

                    <div class="grupo-privacidad">

                        <input
                            type="checkbox"
                            id="privacidad"
                            name="privacidad"
                            value="1"
                            required
                        >

                        <label for="privacidad">
                            Acepto el aviso de privacidad y el tratamiento
                            de mis datos para gestionar mis solicitudes.
                        </label>

                    </div>


                    <!-- BOTÓN -->

                    <button
                        type="submit"
                        class="btn-registro"
                    >
                        Crear mi cuenta →
                    </button>


                    <!-- ENLACE AL LOGIN -->

                    <p class="registro-login">

                        ¿Ya tienes una cuenta?

                        <a href="login.php">
                            Inicia sesión aquí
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
