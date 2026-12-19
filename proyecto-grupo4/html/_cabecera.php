<!DOCTYPE html>

<!-- Establece el idioma de la página -->
<html lang="es">

<head>

    <!-- Establece la codificación de caracteres -->
    <meta charset="UTF-8">

    <!-- Adapta la visualización a diferentes tamaños de pantalla -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define el título de la página -->
    <title>Portal de Alquiler</title>

    <!-- Incorpora la hoja de estilos común de la aplicación -->
    <link rel="stylesheet" href="estilos/estilos.css">

</head>

<body>

    <!-- Cabecera común de la aplicación -->
    <header class="cabecera">

        <!-- Nombre del portal y acceso a la página principal -->
        <a href="index.php" class="logo">Portal Alquiler</a>

        <!-- Menú de navegación -->
        <nav>

            <?php
            // Comprueba si el usuario ha iniciado sesión
            if (AuthController::estaLogueado()):
            ?>

                <!-- Muestra el nombre del usuario identificado -->
                <span>
                    Hola, <?= htmlspecialchars($_SESSION['nombre']) ?>
                </span>

                <!-- Opciones de navegación según el tipo de usuario -->

                <?php
                // Comprueba si el usuario es propietario
                if ($_SESSION['rol'] === 'propietario'):
                ?>

                    <!-- Acceso a la gestión de sus anuncios -->
                    <a href="index.php?pagina=mis-anuncios">Mis anuncios</a>

                <?php
                // Comprueba si el usuario es inquilino
                elseif ($_SESSION['rol'] === 'inquilino'):
                ?>

                    <!-- Acceso al buscador de alojamientos -->
                    <a href="index.php?pagina=buscar-vivienda">Buscar alojamiento</a>

                <?php endif; ?>

                <!-- Permite cerrar la sesión actual -->
                <a href="index.php?pagina=logout">Cerrar sesión</a>

                <?php
                // Comprueba que exista el momento de inicio de sesión
                if (isset($_SESSION['tiempo'])):
                ?>

                    <!-- Información sobre el inicio de la sesión -->
                    <div class="informacion-sesion">

                        <small>

                            Sesión iniciada:

                            <?php
                            // Convierte la marca temporal en una fecha
                            echo date("d/m/Y H:i:s", $_SESSION['tiempo']);
                            ?>

                        </small>

                    </div>

                <?php endif; ?>

            <?php
            // Si el usuario no ha iniciado sesión
            else:
            ?>

                <!-- Acceso al formulario de inicio de sesión -->
                <a href="index.php?pagina=login">Iniciar sesión</a>

                <!-- Acceso al formulario de registro -->
                <a href="index.php?pagina=registro">Registrarse</a>

            <?php endif; ?>

        </nav>

    </header>

    <!-- Contenedor principal de la página -->
    <main class="contenido">