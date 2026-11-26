
<?php
session_start(); // Se genera el inicio de sesión

// Se recuperan los datos del formulario si se han recibido anteriormente mediante POST
// El operador ?? permite asignar una cadena vacía cuando no se ha recibido ningún valor
// De esta manera se utiliza un único formulario, tanto para el registro inicial como para corregir errores
$nombre = $_POST['nombre'] ?? '';
$email = $_POST['email'] ?? '';
$rol = $_POST['rol'] ?? '';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>

<body>

    <?php
    include "cabecera.html"; // Se carga la cabecera de la aplicación
    ?>

    <!-- Contenedor general del formulario de registro -->
    <section class="Completo">

        <!-- Recuadro interior con fondo blanco, espacio interior y sombra -->
        <article class="centrado">

            <h2>Registrarse</h2>

            <!-- Se envían los datos a altaFormulario.php mediante POST para comprobarlos -->
            <form action="../altaFormulario.php" method="post">

                <div class="formulario-conjunto">

                    <!-- span permite aplicar el color verde únicamente al asterisco -->
                    <label for="nombre">Nombre <span class="asterisco-obligatorio">*</span></label>

                    <!-- Se recupera el nombre anterior cuando existe; si no, se muestra el placeholder -->
                    <!-- htmlspecialchars evita que los caracteres especiales alteren el código HTML -->
                    <input type="text" id="nombre" name="nombre"
                        placeholder="ejemplo Juan"
                        value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>"
                        required>

                </div>

                <div class="formulario-conjunto">

                    <label for="email">Correo electrónico<span class="asterisco-obligatorio">*</span></label>

                    <!-- Se recupera el email anterior cuando existe; si no, se muestra el placeholder -->
                    <input type="email" id="email" name="email"
                        placeholder="juan@gmail.com"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                        required>

                </div>

                <div class="formulario-conjunto">

                    <label for="password">Contraseña <span class="asterisco-obligatorio">*</span></label>

                    <!-- Se comprueba que la contraseña tenga como mínimo 8 caracteres -->
                    <!-- El atributo pattern exige una minúscula, una mayúscula y un número -->
                    <!-- El atributo title informa de los requisitos cuando no se cumple el patrón -->
                    <!-- Por seguridad, la contraseña no se recupera cuando se vuelve al formulario -->
                    <input type="password" id="password" name="password"
                        placeholder="************************"
                        minlength="8"
                        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}"
                        title="Debe contener al menos 8 caracteres, una mayúscula, una minúscula y un número."
                        required>

                </div>

                <div class="formulario-conjunto">

                    <label for="confirmar_password">Confirmar contraseña <span class="asterisco-obligatorio">*</span></label>

                    <!-- Se vuelve a introducir la contraseña para comprobar posteriormente que coincide -->
                    <!-- Este campo tampoco recupera su valor al regresar al formulario -->
                    <input type="password" id="confirmar_password" name="confirmar_password"
                        placeholder="************************"
                        minlength="8"
                        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}"
                        required>

                </div>

                <!-- Informa al usuario de los requisitos que debe cumplir la contraseña -->
                <div class="formulario-conjunto">
                    <p class="texto-secundario">
                        La contraseña debe contener al menos 8 caracteres, una letra mayúscula, una minúscula y un número.
                    </p>
                </div>

                <!-- Informa al usuario de que los campos marcados con un asterisco son obligatorios -->
                <div class="formulario-conjunto">
                    <p class="texto-secundario">
                        <span class="asterisco-obligatorio">
                            <strong>* Campos obligatorios</strong>
                        </span>
                    </p>
                </div>

                <!-- Título centrado del tipo de usuario según el prototipo de Figma -->
                <div class="formulario-conjunto titulo-tipo-usuario">
                    <label>Tipo de usuario <span class="asterisco-obligatorio"><strong>*</strong></span></label>
                </div>

                <!-- Permite seleccionar un único tipo de usuario mediante botones circulares -->
                <div class="opciones-usuario">

                    <label>

                        <!-- Si anteriormente se seleccionó Propietario, se recupera mediante checked -->
                        <input type="radio" name="rol" value="propietario"
                            <?php if ($rol === "propietario") echo "checked"; ?>
                            required>

                        Propietario

                    </label>

                    <label>

                        <!-- Si anteriormente se seleccionó Inquilino, se recupera mediante checked -->
                        <input type="radio" name="rol" value="inquilino"
                            <?php if ($rol === "inquilino") echo "checked"; ?>
                            required>

                        Inquilino

                    </label>

                </div>

                <!-- Contenedor del botón de registro -->
                <div class="formulario-conjunto">
                    <button type="submit">Registrarse</button>
                </div>

                <!-- Enlace para acceder al inicio de sesión si el usuario ya tiene una cuenta -->
                <p class="enlace-acceso">
                    ¿Ya tienes cuenta?
                    <a href="../controlSesiones/validarSesion.php">Iniciar sesión</a>
                </p>

            </form>

        </article> <!-- Se cierra el recuadro interior del formulario -->

    </section> <!-- Se cierra el contenedor general -->

</body>

</html>
