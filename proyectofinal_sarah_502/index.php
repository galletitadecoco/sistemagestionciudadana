
<?php
/*
 * Archivo: index.php
 * Proyecto: Sistema de Control Ciudadano COPACI
 * Descripción: Página principal de bienvenida e información
 * sobre los servicios disponibles para los ciudadanos.
 */
?>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>COPACI | Sistema de Control Ciudadano</title>

    <meta name="description" content="Plataforma de Control Ciudadano COPACI para solicitar constancias y reportar problemas de servicios públicos.">

    <!-- Hoja de estilos externa -->
    <link rel="stylesheet" href="css/estilos.css">

    <!-- Tipografías del proyecto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- =================================
         1. BARRA DE NAVEGACIÓN
    ================================== -->

    <header class="encabezado">

        <nav class="navegacion">

            <a href="index.php" class="logo">
                <span class="logo-icono">C</span>
                <span>COPACI</span>
            </a>

            <ul class="menu">
                <li><a href="index.php" class="activo">Inicio</a></li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#nosotros">Nosotros</a></li>
                <li><a href="#como-funciona">¿Cómo funciona?</a></li>
            </ul>

            <div class="botones-menu">

                <a href="login.php" class="btn-iniciar">
                    Iniciar sesión
                </a>

                <a href="registro.php" class="btn-registrarse">
                    Registrarse
                </a>

            </div>

        </nav>

    </header>


    <!-- =================================
         2. SECCIÓN PRINCIPAL / BIENVENIDA
    ================================== -->

    <main>

        <section class="hero">

            <div class="hero-contenido">

                <span class="etiqueta">
                    ✿ SISTEMA DE CONTROL CIUDADANO
                </span>

                <h1>
                    Tu comunidad,
                    <span>tu voz.</span>
                    Tu participación.
                </h1>

                <p>
                    Bienvenido a COPACI, una plataforma creada para
                    facilitar la comunicación entre los ciudadanos
                    y su comunidad.

                    Solicita constancias, reporta problemas de servicios
                    públicos y consulta el estado de tus solicitudes
                    desde un mismo lugar.
                </p>

                <div class="hero-botones">

                    <a href="registro.php" class="btn-principal">
                        Crear una cuenta →
                    </a>

                    <a href="#servicios" class="btn-secundario">
                        Conocer servicios
                    </a>

                </div>

                <div class="hero-mensaje">
                    <span>♡</span>
                    Tu participación ayuda a construir una mejor comunidad.
                </div>

            </div>

            <div class="hero-decoracion">

                <div class="tarjeta-bienvenida">

                    <span class="flor">✿</span>

                    <p class="texto-pequeno">
                        BIENVENIDO A COPACI
                    </p>

                    <h2>
                        Una comunidad
                        más unida.
                    </h2>

                    <p>
                        Escuchamos tus necesidades y trabajamos
                        para mejorar nuestro entorno.
                    </p>

                    <div class="linea-decorativa"></div>

                    <span class="frase">
                        Participar también es construir.
                    </span>

                </div>

                <div class="circulo-decorativo circulo-uno"></div>
                <div class="circulo-decorativo circulo-dos"></div>

            </div>

        </section>


        <!-- =================================
             3. SECCIÓN NOSOTROS
        ================================== -->

        <section class="nosotros" id="nosotros">

            <div class="titulo-seccion">

                <span class="subtitulo">CONOCE NUESTRO PROYECTO</span>

                <h2>
                    ¿Qué es <span>COPACI?</span>
                </h2>

                <p>
                    Una herramienta digital al servicio de los ciudadanos.
                </p>

            </div>

            <div class="nosotros-contenido">

                <p>
                    El Sistema de Control Ciudadano COPACI es una
                    plataforma web que permite a los vecinos realizar
                    solicitudes de constancias comunitarias y reportar
                    problemas relacionados con los servicios públicos
                    de su localidad.
                </p>

                <p>
                    Nuestro objetivo es facilitar la atención de las
                    necesidades comunitarias mediante herramientas
                    digitales que permitan registrar, consultar y dar
                    seguimiento a cada solicitud.
                </p>

            </div>

        </section>


        <!-- =================================
             4. SERVICIOS DISPONIBLES
        ================================== -->

        <section class="servicios" id="servicios">

            <div class="titulo-seccion">

                <span class="subtitulo">ESTAMOS PARA AYUDARTE</span>

                <h2>
                    Nuestros <span>servicios</span>
                </h2>

                <p>
                    Encuentra el servicio que necesitas.
                </p>

            </div>

            <div class="servicios-contenedor">

                <!-- Servicio 1: Constancias -->

                <article class="tarjeta-servicio tarjeta-rosa">

                    <div class="icono-servicio">♡</div>

                    <span class="numero-servicio">01</span>

                    <h3>Solicitud de constancias</h3>

                    <p>
                        Solicita documentos oficiales como
                        constancias de residencia y consulta
                        la información de tus trámites.
                    </p>

                    <a href="login.php" class="enlace-servicio">
                        Solicitar constancia →
                    </a>

                </article>


                <!-- Servicio 2: Luminarias -->

                <article class="tarjeta-servicio tarjeta-azul">

                    <div class="icono-servicio">☼</div>

                    <span class="numero-servicio">02</span>

                    <h3>Reporte de luminarias</h3>

                    <p>
                        Informa sobre fallas en el alumbrado
                        público indicando la ubicación y
                        descripción del problema.
                    </p>

                    <a href="login.php" class="enlace-servicio">
                        Reportar luminaria →
                    </a>

                </article>


                <!-- Servicio 3: Baches -->

                <article class="tarjeta-servicio tarjeta-crema">

                    <div class="icono-servicio">✧</div>

                    <span class="numero-servicio">03</span>

                    <h3>Reporte de baches</h3>

                    <p>
                        Reporta daños en calles y avenidas,
                        especificando su ubicación y nivel
                        de gravedad.
                    </p>

                    <a href="login.php" class="enlace-servicio">
                        Reportar bache →
                    </a>

                </article>

            </div>

        </section>


        <!-- =================================
             5. CÓMO FUNCIONA
        ================================== -->

        <section class="como-funciona" id="como-funciona">

            <div class="titulo-seccion">

                <span class="subtitulo">ES MUY SENCILLO</span>

                <h2>
                    ¿Cómo funciona <span>COPACI?</span>
                </h2>

                <p>
                    Realiza tus solicitudes en unos cuantos pasos.
                </p>

            </div>

            <div class="pasos-contenedor">

                <article class="paso">

                    <div class="numero-paso">01</div>

                    <h3>Regístrate</h3>

                    <p>
                        Crea tu cuenta proporcionando tus
                        datos personales.
                    </p>

                </article>


                <article class="paso">

                    <div class="numero-paso">02</div>

                    <h3>Inicia sesión</h3>

                    <p>
                        Ingresa con tu usuario y contraseña.
                    </p>

                </article>


                <article class="paso">

                    <div class="numero-paso">03</div>

                    <h3>Realiza tu solicitud</h3>

                    <p>
                        Selecciona el trámite o reporte
                        que deseas realizar.
                    </p>

                </article>


                <article class="paso">

                    <div class="numero-paso">04</div>

                    <h3>Consulta tu folio</h3>

                    <p>
                        Da seguimiento al estado de tu
                        solicitud desde tu cuenta.
                    </p>

                </article>

            </div>

        </section>


        <!-- =================================
             6. ACCESO AL SISTEMA
        ================================== -->

        <section class="acceso">

            <div class="acceso-contenido">

                <span class="subtitulo">
                    TU PARTICIPACIÓN ES IMPORTANTE
                </span>

                <h2>
                    ¡Forma parte del cambio!
                </h2>

                <p>
                    Únete a COPACI y participa en el mejoramiento
                    de tu comunidad.
                </p>

                <div class="acceso-botones">

                    <a href="registro.php" class="btn-principal">
                        Crear mi cuenta
                    </a>

                    <a href="login.php" class="btn-acceso-secundario">
                        Ya tengo una cuenta
                    </a>

                </div>

            </div>

        </section>

    </main>


    <!-- =================================
         7. PIE DE PÁGINA
    ================================== -->

    <footer class="footer">

        <div class="footer-contenido">

            <div class="footer-marca">

                <a href="index.php" class="logo">
                    <span class="logo-icono">C</span>
                    <span>COPACI</span>
                </a>

                <p>
                    Sistema de Control Ciudadano.
                    Tu comunidad, tu voz y tu participación.
                </p>

            </div>


            <div class="footer-enlaces">

                <h3>Navegación</h3>

                <a href="index.php">Inicio</a>
                <a href="#servicios">Servicios</a>
                <a href="#nosotros">Nosotros</a>

            </div>


            <div class="footer-enlaces">

                <h3>Acceso</h3>

                <a href="registro.php">Registrarse</a>
                <a href="login.php">Iniciar sesión</a>
                <a href="login.php">Administración</a>

            </div>

        </div>


        <div class="footer-final">

            <p>
                © 2026 Melany Sarahí Hernández Bajonero
            </p>

            <p>
                Hecho para mejorar nuestra comunidad ♡
            </p>

        </div>

    </footer>


    <!-- Archivo JavaScript externo -->
    <script src="js/app.js"></script>

</body>
</html>
