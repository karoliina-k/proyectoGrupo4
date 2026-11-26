<?php

include_once "../modelo/bd/mysql.php"; // Se carga el fichero de conexión con la base de datos
// Página para restablecer la contraseña mediante un enlace de recuperación.


$enlaceValido = false; // Inicialmente se considera que el enlace de recuperación no es válido

$mensajeError = ""; // Se inicializa el mensaje de error que se mostrará al usuario
$mensajeExito = ""; // Se inicializa el mensaje de confirmación que se mostrará cuando la contraseña se actualice correctamente

$token = $_GET['token'] ?? ''; // Se recupera el token recibido por la URL. Que se recupere no significa que sea correcto. Si no existe, se asigna una cadena vacía.

$tokenValido = preg_match('/^[a-f0-9]{64}$/', $token) === 1; // Se comprueba que el token contenga exactamente 64 caracteres hexadecimales. El 1 nos afirma que se cumple el patrón

if ($tokenValido) { // Se comprueba si el token recibido tiene el formato correcto

    $tokenHash = hash('sha256', $token); // Se genera el hash del token recibido para compararlo con el guardado en MySQL

    $consulta = "SELECT id_usuario FROM recuperacion_password WHERE token_hash = ? AND fecha_expiracion > NOW()"; // Se busca un token que exista y que todavía no haya caducado

    $resultado = InmobiliariaBD::consultaLectura($consulta, $tokenHash); // Se ejecuta la consulta preparada y se guarda el resultado

    if ($resultado != null) { // Se comprueba si se ha encontrado un token válido y no ha caducado

        $idUsuario = $resultado[0]['id_usuario']; // Se recupera el identificador del usuario asociado al token

        $enlaceValido = true; // Se confirma que el token existe en la base de datos y no ha caducado

        if ($_SERVER["REQUEST_METHOD"] === "POST") { // Se comprueba si se ha enviado el formulario de cambio de contraseña

            $nuevaPassword = $_POST["nuevaPassword"] ?? ""; // Se recupera la nueva contraseña introducida
            $confirmarPassword = $_POST["confirmarPassword"] ?? ""; // Se recupera la contraseña de confirmación

            if (strlen($nuevaPassword) < 8) { // Se comprueba si la nueva contraseña tiene menos de 8 caracteres

                $mensajeError = "La contraseña debe tener al menos 8 caracteres."; // Se guarda el mensaje de error

            }

            if ($nuevaPassword !== $confirmarPassword) { // Se comprueba si las dos contraseñas introducidas son diferentes

                $mensajeError = "Las contraseñas no coinciden."; // Se guarda el mensaje de error
            }

            if ($mensajeError === "") { // Se comprueba que la nueva contraseña ha superado todas las validaciones

                $nuevoHash = password_hash($nuevaPassword, PASSWORD_DEFAULT); // Se genera el hash seguro de la nueva contraseña

                $cambioRealizado = InmobiliariaBD::restablecerPassword((int)$idUsuario, $nuevoHash, $tokenHash); // Se intenta actualizar la contraseña e invalidar el token en una misma transacción

                if ($cambioRealizado) { // Se comprueba si la contraseña se ha actualizado correctamente

                    $enlaceValido = false; // Se impide volver a mostrar el formulario después de utilizar el token

                    $mensajeExito = "La contraseña se ha actualizado correctamente."; // Se guarda el mensaje de confirmación

                } else {

                    $mensajeError = "No se ha podido actualizar la contraseña. Solicita un nuevo enlace."; // Se guarda un mensaje de error sin mostrar detalles internos

                }
            }
        }
    }
}



?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>

<body>

    <?php include "../includes/cabecera.html"; ?>

    <section class="Completo">
        <article class="centrado">

            <h2>Restablecer contraseña</h2>


            <?php
            if ($enlaceValido) { // Se comprueba si el enlace de recuperación es válido
            ?>

                <!-- Formulario para introducir y confirmar la nueva contraseña -->
                <form class="formulario_acceso" action="" method="POST">

                    <label for="nuevaPassword">Nueva contraseña:</label>
                    <input type="password" id="nuevaPassword" name="nuevaPassword"
                        minlength="8" required>

                    <label for="confirmarPassword">Confirmar contraseña:</label>
                    <input type="password" id="confirmarPassword" name="confirmarPassword"
                        minlength="8" required>

                    <input type="submit" value="Cambiar contraseña">

                </form>

                <?php
                if ($mensajeError !== "") { // Se comprueba si existe un mensaje de error para mostrar al usuario

                    echo "<p>" . htmlspecialchars($mensajeError) . "</p>"; // Se muestra el mensaje evitando interpretar código HTML

                }
                ?>

            <?php
            }
            ?>
            <?php
            if ($mensajeExito !== "") { // Se comprueba si la contraseña se ha actualizado correctamente
            ?>
                <p><?php echo htmlspecialchars($mensajeExito); ?></p>

                <p class="enlace-acceso">
                    <a href="validarSesion.php">Volver al inicio de sesión</a>
                </p>

            <?php
            } elseif (!$enlaceValido) { // Se comprueba si el enlace es inválido y no existe un mensaje de éxito
            ?>
                <p>El enlace de recuperación no es válido o ha caducado.</p>

                <p class="enlace-acceso">
                    <a href="recuperarPassword.php">Solicitar un nuevo enlace</a>
                </p>
            <?php
            }
            ?>

        </article>
    </section>

</body>

</html>