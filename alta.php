
<?php
include "includes/cabecera.html"; // Se carga la cabecera de la aplicación
include "includes/funciones.php"; // Se carga el fichero que contiene las funciones
include_once "modelo/bd/mysql.php"; // Se carga el fichero que permite acceder a la base de datos

// Se recogen las variables recibidas del formulario mediante la función comprobarVariables()
list($nombre, $email, $password, $confirmar_password, $rol, $contenido) = comprobarVariables();

// Se crea una variable para guardar el mensaje de error
$mensajeError = ""; // Inicialmente no existe ningún error

// Se comprueba que las contraseñas recibidas sean iguales
if ($contenido && $password !== $confirmar_password) {
    $mensajeError = "Las contraseñas no coinciden. No se puede completar el registro.";
}

// Se comprueba que la contraseña cumpla los requisitos establecidos
// preg_match comprueba el patrón: 8 caracteres, una mayúscula, una minúscula y un número
// El signo ! indica que el patrón no se cumple
if ($contenido && $mensajeError === "" && !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/', $password)) {
    $mensajeError = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
}

// Si existe un error, se muestra el mensaje dentro del recuadro y se detiene el registro
if ($mensajeError !== "") {
?>

    <!-- Se carga la hoja de estilos para mostrar el mensaje con el diseño del formulario -->
    <link rel="stylesheet" href="includes/styles.css">

    <!-- Contenedor general del mensaje de error -->
    <section class="Completo">

        <!-- Recuadro blanco donde se muestra el error -->
        <article class="centrado">

            <h2>No se puede completar el registro</h2>

            <p><?php echo htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8'); ?></p>

            <p><a href="includes/form.php">Volver al formulario de registro</a></p>

        </article>
    </section>

<?php
    exit(); // Detiene la ejecución para impedir que se registre al usuario
}

// Se comprueba si se han recibido los datos necesarios para continuar con el registro
if ($contenido) :

    // Se prepara la consulta para comprobar si el email ya existe en la base de datos
    $consulta = "SELECT * FROM `usuarios` WHERE `email` = ?";

    // Se llama al modelo con una consulta preparada
    $comprobacion = InmobiliariaBD::consultaLectura($consulta, $email);

    if ($comprobacion === null): // Si el resultado es null, significa que el email no existe en la BD

        // Se genera un hash seguro de la contraseña antes de guardarla
        $password = password_hash($password, PASSWORD_DEFAULT);

        // Se prepara la consulta para insertar el nuevo usuario en la base de datos
        // Los signos ? representan los valores que se enviarán posteriormente
        $consulta = "INSERT INTO `usuarios` (`nombre`, `email`, `password_hash`, `rol`) VALUES (?, ?, ?, ?)";

        try {
            $accion = InmobiliariaBD::consultaInsercion(
                $consulta, $nombre, $email, $password, $rol
            ); // Se llama al modelo para ejecutar la consulta de inserción preparada

        } catch (mysqli_sql_exception $error) {
            $accion = false; // Si la BD rechaza la inserción, se controla el error sin detener el programa
        }

        if ($accion):
?>

            <!-- Contenedor general del registro completado. Utiliza Flexbox para centrar el contenido -->
            <section class="Completo">

                <!-- Recuadro interior con fondo blanco, espacio interior y sombra -->
                <article class="centrado">

                    <h2>Registro completado</h2>

                    <!-- Se muestra que el usuario se ha registrado correctamente -->
                    <!-- ENT_QUOTES convierte las comillas simples y dobles en entidades HTML -->
                    <!-- UTF-8 permite trabajar correctamente con acentos, ñ, ç, etc. -->
                    <p>El usuario: <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?> ha sido creado satisfactoriamente</p>

                    <p>Nombre: <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></p>

                    <p>Email: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>

                    <p>Rol: <?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?></p>

                    <a href="index.php">Volver al inicio</a>

                </article> <!-- Se cierra el recuadro interior -->
            </section> <!-- Se cierra el contenedor general -->

<?php
        else:
            // En caso de que no se haya podido insertar el usuario en la base de datos
            echo '<h1>No se ha podido registrar el usuario</h1>';
        endif;

    else:
?>

        <!-- Contenedor general del aviso de email duplicado -->
        <section class="Completo">

            <!-- Recuadro interior del aviso con fondo blanco, espacio interior y sombra -->
            <article class="centrado">

                <h2>El email <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?> no está disponible.</h2>

                <p>Debes utilizar otro correo electrónico.</p>

                <a href="includes/form.php">Volver al formulario de registro</a>

            </article> <!-- Se cierra el recuadro interior -->
        </section> <!-- Se cierra el contenedor general -->

<?php
    endif;

else:
    // En caso de que no se hayan recibido correctamente los datos del formulario
    echo '<h1>No se han recibido correctamente los datos del formulario</h1>';
    echo '<a href="includes/form.php">Volver al formulario de registro</a>';
endif;
?>
