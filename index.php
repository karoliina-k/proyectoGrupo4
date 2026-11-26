
<?php
session_start(); //Generem inici de sessió

if (!isset($_SESSION['usuario'])) { // Si no existeix usuari redirigeix a la pantalla d'accés

    header("Location: controlSesiones/validarSesion.php");
    exit();

} else {

    // Control de tiempo en la sesión  
    // Establece el tiempo maximo para mantener la sesión abierta (30 minutos en segundos)
    $tiempo_maximo = 30 * 60;

    // Comprovar si la sessión ha caducado
    // Se comprueba que exista la variable tiempo para evitar avisos de PHP
    if (!isset($_SESSION['tiempo']) || time() - $_SESSION['tiempo'] >= $tiempo_maximo) {

        // Destruir la sessió siya han passado 30 minutos o no existe tiempo de inicio
        session_unset(); // Se sliminan todas las variables de la sesión
        session_destroy(); // Se destruye la sesión

        header("Location: controlSesiones/validarSesion.php"); // Redrige al usuario a la pantalla de inicio de sesión
        exit(); // Se para  la execución después del redireccionamiento 
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar sesión</title>
    <link rel="stylesheet" href="includes/styles.css">
</head>

<body>

<?php
include "includes/cabecera.html"; // Carga la cabecera cada vez. Si quisieramos una sola vez  -> include_once
//include "includes/form.php";
?>

<!--
<script> <Location class="href"="controlSesiones/validarSesion.php"></<script>;
Seria una redirección hecha con java script. Se ejecuta de del cliente  -->

<div id="infoSesion">

    <p>Perfil usuario: <?php echo htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8'); ?></p> <!-- Se muestra el usuario-->

    <p>Sesión iniciada dia y hora: <?php echo date("d/m/Y G:i:s", $_SESSION['tiempo']); ?></p> <!-- se muestra la fecha y la hora del inicio de la sesión -->

    <p><h3>"Bienvenido a la app inmobiliaria"</h3></p> <!-- se muestra el mensaje de bienvenida al usuario-->

    <p><a href="controlSesiones/cerrarSesion.php">Cerrar Sesión</a></p> <!-- Enlace para cerrar sesión -->

</div>

<?php



?>

</body>
</html>
