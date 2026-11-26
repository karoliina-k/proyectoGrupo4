<?php 
session_start(); //  Para cerrar sesión, se debe recuperar primero la sesión  ya iniciada

//Cerrar sesión
    session_unset(); // Eliminar todas las variables de la sesión: usuario y tiempo
    session_destroy(); // Destruye la sesión en el servidor, si no quedaria la sessión abierta. Se debe cerrar para optimitzar recursos
    header("Location: validarSesion.php"); //  Redirige al usuario a validar sesión
    exit();

?>
