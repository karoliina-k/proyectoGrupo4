<?php
session_start(); // Se inicia la sesión

if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = $_POST['username']; // Se guarda el usuario en la variable $username
    $password = $_POST['password']; // Se guarda la contraseña en la variable $password

    if ($username == "admin" && $password == "abcdef") { // Si las credenciales que se reciben por post son correctas 

        $_SESSION['usuario'] = $username; // Se guarda el usuario en la sesión


        header("Location: inmobiliaria.php"); // Se redirige  mediante el location a la aplicación inmobiliaria
        exit; // Se detiene la ejecución del PHP después de redirigir

    }else{

    ?>
    <p><b><?php echo "El usuario no existe y/o la contraseña es incorrecta" ?></b></p>
    
    <a href="login.php">login</a>
<?php
    }
}
?>