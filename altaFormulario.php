
<?php
include "includes/funciones.php"; // Se carga el fichero que contiene las funciones
include_once "modelo/bd/mysql.php"; // Se carga el fichero que permite acceder a la base de datos

// Se reciben las variables del formulario mediante la función comprobarVariables()
list($nombre, $email, $password, $confirmar_password, $rol, $contenido) = comprobarVariables();

// Se prepara la consulta para comprobar si el correo electrónico ya existe en la base de datos
// El símbolo ? representa el valor del email que se enviará posteriormente
$consulta = "SELECT * FROM `usuarios` WHERE `email` = ?";

// Se crea una variable para controlar si las contraseñas no coinciden
$errorPassword = false; // Inicialmente se considera que no existe ningún error

if ($contenido && $password !== $confirmar_password) { // Si se han recibido los datos y las contraseñas son diferentes
    $errorPassword = true; // Se indica que existe un error, pero no se detiene la ejecución del programa
}

// Se inicializa la variable que guardará el resultado de la consulta
$comprobacion = null;

if ($contenido && !$errorPassword) { // Si se han recibido los datos y no existe un error en las contraseñas
    $comprobacion = InmobiliariaBD::consultaLectura($consulta, $email); // Se comprueba si el email ya existe en la BD
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Registro</title>
    <link rel="stylesheet" href="includes/styles.css">
</head>

<body>

    <?php
    include "includes/cabecera.html"; // Se carga la cabecera de la aplicación

    // Si las contraseñas son diferentes, se muestra el aviso de error
    if ($errorPassword):
    ?>

        <!-- Contenedor general del mensaje de error -->
        <section class="Completo">

            <!-- Recuadro blanco donde se muestra el mensaje -->
            <article class="centrado">

                <h2>Las contraseñas no coinciden</h2>

                <p>Vuelve al formulario para corregirlas.</p>

                <!-- Se recuperan el nombre, el email y el rol para no tener que introducirlos de nuevo -->
                <!-- Las contraseñas no se devuelven al formulario y deberán escribirse otra vez -->
                <form action="includes/form.php" method="post">

                    <input type="hidden" name="nombre"
                        value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>">

                    <input type="hidden" name="email"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

                    <input type="hidden" name="rol"
                        value="<?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?>">

                    <button type="submit">Volver al formulario de registro</button>

                </form>

            </article>
        </section>

    <?php
    // Si las contraseñas coinciden y el email no existe, se muestra el formulario de confirmación
    elseif ($contenido && $comprobacion === null):
    ?>

        <!-- Contenedor general del formulario de confirmación -->
        <section class="Completo">

            <!-- Recuadro interior con fondo blanco, espacio interior y sombra -->
            <article class="centrado">

                <h2>Confirmar registro</h2>

                <!-- Se envían los datos a alta.php cuando el usuario confirma el registro -->
                <form action="alta.php" method="POST">

                    <div>
                        <label for="nombre">Nombre: <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></label> <!-- la etiqueta imprime la variable del nombre -->
                        <input type="hidden" id="nombre" name="nombre"
                            value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>">

                        <!--con el campo de la propiedad oculta se le pone el valor que se quiere enviar
                            todos los campos provienden del formulario anteior y son requeridos. Sin ellos no es posible confirmar nada, ni finalizar el alta -->
                    </div>

                    <div>
                        <label for="email">Email: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></label><!-- la etiqueta imprime la variable del email -->
                        <input type="hidden" id="email" name="email"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <label for="rol">Tipo de usuario: <?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?></label> <!-- la etiqueta imprime la variable del rol -->
                        <input type="hidden" id="rol" name="rol"
                            value="<?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <label for="password">Contrasenya: *******************</label> <!-- la etiqueta ***** para no mostrar la variable del password -->
                        <input type="hidden" id="password" name="password"
                            value="<?php echo htmlspecialchars($password, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <label for="confirmar_password">Confirmar contraseña: *****</label> <!-- la etiqueta ***** para no mostrar la variable del password -->
                        <input type="hidden" id="confirmar_password" name="confirmar_password"
                            value="<?php echo htmlspecialchars($confirmar_password, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <button type="submit">Confirmar Datos</button> <!-- confirma los datos y posteriormente se mostrará el alta -->
                    </div>

                    <div>
                        <button type="submit" formaction="includes/form.php" formmethod="post">
                            Cancelar
                        </button>
                    </div>

                </form>

            </article> <!-- Se cierra el recuadro interior del formulario -->
        </section> <!-- Se cierra el contenedor general -->

    <?php
    elseif ($contenido && $comprobacion !== null): // Se muestra el aviso si la consulta ha encontrado un email duplicado
    ?>

        <!-- Contenedor general de aviso de email duplicado. Utiliza Flexbox para centrar el contenido -->
        <section class="Completo">

            <!-- Recuadro interior del aviso con fondo blanco, espacio interior y sombra -->
            <article class="centrado">

                <h2>El email <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?> no está disponible.</h2>
                <p>Debe escoger otro y reintentar registro</p>

                <!-- Vuelve al formulario con los datos ya introducidos previamente
                con htmlspecialchars se evita que los caracteres especiales alteren el HTML
                type="hidden" hace invisible el campo, pero no protege el valor
                ENT_QUOTES indica que también se convierten las comillas simples (') y dobles (")
                'UTF-8' especifica la codificación de los caracteres, incluidos acentos y ñ -->

                <form action="includes/form.php" method="post">

                    <input type="hidden" name="nombre"
                        value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>">

                    <input type="hidden" name="email"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

                    <input type="hidden" name="rol"
                        value="<?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?>">

                    <button type="submit">Volver al formulario para cambiar el email</button>

                </form>

            </article> <!-- Se cierra el recuadro del aviso -->
        </section> <!-- Se cierra el contenedor general -->

    <?php
    endif;

    InmobiliariaBD::cerrarConexion();
    ?>

</body>

</html>
