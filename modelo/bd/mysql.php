<?php
// método de responsabilidad única
// inserción y conexión 



class inmobiliariaBD{
// variable estática para poder acceder a ella des de fuera 
    private static $conexion = null; //  Método stático para almacenar la conexión. de momento está vacio
    // se crea conexión a la base de datos para que se pueda llamar des de otros métodos en caso des de que no esté hecha
    private static function conexionBD(){
        $config = parse_ini_file(__DIR__ . "/../../config.ini");    // Es crea la variable config con la función Parse_ini_file 
                                                // Se le da una ruta para que cargue el fichero  de donde  se está ubicado 
                                                
                                                
    if (self::$conexion === null){ // Se comprueba primero si la conexión está hecha. 
            self::$conexion = new mysqli($config['server'],$config['user'],$config['password'],$config['bd']); // Se le asigna la conexión con los atributos: servidor, usuario, contraseña y el nombre base datos des de $config
            if (self::$conexion->connect_error){ // Se comprueba que la conexión no sea fallida
            die("Error en la conexión: " . self::$conexion->connect_error); // Se imprime mensaje de error en la conexión concatenando con el tipo de error
        }
        self::$conexion->set_charset('utf8');
        }
        return self::$conexion;
    }

    private static function preparar($conexion, $consulta, ...$parametros) { // Se prepara la consulta SQL
        $preparacion = $conexion->prepare ($consulta);
        if ($parametros){ // Se comprueba que haya recibido los parámetros
            $tipos = '';
            foreach ($parametros as $parametro){
                $tipos .= is_int($parametro) ? 'i' : 's';  // Se determina cada parámetro en un entero (i) o una cadena (s)
                
            }
            $preparacion->bind_param($tipos, ...$parametros); // Se asocian los valores a los interrogantes
        }
        return $preparacion;
    }


    //  Se crea un método estático para introducir los datos. Los tres puntos ... permiten recibir  varios argumentos y agruparlos en un array llamado $parametros
    public static function consultaInsercion($consulta, ...$parametros){  
        $conexion = self::conexionBD();  // Se crea la variable con el nombre conexión y se llama al método estático conexión. Se llama directamente des de la función
        $preparacion = self::preparar($conexion, $consulta, ...$parametros); // Se llama al método estático preparar mediante self::
         if ($preparacion->execute()){
            return true;  // La consulta se ha ejecutado correctamente
         }else {
            return false;  // La consulta no se ha podido ejecutar
        }
    }
    

    // Métode para poder leer los datos de la bd mediante la consulta de lectura
    public static function consultaLectura($consulta, ...$parametros){
        $conexion = self::conexionBD();  // Se crea una variable con el nombre conexión  y se llama al método estático conexión. Se llama directamente desde la función
        $preparacion = self::preparar($conexion, $consulta, ...$parametros); // Se perara el SELEC y se asocia al parámetro en caso que exista
        $preparacion->execute(); // S'executa la consulta preparada
        $resultado = $preparacion->get_result(); // Se recuperan los resultados de la consulta para que luego esprés se pueda utilizar  num_rows i fetch_all
         if($resultado->num_rows > 0){  //  Se comprueba si la consulta tiene resultados
            return $resultado->fetch_all(MYSQLI_ASSOC);  // Se convierte en un array 
                                            //$resultado['nombrecampo'] fetch_objet()$resultat->'nombredeLcamp'
         }else{
            return null;
        } 
    }

    // Se crea metodo para cerrar la conexión para poder optimizar recursos
    public static function cerrarConexion(){  // Se comprueba que la conexión no esté cerrada
        if (self::$conexion !== null) {// En caso de que la conexión sea direfente a null
            self::$conexion->close(); // Se cierra la conexión
            self::$conexion = null;  // Se establece que la conexión vuelva a ser null
        }
    }


// Se actualiza la contraseña y se elimina el token de recuperación en una misma transacción
public static function restablecerPassword($idUsuario, $nuevoHash, $tokenHash) {

    $conexion = self::conexionBD(); // Se obtiene la conexión con la base de datos

    try {

        $conexion->begin_transaction(); // Se inicia la transacción

        $consultaToken = "DELETE FROM recuperacion_password WHERE id_usuario = ? AND token_hash = ? AND fecha_expiracion > NOW()"; // Se elimina únicamente el token válido del usuario
        $preparacionToken = self::preparar($conexion, $consultaToken, (int)$idUsuario, $tokenHash); // Se prepara la consulta
        $preparacionToken->execute(); // Se ejecuta la eliminación del token

        if ($preparacionToken->affected_rows !== 1) { // Se comprueba que se haya eliminado exactamente un token válido
            $conexion->rollback(); // Se anulan los cambios
            return false;
        }

        $consultaPassword = "UPDATE usuarios SET password_hash = ? WHERE id_usuario = ?"; // Se prepara el cambio de contraseña
        $preparacionPassword = self::preparar($conexion, $consultaPassword, $nuevoHash, (int)$idUsuario); // Se asocian los parámetros
        $preparacionPassword->execute(); // Se ejecuta la actualización de la contraseña

        if ($preparacionPassword->affected_rows !== 1) { // Se comprueba que se haya actualizado un usuario
            $conexion->rollback(); // Se anulan los cambios
            return false;
        }

        $conexion->commit(); // Se confirman los dos cambios conjuntamente
        return true; // La contraseña se ha actualizado y el token ha quedado invalidado

    } catch (\Throwable $error) {

        $conexion->rollback(); // Se anulan los cambios si se produce un error
        error_log("Error al restablecer la contraseña: " . $error->getMessage()); // Se registra el error técnico
        return false;

    }
}

    
}

?>