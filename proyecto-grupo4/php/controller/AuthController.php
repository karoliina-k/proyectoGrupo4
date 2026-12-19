<?php

// Incorpora el modelo encargado de gestionar los usuarios
require_once __DIR__ . '/../model/Usuario.php';

// Controlador encargado del registro, acceso y sesiones
class AuthController
{

    // REGISTRO DE USUARIOS

    public function registrar(): array
    {
        // Recupera los datos enviados mediante el formulario
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        $rol = $_POST['rol'] ?? '';
        $telefono = trim($_POST['telefono'] ?? '');

        // Comprueba que los campos obligatorios no estén vacíos
        if ($nombre === '' || $email === '' || $password === '') {
            return [
                'ok' => false,
                'error' => 'Todos los campos obligatorios deben rellenarse.'
            ];
        }

        // Comprueba que el correo electrónico tenga un formato válido
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'ok' => false,
                'error' => 'El correo electrónico no es válido.'
            ];
        }

        // Comprueba los requisitos establecidos para la contraseña
        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            return [
                'ok' => false,
                'error' => 'La contraseña debe contener al menos 8 caracteres, una mayúscula, una minúscula y un número.'
            ];
        }

        // Comprueba que las dos contraseñas sean iguales
        if ($password !== $password2) {
            return [
                'ok' => false,
                'error' => 'Las contraseñas no coinciden.'
            ];
        }

        // Comprueba que el rol pertenezca a los valores permitidos
        if (!in_array($rol, ['inquilino', 'propietario'], true)) {
            return [
                'ok' => false,
                'error' => 'Debes elegir un tipo de cuenta.'
            ];
        }

        // Comprueba si ya existe un usuario con ese correo
        if (Usuario::existeEmail($email)) {
            return [
                'ok' => false,
                'error' => 'Ya existe una cuenta con ese correo electrónico.'
            ];
        }

        // Crea el usuario mediante el modelo
        // Si el teléfono está vacío, se almacena null
        $idUsuario = Usuario::crear(
            $nombre,
            $email,
            $password,
            $rol,
            $telefono ?: null
        );

        // Inicia la sesión del usuario recién registrado
        $this->iniciarSesion($idUsuario, $nombre, $rol);

        // Devuelve el resultado satisfactorio del registro
        return ['ok' => true, 'error' => null];
    }


    // INICIO DE SESIÓN

    public function login(): array
    {
        // Recupera el correo y la contraseña del formulario
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Comprueba que ambos campos estén rellenados
        if ($email === '' || $password === '') {
            return [
                'ok' => false,
                'error' => 'Introduce tu correo y tu contraseña.'
            ];
        }

        // Busca el usuario en la base de datos mediante el correo
        $usuario = Usuario::buscarPorEmail($email);

        // Comprueba si el usuario existe y su contraseña es correcta
        if (
            !$usuario ||
            !Usuario::verificarPassword(
                $password,
                $usuario['password_hash']
            )
        ) {
            return [
                'ok' => false,
                'error' => 'Correo o contraseña incorrectos.'
            ];
        }

        // Inicia la sesión con los datos del usuario encontrado
        $this->iniciarSesion(
            $usuario['id'],
            $usuario['nombre'],
            $usuario['rol']
        );

        // Devuelve el resultado satisfactorio del acceso
        return ['ok' => true, 'error' => null];
    }


    // CIERRE DE SESIÓN

    public function logout(): void
    {
        // Elimina los datos almacenados en la sesión
        $_SESSION = [];

        // Destruye la sesión actual
        session_destroy();
    }


    // CREACIÓN DE LA SESIÓN

    private function iniciarSesion(
        int $id,
        string $nombre,
        string $rol
    ): void
    {
        // Regenera el identificador de sesión para evitar su fijación
        session_regenerate_id(true);

        // Guarda el identificador del usuario
        $_SESSION['id_usuario'] = $id;

        // Guarda el nombre del usuario
        $_SESSION['nombre'] = $nombre;

        // Guarda el rol del usuario
        $_SESSION['rol'] = $rol;
        // Guarda la fecha y hora de inicio como marca temporal
        $_SESSION['tiempo'] = time();
    }

    // CONTROL DE LA DURACIÓN DE LA SESIÓN

    public static function comprobarCaducidad(): void
    {
        // Comprueba si existe una sesión iniciada
        if (!self::estaLogueado()) {
            return;
        }

        // Establece la duración máxima en 30 minutos
        $tiempo_maximo = 30 * 60;

        // Comprueba si falta el tiempo de inicio
        // o si han transcurrido los 30 minutos
        if (
            !isset($_SESSION['tiempo']) ||
            time() - $_SESSION['tiempo'] >= $tiempo_maximo
        ) {

            // Elimina la sesión mediante el método logout
            (new AuthController())->logout();

            // Redirige al formulario de inicio de sesión
            header('Location: index.php?pagina=login&caducada=1');

            // Detiene la ejecución
            exit;
        }
    }


    // COMPROBACIÓN DE LA SESIÓN

    public static function estaLogueado(): bool
    {
        // Comprueba si existe un identificador de usuario en la sesión
        return isset($_SESSION['id_usuario']);
    }


    // CONTROL DE ACCESO A PÁGINAS PRIVADAS

    public static function requiereLogin(): void
    {
        // Comprueba si el usuario no ha iniciado sesión
        if (!self::estaLogueado()) {

            // Redirige al formulario de inicio de sesión
            header('Location: index.php?pagina=login');

            // Detiene la ejecución
            exit;
        }
    }


    // CONTROL DE ACCESO SEGÚN EL ROL

    public static function requiereRol(string $rol): void
    {
        // Comprueba previamente que exista una sesión iniciada
        self::requiereLogin();

        // Comprueba si el usuario pertenece al rol requerido
        if ($_SESSION['rol'] !== $rol) {

            // Devuelve el código HTTP 403: acceso prohibido
            http_response_code(403);

            // Muestra el aviso y detiene la ejecución
            exit('No tienes permiso para acceder a esta página.');
        }
    }
}