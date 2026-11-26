
<?php
function comprobarVariables(){ // Se declara y define la función (no necesita argumentos)
if (isset($_POST['nombre']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirmar_password']) && isset($_POST['rol'])){  // comprueba que las variables existen y que no son nulas 
    $nombre = $_POST['nombre']; // Se asigna el nombre
    $email = $_POST['email']; // Se asigna el email
    $password= $_POST['password']; //  Se asigna el password
    $confirmar_password = $_POST['confirmar_password']; //  Se asigna confirmar contraseña
    $rol= $_POST['rol']; // Se asigna el rol
    $contenido = true; // Nueva variable: Contenido. En caso que no llegen los valores por POST será falso 
 return [$nombre,$email,$password,$confirmar_password,$rol,$contenido]; // Los devolverá. Tambien devolverá el contenido
} else {
    $contenido = false;
    return [null, null, null, null, null ,$contenido]; // Devuelve el contenido en caso que sea falso
}

}

function comprovarVariablesP(){ // Comprueba los datos del formulario

if (isset($_POST['usuario']) && isset($_POST['titulo']) && isset($_POST['fecha']) && isset($_POST['isbn'])){// Condicional comprobar que existen las supervariables  y no estan buides
    $usuario = $_POST['usuario']; // Se asigna usuario
    $titulo = $_POST['titulo']; // Assignem titol
    $fecha= $_POST['fecha']; // Assignem data
    $isbn= $_POST['isbn']; // Assignem isbn
    $contingut = true; // nova variable: Contingut anomenada variable en cas que no arribi valor en POST serà fals 
 return [$usuario, $titulo, $fecha, $isbn, $contingut]; // els retornarà. També retornarà el contingut
} else {
    $contingut = false;
        return [null, null, null, null, $contingut];// Devolvera el contenido en caso que sea falso
}

}


?>