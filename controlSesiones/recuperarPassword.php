<?php
include_once "../modelo/bd/mysql.php"; // Se carga el fichero de conexión con la base de datos
require_once "../vendor/autoload.php"; // Se carga automáticamente la biblioteca PHPMailer instalada mediante Composer

use PHPMailer\PHPMailer\PHPMailer; // Se importa la clase PHPMailer para poder crear un objeto que envíe correos electrónicos

use PHPMailer\PHPMailer\Exception; // Se importa la clase para gestionar las excepciones de PHPMailer


// Página para solicitar la recuperación de la contraseña.

$mensaje = ""; // Se inicializa el mensaje que se mostrará al usuario

if ($_SERVER["REQUEST_METHOD"] === "POST") { // Se comprueba si el formulario se ha enviado mediante POST

    $email = trim($_POST["email"] ?? ""); // Se recupera el correo introducido y elimina los espacios al principio y al final

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // Se comprueba si el correo electrónico tiene un formato válido

        $mensaje = "Introduce un correo electrónico válido."; // Se guarda el mensaje de error

    } else {

        $consulta = "SELECT id_usuario FROM usuarios WHERE email = ?"; // Se busca el identificador del usuario mediante su correo electrónico

        $resultado = InmobiliariaBD::consultaLectura($consulta, $email); //  Se ejecuta la consulta preparada y guarda el resultado

        if ($resultado != null) { // Se comprueba si existe un usuario con el correo electrónico introducido

            $idUsuario = $resultado[0]['id_usuario']; // Se recupera el identificador del usuario encontrado


            //  random_bytes(32) genera 32 bytes aleatorios mediante un generador criptográfico seguro
            //  bin2hex() Convierte estos bytes en una cadena de 64 carácteres hexadecimales
            //  $token guardará el codigo que más adelante se incorporará al enlace de correo 
            $token = bin2hex(random_bytes(32)); // Genera un token aleatorio seguro de 64 carácteres hexadecimales





            //  $token es el código original que se enviarà al usuario mediante un enlace
            //  $tokenHash Es el resumen que se guardará en MySQL
            //  hash('sha256', $token): transforma el token en una emprenta de 64 caràcters hexadecimales.
            $tokenHash = hash('sha256', $token); // Se genera un hash SHA-256 del token para guardarlo de forma segura en la base de datos




            //  time() Se obtiene la fecha y la hora actual en forma de marca temporal
            //  1800 Se establecen los segundos correspondientes a trenta minutos 
            //  date('Y-m-d H:i:s', ...) Se transforma el resultado al formato DATETIME que utiliza MySQL
            //  $fechaExpiracion Se guarda la fecha y la hora límite
            $fechaExpiracion = date('Y-m-d H:i:s', time() + 1800); // Se establece la caducidad del token a los 30 minutos

            $consultaInsertar = "INSERT INTO recuperacion_password (id_usuario, token_hash, fecha_expiracion) VALUES (?, ?, ?)"; // Se prepara la consulta para guardar los datos de recuperación

            $guardado = InmobiliariaBD::consultaInsercion($consultaInsertar, (int)$idUsuario, $tokenHash, $fechaExpiracion); // Se ejecuta la consulta preparada y se comprueba si los datos se han guardado





            //  http://localhost/app_Inmobiliaria/ Es la dirección local del proyecto
            //  restablecerPassword.php será la página para introduir la contraseña nueva
            //  ?token= permite transmitir el token a través del URL
            //  urlencode($token) prepara el valor para que pueda incorporarse correctamente a la dirección
            if ($guardado) { // Se comprueba si el token se ha guardado correctamente en la base de datos

                $enlaceRecuperacion = "http://localhost/app_Inmobiliaria/controlSesiones/restablecerPassword.php?token=" . urlencode($token); // Se construye el enlace de recuperación incluyendo el token generado
                
                // Aquí prepararemos el envío del correo de recuperación con PHPMailer

            } else {

                error_log("Error al guardar el token de recuperación."); // Se registra el error sin mostrar detalles internos al usuario

            }
        }

       $mensaje = "Si el correo electrónico está registrado, recibirás un enlace para recuperar tu contraseña."; // Se muestra el mismo mensaje independientemente de si existe el usuario 
    }
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="../includes/styles.css">
</head>

<body>

    <?php include "../includes/cabecera.html"; ?>

    <section class="Completo">
        <article class="centrado">

            <h2>Recuperar contraseña</h2>

            <p>Introduce tu correo electrónico para recibir un enlace de recuperación.</p>

            <!-- Formulario para solicitar la recuperación de contraseña -->
            <form class="formulario_acceso" action="recuperarPassword.php" method="POST">

                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email"
                    placeholder="juan@gmail.com" required>

                <input type="submit" value="Enviar enlace">

            </form>

            <?php
            if ($mensaje !== "") { // Comprueba si existe un mensaje para mostrar al usuario
                echo "<p>" . htmlspecialchars($mensaje) . "</p>"; // Muestra el mensaje evitando interpretar código HTML
            }
            ?>

            <p class="enlace-acceso">
                <a href="validarSesion.php">Volver al inicio de sesión</a>
            </p>

        </article>
    </section>

</body>

</html>