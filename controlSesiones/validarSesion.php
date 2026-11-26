<?php session_start(); //  Genera el inicio de sesión

include_once "../modelo/bd/mysql.php"; // Se carga el fichero de la base de datos
$mensajeError = ""; // Guarda el mensaje de error para mostrarlo en el formulario

if (isset($_POST['usuario']) && isset($_POST['password'])) { // Se reciben los datos por POST
    $user = $_POST['usuario']; // Se guarda en la variable user el email introducido en el formulario
    $consulta = "SELECT * FROM `usuarios` WHERE `email` = ?"; // Se realiza la consulta
    // Selecciona todos los campos de la tabla usuarios cuando cuando el email coincida con $emailuser.
    $resultado = InmobiliariaBD::consultaLectura($consulta, $user); // Se crea una variable para el resultado de la consulta

    if ($resultado != null) { // Si el resultado no es null

        // Comprueba si la contraseña introducida corresponde al hash guardado en la base de datos.
        if (password_verify($_POST['password'], $resultado[0]['password_hash'])) {
            session_regenerate_id(true); // Genera un nuevo identificador de sesión después de validar al usuario
            $_SESSION['usuario'] = $user; // Se asigna el usuario user
            $_SESSION['tiempo'] = time(); // Captura el momento de inicio de sessión para  asignarle un número

            header("Location: ../index.php"); // Valida sesión y redirige al usuario a la página de index al usuario.
            exit();
        } else {

            $mensajeError = "El usuario o la contraseña introducidos no son correctos. Puedes intentarlo de nuevo."; // Mensaje de error si la contraseña es incorrecta
            // Se utiliza el mismo mensaje para no desvelar que el usuario existe

        }
    } else {


        $mensajeError = "El usuario o la contraseña introducidos no son correctos. Puedes intentarlo de nuevo."; // Mensaje de error si el usuario no existe
    }

    inmobiliariaBD::cerrarConexion();  // Cierra la conexión con la base de datos una vez realizada la comprobación
}

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar Sesión</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>

<body>
    <?php
    include "../includes/cabecera.html";

    ?>

    <section class="Completo">
        <article class="centrado">

            <h2>Inicio de sesión</h2>


            <!-- Formulario para introducir las credenciales de acceso -->
            <form class="formulario_acceso" action="validarSesion.php" method="POST">

                <!-- Campo para introducir el correo electrónico del usuario -->
                <label for="usuario">Correo electrónico:</label>
                <input type="email" id="usuario" name="usuario"
                    placeholder="juan@gmail.com"
                    required>

                <!-- Campo para introducir la contraseña del usuario -->
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password"
                    placeholder="************************"
                    required>

                <!-- Botón para enviar los datos y comprobar las credenciales -->
                <input type="submit" value="Iniciar sesión">

            </form> <!-- Cierra el formulario de inicio de sesión -->



            <!-- Permite solicitar la recuperación de la contraseña olvidada -->
            <p class="enlace-acceso">
                <a href="recuperarPassword.php">Recuperar contraseña</a>
            </p>




            <?php
            if ($mensajeError !== "") { // Comprueba si existe un mensaje de error
                echo "<p>" . htmlspecialchars($mensajeError) . "</p>"; // Muestra el error en el formulario
            }
            ?>

            <!-- Permite registrarse a los usuarios que todavía no tienen una cuenta -->
            <p class="enlace-acceso">
                ¿No tienes cuenta?
                <a href="../includes/form.php">Regístrate</a>
            </p>

        </article>
    </section>

</body>

</html>