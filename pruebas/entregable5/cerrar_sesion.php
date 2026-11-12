<?php 
session_start(); //  Para cerrar sesión la sesión debe estar iniciada 

//Tancar Sessió
    session_unset(); // Se eliminan todas las variables  de sesión y tiempo.
    session_destroy(); // Se destruirá la sesión en el servidor, sino quedaría la sesión abierta. Debe cerrarse para optimizar recursos
    header("Location: login.php"); //  Se redirige a login.
    exit();

?>